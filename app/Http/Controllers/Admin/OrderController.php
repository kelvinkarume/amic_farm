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

        $orders = Order::with(['product', 'items'])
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
        $order->load(['product', 'items']);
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
            'status' => 'required|string|in:completed,failed,delivered',
        ]);

        if ($data['status'] === 'completed' && $order->status !== 'pending_confirmation') {
            return back()->withErrors(['status' => 'Only cash orders waiting for admin confirmation can be confirmed here.']);
        }

        if ($data['status'] === 'delivered' && $order->status !== 'completed') {
            return back()->withErrors([
                'status' => 'Only paid orders can be marked as delivered.',
            ]);
        }

        if ($data['status'] === 'completed') {
            \Illuminate\Support\Facades\DB::transaction(function () use ($order) {
                $locked = Order::whereKey($order->id)->lockForUpdate()->first();
                if ($locked->status !== 'pending_confirmation') {
                    abort(422, 'This order has already been processed.');
                }
                $locked->update(['status' => 'completed', 'stock_reserved' => false, 'paid_at' => now()]);
            });
        } elseif ($data['status'] === 'failed') {
            \Illuminate\Support\Facades\DB::transaction(function () use ($order) {
                $locked = Order::whereKey($order->id)->lockForUpdate()->with('items')->first();
                if ($locked->stock_reserved) {
                    foreach ($locked->items as $item) {
                        if ($item->product_id) \App\Models\Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                    $locked->update(['stock_reserved' => false]);
                }
                $locked->update(['status' => 'failed']);
            });
        } else {
            $order->update(['status' => $data['status']]);
        }

        return redirect()->route('admin.orders.index')
                         ->with('success', 'Order status updated successfully');
    }

    /**
     * Delete an order record
     */
    public function destroy(Order $order)
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($order) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->with('items')->first();
            if ($locked->stock_reserved) {
                foreach ($locked->items as $item) {
                    if ($item->product_id) \App\Models\Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }
            $locked->delete();
        });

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
