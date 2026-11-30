<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Display all orders of the logged-in user
     */
    public function index()
    {
        $orders = Order::with('product') // eager load product
                       ->where('user_id', Auth::id())
                       ->latest()
                       ->get();

        return view('user.orders.index', compact('orders'));
    }

    /**
     * Store a new order and trigger M-Pesa STK Push
     */
    public function store(Request $request, MpesaService $mpesaService)
    {
        // Validate request
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity'   => 'nullable|integer|min:1|max:10000',
            'phone'      => 'nullable|string|min:10', 
        ]);

        $quantity = (int) ($data['quantity'] ?? 1);

        // Use request phone if provided, otherwise fallback to Auth profile
        $phone = $data['phone'] ?? Auth::user()->phone;

        if (!$phone || $phone === 'N/A') {
            return redirect()->back()->with('error', 'A valid phone number is required for M-Pesa payment.');
        }

        $phone = preg_replace('/[\s+()-]/', '', $phone);
        if (str_starts_with($phone, '0')) $phone = '254' . substr($phone, 1);
        elseif (preg_match('/^[17]/', $phone)) $phone = '254' . $phone;
        if (!preg_match('/^254[17]\d{8}$/', $phone)) {
            throw ValidationException::withMessages(['phone' => 'Enter a valid Kenyan mobile number.']);
        }

        $order = DB::transaction(function () use ($data, $quantity, $phone) {
            $product = Product::whereKey($data['product_id'])->lockForUpdate()->firstOrFail();
            if ($product->stock < $quantity) {
                throw ValidationException::withMessages(['quantity' => 'There is not enough stock for this order.']);
            }

            $totalAmount = $product->price * $quantity;
            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => Auth::user()->name,
                'phone' => $phone,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'payment_method' => 'mpesa',
                'stock_reserved' => true,
            ]);
            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_type' => $product->type,
                'unit_price' => $product->price,
                'quantity' => $quantity,
                'line_total' => $totalAmount,
            ]);
            $product->decrement('stock', $quantity);

            return $order;
        });

        // 2. Trigger M-Pesa STK Push
        $reference = 'AMIC-' . $order->id; 
        $stkResponse = $mpesaService->initiateStkPush($phone, $order->total_amount, $reference);

        if ($stkResponse && ($stkResponse['ResponseCode'] ?? null) == '0' && !empty($stkResponse['CheckoutRequestID'])) {
            // Save CheckoutRequestID so we can match it when Safaricom calls us back
            $order->update([
                'checkout_request_id' => $stkResponse['CheckoutRequestID']
            ]);

            return redirect()->back()->with('success', 'M-Pesa payment initiated. Please enter your PIN on your phone.');
        }

        DB::transaction(function () use ($order) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->with('items')->first();
            if ($locked->status !== 'pending') return;
            if ($locked->stock_reserved) {
                foreach ($locked->items as $item) {
                    if ($item->product_id) Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }
            $locked->update(['status' => 'failed', 'stock_reserved' => false]);
        });

        return redirect()->back()->with('warning', 'M-Pesa could not start the payment prompt. Please try again.');
    }

    /**
     * Show a single order
     */
    public function show($id)
    {
        $order = Order::with('product')
                      ->where('user_id', Auth::id())
                      ->findOrFail($id);

        return view('user.orders.show', compact('order'));
    }
}
