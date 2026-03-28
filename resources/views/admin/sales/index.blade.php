@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Sales Overview</h1>

    <!-- Filter Buttons -->
    <div class="mb-3">
        <a href="{{ route('admin.sales.index', ['filter' => 'all']) }}" 
           class="btn {{ $filter === 'all' ? 'btn-secondary' : 'btn-outline-secondary' }} btn-sm">All Time</a>
        <a href="{{ route('admin.sales.index', ['filter' => 'week']) }}" 
           class="btn {{ $filter === 'week' ? 'btn-primary' : 'btn-outline-primary' }} btn-sm">This Week</a>
        <a href="{{ route('admin.sales.index', ['filter' => 'month']) }}" 
           class="btn {{ $filter === 'month' ? 'btn-success' : 'btn-outline-success' }} btn-sm">This Month</a>
    </div>

    <!-- Total Sales -->
    <div class="mb-4">
        <h4>Total Sales: <span class="text-success">KES {{ number_format($totalSales, 2) }}</span></h4>
    </div>

    <!-- Sales Table -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total Amount</th>
                <th>Delivered On</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->phone }}</td>
                <td>
                    @if($order->product)
                        <img src="{{ asset('storage/images/' . $order->product->image) }}" width="50" class="me-1" alt="{{ $order->product->name }}">
                        {{ Str::title(str_replace('_', ' ', $order->product->name)) }}
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $order->quantity ?? 1 }}</td>
                <td>KES {{ number_format($order->total_amount, 2) }}</td>
                <td>{{ $order->updated_at->format('d M, Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted">No delivered orders found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection