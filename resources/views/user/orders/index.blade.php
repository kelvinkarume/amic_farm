@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">My Orders</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        @forelse($orders as $order)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm rounded-3">
                    @if($order->product)
                        <img src="{{ asset('storage/images/' . $order->product->image) }}" 
                             class="card-img-top" 
                             style="height: 180px; object-fit: cover;" 
                             alt="{{ $order->product->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ Str::title(str_replace('_',' ',$order->product->name)) }}</h5>
                            <p>Quantity: {{ $order->quantity }}</p>
                            <p>Price (per unit): KES {{ number_format($order->product->price, 2) }}</p>
                            <p><strong>Total: KES {{ number_format($order->total_amount, 2) }}</strong></p> <!-- ✅ Total added -->
                            <p>Status: 
                                @if($order->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-success">Delivered</span>
                                @endif
                            </p>
                        </div>
                    @else
                        <div class="card-body text-center">
                            <h5 class="card-title text-danger">Product not available</h5>
                            <p>Quantity: {{ $order->quantity }}</p>
                            <p>Status: 
                                @if($order->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-success">Delivered</span>
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center">No orders yet.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection