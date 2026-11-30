@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h2 fw-bold mb-1">Business Expenses</h1><p class="text-muted mb-0">Record operating costs to calculate cash flow and net profit.</p></div>
        <a class="btn btn-outline-success" href="{{ route('admin.sales.index') }}">View financial dashboard</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="card mb-4"><div class="card-body d-flex justify-content-between align-items-center"><div><div class="small text-uppercase text-muted fw-bold">Recorded expenses to date</div><div class="fs-3 fw-bold text-danger">KES {{ number_format($totalExpenses, 2) }}</div></div><span class="fs-1" aria-hidden="true">↘</span></div></div>

    <div class="row g-4">
        <div class="col-xl-4"><div class="card"><div class="card-body p-4"><h2 class="h5 mb-3">Add an expense</h2>
            <form method="POST" action="{{ route('admin.expenses.store') }}">@csrf
                <div class="mb-3"><label class="form-label" for="category">Category</label><select class="form-select" id="category" name="category" required><option value="">Choose category</option>@foreach($categories as $expenseCategory)<option value="{{ $expenseCategory }}" @selected(old('category') === $expenseCategory)>{{ $expenseCategory }}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label" for="business_area">Business area</label><select class="form-select" id="business_area" name="business_area" required>@foreach($businessAreas as $key => $label)<option value="{{ $key }}" @selected(old('business_area', 'overhead') === $key)>{{ $label }}</option>@endforeach</select><div class="form-text">Choose the product line this cost supports, or shared overhead.</div></div>
                <div class="mb-3"><label class="form-label" for="description">What was it for?</label><input class="form-control" id="description" name="description" value="{{ old('description') }}" maxlength="255" required></div>
                <div class="mb-3"><label class="form-label" for="amount">Amount (KES)</label><input class="form-control" id="amount" name="amount" type="number" min="0.01" step="0.01" value="{{ old('amount') }}" required></div>
                <div class="mb-3"><label class="form-label" for="expense_date">Date paid</label><input class="form-control" id="expense_date" name="expense_date" type="date" max="{{ now()->toDateString() }}" value="{{ old('expense_date', now()->toDateString()) }}" required></div>
                <div class="mb-4"><label class="form-label" for="payment_method">Paid using</label><select class="form-select" id="payment_method" name="payment_method"><option value="">Select (optional)</option>@foreach(['cash' => 'Cash', 'mpesa' => 'M-Pesa', 'bank' => 'Bank transfer', 'other' => 'Other'] as $value => $label)<option value="{{ $value }}" @selected(old('payment_method') === $value)>{{ $label }}</option>@endforeach</select></div>
                <button class="btn btn-danger w-100">Save Expense</button>
            </form>
        </div></div></div>

        <div class="col-xl-8"><div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Date</th><th>Category</th><th>Business area</th><th>Description</th><th>Method</th><th>Recorded by</th><th class="text-end">Amount</th><th></th></tr></thead><tbody>
            @forelse($expenses as $expense)<tr><td>{{ $expense->expense_date->format('d M Y') }}</td><td>{{ $expense->category }}</td><td>{{ ucfirst($expense->business_area ?? 'overhead') }}</td><td>{{ $expense->description }}</td><td class="text-capitalize">{{ $expense->payment_method ?? '—' }}</td><td>{{ $expense->recorder?->name ?? '—' }}</td><td class="text-end fw-semibold text-danger">KES {{ number_format($expense->amount, 2) }}</td><td class="text-end"><form method="POST" action="{{ route('admin.expenses.destroy', $expense) }}" onsubmit="return confirm('Delete this expense entry?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
            @empty<tr><td colspan="8" class="text-center text-muted py-5">No expense records yet. Add the farm’s first expense using the form.</td></tr>@endforelse
        </tbody></table></div>@if($expenses->hasPages())<div class="card-body">{{ $expenses->links() }}</div>@endif</div></div>
    </div>
</div>
@endsection
