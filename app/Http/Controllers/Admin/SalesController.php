<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    /**
     * Display paid orders and dynamic total sales metrics
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');

        // Capture both paid states: 'completed' (paid via webhook) & 'delivered' (fulfilled)
        $query = Order::with('product')->whereIn('status', ['completed', 'delivered']);

        // Apply time-frame parameters
        if ($filter === 'week') {
            $query->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($filter === 'month') {
            $query->whereMonth('updated_at', now()->month)
                  ->whereYear('updated_at', now()->year);
        }

        $orders = $query->latest()->get();

        // Compute cumulative income values securely
        $totalSales = $orders->sum(function ($order) {
            return $order->total_amount ?? 0;
        });

        return view('admin.sales.index', compact('orders', 'totalSales', 'filter'));
    }
}