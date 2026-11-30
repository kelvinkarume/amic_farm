@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1>Admin Dashboard</h1>
    <p class="lead">Welcome Amic Farm</p>

    <hr class="my-4">

    <!-- Products Grid -->
    <h3 class="mb-3">All Products</h3>
    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ route('admin.products.edit', $product) }}" class="text-decoration-none">
                    <div class="card h-100 shadow-sm border-0 rounded-3 hover-scale">
                        @if($product->image)
                            <!-- ✅ FIXED STORAGE URL (Removed the duplicate 'images/' segment) -->
                            <img loading="lazy" decoding="async" src="{{ asset('storage/' . $product->image) }}"
                                 class="card-img-top" 
                                 style="height: 150px; object-fit: cover;"
                                 alt="{{ $product->name }}">
                        @else
                            <!-- Fallback UI if an image is missing -->
                            <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted card-img-top" style="height: 150px;">
                                <span class="fw-bold text-uppercase small">No Image Attached</span>
                            </div>
                        @endif
                        <div class="card-body text-center">
                            <h6 class="card-title text-dark fw-semibold mb-0">{{ Str::title(str_replace('_',' ',$product->name)) }}</h6>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted">No products available.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Extra CSS for hover effect -->
<style>
.hover-scale {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-scale:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
.card-img-top {
    border-top-left-radius: 0.5rem !important;
    border-top-right-radius: 0.5rem !important;
}
</style>
@endsection
