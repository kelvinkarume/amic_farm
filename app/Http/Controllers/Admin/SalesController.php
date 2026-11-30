<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Order;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    private const CATEGORIES = [
        'chicken' => 'Chicken',
        'eggs' => 'Eggs',
        'feeds' => 'Feeds',
        'vaccines' => 'Vaccines',
    ];

    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');
        abort_unless(in_array($filter, ['all', 'week', 'month', 'year'], true), 404);
        $category = $request->query('category', 'all');
        abort_unless($category === 'all' || array_key_exists($category, self::CATEGORIES), 404);

        $ordersQuery = Order::with(['product', 'items.product'])
            ->whereIn('status', ['completed', 'delivered']);
        $expensesQuery = Expense::query();

        if ($filter === 'week') {
            $from = now()->startOfWeek();
            $to = now()->endOfWeek();
            $ordersQuery->whereRaw('COALESCE(paid_at, updated_at) BETWEEN ? AND ?', [$from, $to]);
            $expensesQuery->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()]);
        } elseif ($filter === 'month') {
            $from = now()->startOfMonth();
            $to = now()->endOfMonth();
            $ordersQuery->whereRaw('COALESCE(paid_at, updated_at) BETWEEN ? AND ?', [$from, $to]);
            $expensesQuery->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()]);
        } elseif ($filter === 'year') {
            $from = now()->startOfYear();
            $to = now()->endOfYear();
            $ordersQuery->whereRaw('COALESCE(paid_at, updated_at) BETWEEN ? AND ?', [$from, $to]);
            $expensesQuery->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()]);
        }

        $orders = $ordersQuery->latest('updated_at')->get();
        $expenses = $expensesQuery->latest('expense_date')->latest()->get();
        $categoryRevenue = array_fill_keys(array_keys(self::CATEGORIES), 0.0);
        $salesRows = [];

        foreach ($orders as $order) {
            $lines = $order->items->isNotEmpty()
                ? $order->items->map(fn ($item) => [
                    'name' => $item->product_name,
                    'type' => $item->product_type ?: $item->product?->type,
                    'quantity' => $item->quantity,
                    'amount' => (float) $item->line_total,
                ])
                : collect($order->product ? [[
                    'name' => $order->product->name,
                    'type' => $order->product->type,
                    'quantity' => $order->quantity ?: 1,
                    'amount' => (float) $order->total_amount,
                ]] : []);

            foreach ($lines as $line) {
                $group = $this->groupForType($line['type']);
                if (!$group) continue;
                $categoryRevenue[$group] += $line['amount'];
                if ($category !== 'all' && $category !== $group) continue;
                $salesRows[] = [
                    'order' => $order,
                    'paid_at' => $order->paid_at ?? $order->updated_at,
                    'name' => $line['name'],
                    'type' => $line['type'],
                    'category_label' => self::CATEGORIES[$group],
                    'quantity' => $line['quantity'],
                    'amount' => $line['amount'],
                ];
            }
        }

        $totalRevenue = array_sum($categoryRevenue);
        $totalExpenses = (float) $expenses->sum('amount');
        $netProfit = $totalRevenue - $totalExpenses;
        $selectedRevenue = $category === 'all' ? $totalRevenue : $categoryRevenue[$category];
        $businessAreaExpenses = ['chicken' => 0.0, 'eggs' => 0.0, 'feeds' => 0.0, 'vaccines' => 0.0, 'overhead' => 0.0];
        foreach ($expenses as $expense) {
            $area = $expense->business_area ?: 'overhead';
            if (array_key_exists($area, $businessAreaExpenses)) $businessAreaExpenses[$area] += (float) $expense->amount;
        }
        $selectedDirectExpenses = $category === 'all' ? $totalExpenses : $businessAreaExpenses[$category];
        $selectedBalance = $selectedRevenue - $selectedDirectExpenses;

        $cashflowLabels = [];
        $cashflowRevenue = [];
        $cashflowExpenses = [];
        $revenueByMonth = [];
        $expensesByMonth = [];
        for ($offset = 5; $offset >= 0; $offset--) {
            $month = now()->startOfMonth()->subMonths($offset);
            $key = $month->format('Y-m');
            $cashflowLabels[] = $month->format('M Y');
            $revenueByMonth[$key] = 0.0;
            $expensesByMonth[$key] = 0.0;
        }

        $chartOrders = Order::with(['items', 'product'])
            ->whereIn('status', ['completed', 'delivered'])
            ->whereRaw('COALESCE(paid_at, updated_at) >= ?', [now()->startOfMonth()->subMonths(5)])
            ->get();
        foreach ($chartOrders as $order) {
            $key = ($order->paid_at ?? $order->updated_at)->format('Y-m');
            if (!array_key_exists($key, $revenueByMonth)) continue;
            if ($order->items->isNotEmpty()) {
                foreach ($order->items as $item) $revenueByMonth[$key] += (float) $item->line_total;
            } elseif ($order->product) {
                $revenueByMonth[$key] += (float) $order->total_amount;
            }
        }
        $chartExpenses = Expense::whereBetween('expense_date', [now()->startOfMonth()->subMonths(5)->toDateString(), now()->toDateString()])->get();
        foreach ($chartExpenses as $expense) {
            $key = $expense->expense_date->format('Y-m');
            if (array_key_exists($key, $expensesByMonth)) $expensesByMonth[$key] += (float) $expense->amount;
        }

        foreach (array_keys($revenueByMonth) as $key) {
            $cashflowRevenue[] = round($revenueByMonth[$key], 2);
            $cashflowExpenses[] = round($expensesByMonth[$key], 2);
        }

        return view('admin.sales.index', [
            'orders' => $orders,
            'salesRows' => $salesRows,
            'expenses' => $expenses,
            'filter' => $filter,
            'category' => $category,
            'categories' => self::CATEGORIES,
            'categoryRevenue' => $categoryRevenue,
            'totalRevenue' => $totalRevenue,
            'selectedRevenue' => $selectedRevenue,
            'businessAreaExpenses' => $businessAreaExpenses,
            'selectedDirectExpenses' => $selectedDirectExpenses,
            'selectedBalance' => $selectedBalance,
            'totalExpenses' => $totalExpenses,
            'netProfit' => $netProfit,
            'cashflowLabels' => $cashflowLabels,
            'cashflowRevenue' => $cashflowRevenue,
            'cashflowExpenses' => $cashflowExpenses,
        ]);
    }

    private function groupForType(?string $type): ?string
    {
        return match ($type) {
            'chick', 'big_chicken' => 'chicken',
            'egg' => 'eggs',
            'feed' => 'feeds',
            'vaccine' => 'vaccines',
            default => null,
        };
    }
}
