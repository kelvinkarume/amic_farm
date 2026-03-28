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
            <div class="col-md-3">
                <a href="{{ route('admin.products.edit', $product) }}" class="text-decoration-none">
                    <div class="card h-100 shadow-sm border-0 rounded-3 hover-scale">
                        <img src="{{ asset('storage/images/' . $product->image) }}" 
                             class="card-img-top rounded-top-3" 
                             style="height: 150px; object-fit: cover;"
                             alt="{{ $product->name }}">
                        <div class="card-body text-center">
                            <h6 class="card-title">{{ Str::title(str_replace('_',' ',$product->name)) }}</h6>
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
    box-shadow: 0 15px 25px rgba(0,0,0,0.2);
}
.card-img-top {
    border-top-left-radius: 0.75rem;
    border-top-right-radius: 0.75rem;
}
</style>
@endsection