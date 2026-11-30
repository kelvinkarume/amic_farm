<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    private const CATEGORIES = ['Feed purchase', 'Chicks and poultry', 'Egg production', 'Vaccines and veterinary', 'Labor', 'Transport', 'Utilities', 'Equipment and repairs', 'Packaging', 'Other'];
    private const BUSINESS_AREAS = ['chicken' => 'Chicken', 'eggs' => 'Eggs', 'feeds' => 'Feeds', 'vaccines' => 'Vaccines', 'overhead' => 'Shared overhead'];

    public function index()
    {
        $expenses = Expense::with('recorder')->latest('expense_date')->latest()->paginate(20);
        $totalExpenses = Expense::sum('amount');
        return view('admin.expenses.index', ['expenses' => $expenses, 'totalExpenses' => $totalExpenses, 'categories' => self::CATEGORIES, 'businessAreas' => self::BUSINESS_AREAS]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => ['required', 'in:' . implode(',', self::CATEGORIES)],
            'business_area' => ['required', 'in:chicken,eggs,feeds,vaccines,overhead'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'expense_date' => ['required', 'date', 'before_or_equal:today'],
            'payment_method' => ['nullable', 'in:cash,mpesa,bank,other'],
        ]);
        $data['recorded_by'] = $request->user()->id;
        Expense::create($data);

        return redirect()->route('admin.expenses.index')->with('success', 'Expense recorded.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('admin.expenses.index')->with('success', 'Expense entry deleted.');
    }
}
