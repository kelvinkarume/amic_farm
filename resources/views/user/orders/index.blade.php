@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">My Orders</h2>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        @forelse($orders as $order)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-3">
                    @if($order->product)
                        @if($order->product->image)
                            <!-- ✅ FIXED STORAGE URL (Removed the duplicate 'images/' folder path) -->
                            <img loading="lazy" decoding="async" src="{{ asset('storage/' . $order->product->image) }}"
                                 class="card-img-top" 
                                 style="height: 180px; object-fit: cover;" 
                                 alt="{{ $order->product->name }}">
                        @else
                            <!-- Fallback UI if the product is available but lacks a custom image -->
                            <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted card-img-top" style="height: 180px;">
                                <span class="fw-bold text-uppercase small">No Image Available</span>
                            </div>
                        @endif

                        <div class="card-body">
                            <h5 class="card-title text-dark fw-semibold mb-3">{{ Str::title(str_replace('_',' ',$order->product->name)) }}</h5>
                            
                            <p class="mb-2 text-muted">Quantity: <span class="text-dark fw-medium">{{ $order->quantity }}</span></p>
                            <p class="mb-2 text-muted">Price (per unit): <span class="text-dark fw-medium">KES {{ number_format($order->product->price, 2) }}</span></p>
                            <p class="mb-3 text-muted">Total: <span class="text-success fw-bold">KES {{ number_format($order->total_amount, 2) }}</span></p>
                            
                            <p class="mb-0 text-muted">Status: 
                                @if($order->status == 'pending')
                                    <span class="badge bg-warning-subtle text-warning border px-2 py-1 rounded">Pending</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border px-2 py-1 rounded">Delivered</span>
                                @endif
                            </p>
                        </div>
                    @else
                        <!-- Handle completely deleted/missing products safely -->
                        <div class="card-body text-center d-flex flex-column justify-content-center py-4">
                            <h5 class="card-title text-danger fw-semibold mb-3">Product Not Available</h5>
                            <p class="mb-2 text-muted">Quantity Ordered: <span class="text-dark fw-medium">{{ $order->quantity }}</span></p>
                            <p class="mb-3 text-muted">Status: 
                                @if($order->status == 'pending')
                                    <span class="badge bg-warning-subtle text-warning border px-2 py-1 rounded">Pending</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border px-2 py-1 rounded">Delivered</span>
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 text-muted">
                    <p class="mb-0 fs-5">📦 You haven't placed any farm orders yet.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- Extra layout styling -->
<style>
.card-img-top {
    border-top-left-radius: 0.5rem !important;
    border-top-right-radius: 0.5rem !important;
}
</style>
@endsection
