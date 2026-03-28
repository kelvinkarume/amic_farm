<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of all orders
     */
    public function index(Request $request)
    {
        // Optional: Filter by status (pending, delivered)
        $statusFilter = $request->query('status');

        $orders = Order::with('product') // eager load product
                       ->when($statusFilter, function ($query, $statusFilter) {
                           $query->where('status', $statusFilter);
                       })
                       ->latest()
                       ->get();

        return view('admin.orders.index', compact('orders', 'statusFilter'));
    }

    /**
     * Display a specific order
     */
    public function show(Order $order)
    {
        $order->load('product'); // eager load product
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Show form for editing an order (status)
     */
    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Update order (e.g., change status)
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:pending,delivered',
        ]);

        $order->update([
            'status' => $request->status
        ]);

        // ✅ FIXED: Use correct admin route
        return redirect()->route('admin.orders.index')
                         ->with('success', 'Order status updated successfully');
    }

    /**
     * Delete an order
     */
    public function destroy(Order $order)
    {
        $order->delete();

        // ✅ FIXED: Use correct admin route
        return redirect()->route('admin.orders.index')
                         ->with('success', 'Order deleted successfully');
    }

    /**
     * Optional: Mark order as delivered quickly
     */
    public function markDelivered(Order $order)
    {
        $order->update(['status' => 'delivered']);

        // ✅ FIXED: Use correct admin route
        return redirect()->route('admin.orders.index')
                         ->with('success', 'Order marked as delivered');
    }
}