@extends('layouts.app')

@section('content')
@php
    // Dynamic heading based on selected type
    if($category == 'feed') {
        $heading = 'Feeds';
    } elseif($category == 'vaccination') {
        $heading = 'Vaccinations';
    } else {
        $heading = 'Chicken Products';
    }
@endphp

<div class="container">

    <!-- Flash success message -->
    @if(session('success'))
        <div class="alert alert-success my-3">
            {{ session('success') }}
        </div>
    @endif

    <!-- Flash warning message (e.g. STK push failed but order saved) -->
    @if(session('warning'))
        <div class="alert alert-warning my-3">
            {{ session('warning') }}
        </div>
    @endif

    <!-- Flash error message (e.g. invalid phone configuration) -->
    @if(session('error'))
        <div class="alert alert-danger my-3">
            {{ session('error') }}
        </div>
    @endif

    <!-- Global validation errors handler -->
    @if ($errors->any())
        <div class="alert alert-danger my-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2 class="mb-4 text-capitalize">{{ $heading }}</h2>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rounded-3 hover-scale">

                    <!-- Product image evaluation -->
                    @if($product->image)
                        <!-- ✅ FIXED STORAGE URL (Removed the duplicate 'images/' path) -->
                        <img loading="lazy" decoding="async" src="{{ asset('storage/' . $product->image) }}"
                             class="card-img-top" 
                             style="height: 180px; object-fit: cover;"
                             alt="{{ $product->name }}">
                    @else
                        <!-- Fallback gray box for missing store items -->
                        <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted card-img-top" style="height: 180px;">
                            <span class="fw-bold text-uppercase small">No Image Available</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <!-- Product name -->
                        <h5 class="card-title text-dark fw-semibold">{{ Str::title(str_replace('_',' ',$product->name)) }}</h5>

                        <!-- Product price -->
                        <p class="card-text fw-bold text-success">KES {{ number_format($product->price, 2) }}</p>

                        <!-- Order form -->
                        <form action="{{ route('user.orders.store') }}" method="POST" class="mt-auto">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <!-- Quantity Input -->
                            <div class="mb-2">
                                <label class="small text-muted fw-bold">Quantity</label>
                                <input type="number" name="quantity" class="form-control" 
                                       value="1" min="1" required>
                            </div>

                            <!-- M-Pesa Phone Input -->
                            <div class="mb-3">
                                <label class="small text-muted fw-bold">M-Pesa Phone Number</label>
                                <input type="text" name="phone" class="form-control" 
                                       placeholder="e.g. 0712345678" 
                                       value="{{ old('phone', Auth::user()->phone && Auth::user()->phone !== 'N/A' ? Auth::user()->phone : '') }}" 
                                       required>
                            </div>

                            <button class="btn btn-primary w-100 fw-bold">Pay via M-Pesa</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted">No products available in this category.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Extra CSS for card effects -->
<style>
    /* Smooth hover scale effect */
    .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-scale:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 25px rgba(0,0,0,0.15) !important;
    }

    /* Rounded card images */
    .card-img-top {
        border-top-left-radius: 0.5rem !important;
        border-top-right-radius: 0.5rem !important;
    }
</style>
@endsection
