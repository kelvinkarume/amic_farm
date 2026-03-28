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

    <h2 class="mb-4 text-capitalize">{{ $heading }}</h2>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-3">
                <div class="card h-100 shadow-sm border-0 rounded-3 hover-scale">

                    <!-- Product image -->
                    <img src="{{ asset('storage/images/' . $product->image) }}" 
                         class="card-img-top rounded-top-3" 
                         style="height: 180px; object-fit: cover;"
                         alt="{{ $product->name }}">

                    <div class="card-body d-flex flex-column">
                        <!-- Product name -->
                        <h5 class="card-title">{{ Str::title(str_replace('_',' ',$product->name)) }}</h5>

                        <!-- Product price -->
                        <p class="card-text fw-bold text-success">KES {{ number_format($product->price, 2) }}</p>

                        <!-- Order form -->
                        <form action="{{ route('user.orders.store') }}" method="POST" class="mt-auto">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <!-- Quantity optional; default to 1 -->
                            <input type="number" name="quantity" class="form-control mb-2" 
                                   value="1" min="1" required>

                            <button class="btn btn-primary w-100">Order Now</button>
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
        box-shadow: 0 15px 25px rgba(0,0,0,0.2);
    }

    /* Rounded card images */
    .card-img-top {
        border-top-left-radius: 0.75rem;
        border-top-right-radius: 0.75rem;
    }
</style>
@endsection