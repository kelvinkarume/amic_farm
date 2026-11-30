@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Orders Management</h1>

    <!-- Flash messages -->
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-3">{{ session('success') }}</div>
    @endif

    <!-- Status Filters -->
    <div class="mb-4 d-flex gap-1 flex-wrap">
        <a href="{{ route('admin.orders.index') }}" 
           class="btn btn-sm {{ is_null($statusFilter) ? 'btn-secondary' : 'btn-outline-secondary' }}">
            All Orders
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" 
           class="btn btn-sm {{ $statusFilter === 'pending' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }}">
            Pending Payment
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending_confirmation']) }}" class="btn btn-sm {{ $statusFilter === 'pending_confirmation' ? 'btn-info' : 'btn-outline-info' }}">Cash Awaiting Confirmation</a>
        <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" 
           class="btn btn-sm {{ $statusFilter === 'completed' ? 'btn-success' : 'btn-outline-success' }}">
            Paid (M-Pesa)
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" 
           class="btn btn-sm {{ $statusFilter === 'delivered' ? 'btn-primary' : 'btn-outline-primary' }}">
            Delivered
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'failed']) }}" 
           class="btn btn-sm {{ $statusFilter === 'failed' ? 'btn-danger' : 'btn-outline-danger' }}">
            Failed
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">ID</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Products / Payment</th>
                        <th class="text-center">Qty</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="ps-3 fw-bold">#{{ $order->id }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td><code>{{ $order->phone }}</code></td>
                        <td>
                            @if($order->items->isNotEmpty())
                                <div class="fw-semibold">{{ $order->items->pluck('product_name')->join(', ') }}</div>
                                <small class="text-muted">{{ strtoupper($order->payment_method ?? 'legacy') }} · Code {{ $order->tracking_code ?? '—' }}</small>
                                @if($order->mpesa_receipt_number)<small class="text-muted d-block">Receipt: {{ $order->mpesa_receipt_number }}</small>@endif
                            @elseif($order->product)
                                <div class="d-flex align-items-center">
                                    @if($order->product->image)
                                        <img loading="lazy" decoding="async" src="{{ asset('storage/' . $order->product->image) }}"
                                             alt="{{ $order->product->name }}" 
                                             width="40" height="40" class="rounded me-2 border style-cover">
                                    @endif
                                    <div>
                                        <span class="d-block fw-semibold">{{ ucfirst(str_replace('_',' ',$order->product->name)) }}</span>
                                        @if($order->mpesa_receipt_number)
                                            <small class="text-muted d-block">Receipt: <strong class="text-dark">{{ $order->mpesa_receipt_number }}</strong></small>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $order->quantity ?? 1 }}</td>
                        <td class="fw-bold text-success">KES {{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            @if($order->status == 'pending_confirmation')
                                <span class="badge bg-info text-dark rounded-pill">Cash: Awaiting Confirmation</span>
                            @elseif($order->status == 'pending')
                                <span class="badge bg-warning text-dark px-2.5 py-1.5 rounded-pill">Awaiting M-Pesa</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success px-2.5 py-1.5 rounded-pill">Paid via M-Pesa</span>
                            @elseif($order->status == 'delivered')
                                <span class="badge bg-primary px-2.5 py-1.5 rounded-pill">Delivered</span>
                            @elseif($order->status == 'failed')
                                <span class="badge bg-danger px-2.5 py-1.5 rounded-pill">Failed</span>
                            @else
                                <span class="badge bg-secondary rounded-pill">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-info btn-sm text-white fw-medium">
                                    View
                                </a>

                                @if($order->status === 'pending_confirmation')
                                    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="d-inline">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="status" value="completed">
                                        <button class="btn btn-success btn-sm fw-medium">Confirm Cash</button>
                                    </form>
                                @endif

                                <!-- Only paid orders can be marked as delivered. -->
                                @if($order->status === 'completed')
                                    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="delivered">
                                        <button class="btn btn-success btn-sm fw-medium">
                                            Ship / Deliver
                                        </button>
                                    </form>
                                @endif

                                @if(!in_array($order->status, ['pending', 'completed', 'delivered']) && !$order->checkout_request_id && !$order->paid_at)
                                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this unpaid order permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="d-block mb-2 fs-4">📦</i> No orders found matching this category.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</div>

<style>
    .style-cover { object-fit: cover; }
</style>
@endsection
