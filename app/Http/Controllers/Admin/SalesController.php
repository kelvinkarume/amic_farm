<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    /**
     * Display delivered orders and total sales
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');

        // Base query: only delivered orders
        $query = Order::with('product')->where('status', 'delivered');

        // Apply filter if any
        if ($filter === 'week') {
            $query->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($filter === 'month') {
            $query->whereMonth('updated_at', now()->month)
                  ->whereYear('updated_at', now()->year);
        }

        $orders = $query->latest()->get();

        // Calculate total sales correctly
        $totalSales = $orders->sum(function ($order) {
            return $order->total_amount ?? 0;
        });

        return view('admin.sales.index', compact('orders', 'totalSales', 'filter'));
    }
}