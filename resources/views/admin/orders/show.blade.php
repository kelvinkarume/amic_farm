@extends('admin.layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Order Information Summary</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">
            ← Back to Orders List
        </a>
    </div>

    <div class="row g-4">
        <!-- Main Order Summary Info Card -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-3 p-4 mb-4">
                <h4 class="mb-3 border-bottom pb-2 text-muted fw-bold">Order Details</h4>
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Order ID:</div>
                    <div class="col-sm-8 fw-bold">#{{ $order->id }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Order Placed:</div>
                    <div class="col-sm-8">{{ $order->created_at->format('M d, Y \a\t h:i A') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Fulfillment Status:</div>
                    <div class="col-sm-8">
                        @if($order->status == 'pending_confirmation')
                            <span class="badge bg-info text-dark">Cash order: waiting for admin confirmation</span>
                        @elseif($order->status == 'pending')
                            <span class="badge bg-warning text-dark px-2.5 py-1.5">Waiting for M-Pesa payment</span>
                        @elseif($order->status == 'completed')
                            <span class="badge bg-success px-2.5 py-1.5">Awaiting Processing (Paid)</span>
                        @elseif($order->status == 'delivered')
                            <span class="badge bg-primary px-2.5 py-1.5">Handed over / Dispatched</span>
                        @else
                            <span class="badge bg-danger px-2.5 py-1.5">Transaction Aborted</span>
                        @endif
                    </div>
                </div>

                <h4 class="mt-4 mb-3 border-bottom pb-2 text-muted fw-bold">Product Summary</h4>
                @if($order->items->isNotEmpty())
                    @foreach($order->items as $item)
                    <div class="d-flex align-items-center bg-light p-3 rounded-3 mb-2">
                        <div class="flex-grow-1"><h6 class="mb-1 fw-bold">{{ $item->product_name }}</h6><small class="text-muted">KES {{ number_format($item->unit_price, 2) }} × {{ $item->quantity }}</small></div>
                        <div class="text-end fw-bold text-success">KES {{ number_format($item->line_total, 2) }}</div>
                    </div>
                    @endforeach
                @elseif($order->product)
                    <div class="d-flex align-items-center bg-light p-3 rounded-3">
                        @if($order->product->image)
                            <!-- ✅ FIXED STORAGE SUBFOLDER PATH -->
                            <img loading="lazy" decoding="async" src="{{ asset('storage/images/' . $order->product->image) }}"
                                 width="70" height="70" class="rounded border me-3" style="object-fit: cover;">
                        @else
                            <div class="bg-secondary-subtle rounded border me-3 d-flex align-items-center justify-content-center text-muted fw-bold" style="width: 70px; height: 70px;">
                                No Image
                            </div>
                        @endif
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold">{{ ucfirst(str_replace('_',' ',$order->product->name)) }}</h6>
                            <small class="text-muted d-block">Unit Cost: KES {{ number_format($order->product->price, 2) }}</small>
                            <small class="text-muted">Quantity: {{ $order->quantity ?? 1 }} items</small>
                        </div>
                        <div class="text-end fw-bold text-success fs-5">
                            KES {{ number_format($order->total_amount, 2) }}
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning">Linked inventory product details record missing.</div>
                @endif
            </div>
        </div>

        <!-- M-Pesa & Customer Details Column -->
        <div class="col-md-5">
            <!-- Customer Summary card -->
            <div class="card border-0 shadow-sm rounded-3 p-4 mb-4">
                <h4 class="mb-3 border-bottom pb-2 text-muted fw-bold">Customer Profiles</h4>
                <p class="mb-1"><strong>Name:</strong> {{ $order->customer_name }}</p>
                <p class="mb-0"><strong>Phone:</strong> <code class="fs-6 text-dark fw-bold">{{ $order->phone }}</code></p>
                <p class="mb-1 mt-2"><strong>Location:</strong> {{ $order->location ?? 'Not recorded' }}</p>
                <p class="mb-1"><strong>Payment:</strong> {{ strtoupper($order->payment_method ?? 'legacy') }}</p>
                <p class="mb-0"><strong>Order code:</strong> {{ $order->tracking_code ?? '—' }}</p>
            </div>

            <!-- Transaction Metadata Card -->
            @if($order->checkout_request_id || $order->mpesa_receipt_number)
                <div class="card border-0 shadow-sm rounded-3 p-4 bg-white border-start border-4 {{ $order->status === 'failed' ? 'border-danger' : 'border-success' }}">
                    <h4 class="mb-3 text-muted fw-bold">M-Pesa Gateway Tracking</h4>
                    
                    @if($order->mpesa_receipt_number)
                        <div class="mb-3">
                            <label class="small text-muted d-block">Safaricom Receipt Code</label>
                            <span class="fs-4 fw-bold text-dark tracking-wide">{{ $order->mpesa_receipt_number }}</span>
                        </div>
                    @endif

                    <div class="mb-0">
                        <label class="small text-muted d-block">Daraja API Checkout Reference</label>
                        <small class="font-monospace text-wrap d-block bg-light p-2 rounded text-secondary">{{ $order->checkout_request_id ?? 'N/A' }}</small>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm rounded-3 p-4 bg-light text-center text-muted">
                    No active M-Pesa tracking keys registered for this entry.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
