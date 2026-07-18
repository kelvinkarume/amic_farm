<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1',
            'phone'      => 'nullable|string|min:10', 
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity ?? 1;
        $totalAmount = $product->price * $quantity;

        // Use request phone if provided, otherwise fallback to Auth profile
        $phone = $request->phone ?? Auth::user()->phone;

        if (!$phone || $phone === 'N/A') {
            return redirect()->back()->with('error', 'A valid phone number is required for M-Pesa payment.');
        }

        // 1. Create the pending order locally first
        $order = Order::create([
            'user_id'       => Auth::id(),
            'customer_name' => Auth::user()->name,
            'phone'         => $phone,
            'product_id'    => $product->id,
            'quantity'      => $quantity,
            'total_amount'  => $totalAmount,
            'status'        => 'pending',
        ]);

        // 2. Trigger M-Pesa STK Push
        $reference = 'AMIC-' . $order->id; 
        $stkResponse = $mpesaService->initiateStkPush($phone, $totalAmount, $reference);

        if ($stkResponse && isset($stkResponse['ResponseCode']) && $stkResponse['ResponseCode'] == '0') {
            // Save CheckoutRequestID so we can match it when Safaricom calls us back
            $order->update([
                'checkout_request_id' => $stkResponse['CheckoutRequestID']
            ]);

            return redirect()->back()->with('success', 'M-Pesa payment initiated. Please enter your PIN on your phone.');
        }

        // Fallback if Safaricom API drops the ball
        return redirect()->back()->with('warning', 'Order recorded, but M-Pesa STK push could not be initiated. Please try paying from the order history.');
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