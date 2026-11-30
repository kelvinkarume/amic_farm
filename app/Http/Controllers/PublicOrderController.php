<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PublicOrderController extends Controller
{
    public function catalog()
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        $cart = session('order_cart', []);

        return view('orders.catalog', compact('products', 'cart'));
    }

    public function updateCart(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'max:50'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:10000'],
        ]);

        $cart = [];
        foreach ($data['items'] as $productId => $quantity) {
            $quantity = (int) $quantity;
            if ($quantity > 0) {
                $cart[(int) $productId] = $quantity;
            }
        }

        if (!$cart) {
            return back()->withErrors(['items' => 'Choose at least one product and quantity.']);
        }

        session(['order_cart' => $cart]);

        return redirect()->route('orders.checkout');
    }

    public function checkout()
    {
        $cart = session('order_cart', []);
        if (!$cart) {
            return redirect()->route('orders.catalog');
        }

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $lines = collect($cart)->map(function ($quantity, $id) use ($products) {
            $product = $products->get($id);
            return $product ? ['product' => $product, 'quantity' => $quantity, 'total' => $product->price * $quantity] : null;
        })->filter();

        return view('orders.checkout', ['lines' => $lines, 'total' => $lines->sum('total')]);
    }

    public function store(Request $request, MpesaService $mpesaService)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'location' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cash,mpesa'],
            'mpesa_phone' => ['required_if:payment_method,mpesa', 'nullable', 'string', 'max:30'],
        ]);

        $cart = session('order_cart', []);
        if (!$cart) {
            return redirect()->route('orders.catalog')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $normalizePhone = static function (?string $phone): string {
            $phone = preg_replace('/[\s+()-]/', '', $phone ?? '');
            if (str_starts_with($phone, '0')) $phone = '254' . substr($phone, 1);
            elseif (preg_match('/^[17]/', $phone)) $phone = '254' . $phone;
            return $phone;
        };

        $phone = $normalizePhone($data['phone']);
        $mpesaPhone = $data['payment_method'] === 'mpesa' ? $normalizePhone($data['mpesa_phone'] ?? $data['phone']) : null;
        foreach (array_filter([$phone, $mpesaPhone]) as $candidate) {
            if (!preg_match('/^254[17]\d{8}$/', $candidate)) {
                throw ValidationException::withMessages(['phone' => 'Enter a valid Kenyan mobile number.']);
            }
        }

        $order = DB::transaction(function () use ($cart, $data, $phone, $mpesaPhone) {
            $products = Product::whereIn('id', array_keys($cart))->lockForUpdate()->get()->keyBy('id');
            if ($products->count() !== count($cart)) {
                throw ValidationException::withMessages(['cart' => 'One of the selected products is no longer available.']);
            }

            $lines = [];
            $total = 0;
            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);
                if (!$product || $quantity > $product->stock) {
                    throw ValidationException::withMessages(['cart' => 'A selected product does not have enough stock. Please update your quantities.']);
                }
                $lineTotal = $product->price * $quantity;
                $lines[] = compact('product', 'quantity', 'lineTotal');
                $total += $lineTotal;
            }

            $first = $lines[0];
            do {
                $trackingCode = (string) random_int(100000, 999999);
            } while (Order::where('tracking_code', $trackingCode)->exists());

            $order = Order::create([
                'user_id' => null,
                'customer_name' => $data['customer_name'],
                'phone' => $phone,
                'location' => $data['location'],
                'payment_method' => $data['payment_method'],
                'product_id' => $first['product']->id,
                'quantity' => array_sum($cart),
                'total_amount' => $total,
                'status' => $data['payment_method'] === 'cash' ? 'pending_confirmation' : 'pending',
                'tracking_code' => $trackingCode,
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'product_type' => $line['product']->type,
                    'unit_price' => $line['product']->price,
                    'quantity' => $line['quantity'],
                    'line_total' => $line['lineTotal'],
                ]);
                Product::whereKey($line['product']->id)->decrement('stock', $line['quantity']);
            }

            $order->update(['stock_reserved' => true]);

            return $order;
        });

        session()->forget('order_cart');

        if ($data['payment_method'] === 'mpesa') {
            $response = $mpesaService->initiateStkPush($mpesaPhone, $order->total_amount, 'AMIC-' . $order->tracking_code);
            if ($response && ($response['ResponseCode'] ?? null) == '0' && !empty($response['CheckoutRequestID'])) {
                $order->update(['checkout_request_id' => $response['CheckoutRequestID']]);
            } else {
                DB::transaction(function () use ($order) {
                    $locked = Order::whereKey($order->id)->lockForUpdate()->with('items')->first();
                    if ($locked->stock_reserved) {
                        foreach ($locked->items as $item) {
                            if ($item->product_id) Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                        }
                        $locked->update(['stock_reserved' => false]);
                    }
                    $locked->update(['status' => 'failed']);
                });
                session()->flash('payment_error', 'We could not start the M-Pesa prompt. Please contact the farm with your tracking code to arrange payment.');
            }
        }

        session(['created_order_id' => $order->id]);
        return redirect()->route('orders.confirmation', $order->tracking_code);
    }

    public function confirmation(string $trackingCode)
    {
        $order = Order::with('items')->where('tracking_code', $trackingCode)->firstOrFail();
        abort_unless((int) session('created_order_id') === (int) $order->id, 404);
        return view('orders.confirmation', compact('order'));
    }

    public function trackForm()
    {
        return view('orders.track');
    }

    public function track(Request $request)
    {
        $data = $request->validate(['phone' => ['required', 'string', 'max:30'], 'tracking_code' => ['required', 'digits:6']]);
        $phone = preg_replace('/[\s+()-]/', '', $data['phone']);
        if (str_starts_with($phone, '0')) $phone = '254' . substr($phone, 1);
        elseif (preg_match('/^[17]/', $phone)) $phone = '254' . $phone;

        $order = Order::with('items')
            ->where('tracking_code', $data['tracking_code'])
            ->where('phone', $phone)
            ->first();

        if (!$order) {
            return back()->withErrors(['tracking_code' => 'We could not find an order with that phone number and tracking code.'])->withInput();
        }

        return view('orders.track-result', compact('order'));
    }
}
