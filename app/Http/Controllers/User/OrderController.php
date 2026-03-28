<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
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
     * Store a new order
     */
    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1', // default = 1 if not provided
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity ?? 1;

        // ✅ Correct total amount calculation
        $totalAmount = $product->price * $quantity;

        // Create order
        Order::create([
            'user_id'       => Auth::id(),
            'customer_name' => Auth::user()->name,
            'phone'         => Auth::user()->phone ?? 'N/A',
            'product_id'    => $product->id,
            'quantity'      => $quantity,
            'total_amount'  => $totalAmount,
            'status'        => 'pending',
        ]);

        return redirect()->back()->with('success', 'Order placed successfully!');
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