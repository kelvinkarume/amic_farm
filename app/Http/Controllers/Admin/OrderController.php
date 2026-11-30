<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of all orders with extended M-Pesa status visibility
     */
    public function index(Request $request)
    {
        // Filter by status (pending, completed, failed, delivered)
        $statusFilter = $request->query('status');

        $orders = Order::with('product')
                       ->when($statusFilter, function ($query, $statusFilter) {
                           $query->where('status', $statusFilter);
                       })
                       ->latest()
                       ->get();

        return view('admin.orders.index', compact('orders', 'statusFilter'));
    }

    /**
     * Display a specific order with transaction tracking particulars
     */
    public function show(Order $order)
    {
        $order->load('product'); 
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Show form for editing an order
     */
    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Update order status safely
     */
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|string|in:failed,delivered',
        ]);

        if ($data['status'] === 'delivered' && $order->status !== 'completed') {
            return back()->withErrors([
                'status' => 'Only paid orders can be marked as delivered.',
            ]);
        }

        $order->update(['status' => $data['status']]);

        return redirect()->route('admin.orders.index')
                         ->with('success', 'Order status updated successfully');
    }

    /**
     * Delete an order record
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
                         ->with('success', 'Order deleted successfully');
    }

    /**
     * Quick action to finalize delivery dispatch
     */
    public function markDelivered(Order $order)
    {
        $order->update(['status' => 'delivered']);

        return redirect()->route('admin.orders.index')
                         ->with('success', 'Order marked as delivered');
    }
}
