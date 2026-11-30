@extends('orders.layout')
@section('title', 'Choose Products | AMIC Farm')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><h1 class="h2 mb-1">Choose your products</h1><p class="text-secondary mb-0">Set quantities for everything you need, then continue to checkout.</p></div><a href="{{ route('orders.track') }}">Already placed an order? Track it</a></div>
<form action="{{ route('orders.cart.update') }}" method="POST">@csrf
<div class="row g-3">
@forelse($products as $product)
    <div class="col-12 col-sm-6 col-lg-4 col-xl-3"><div class="card h-100 overflow-hidden">
        @if($product->image)<img class="product-photo" loading="lazy" decoding="async" src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">@else<div class="product-photo bg-success-subtle d-flex align-items-center justify-content-center text-success">AMIC Farm</div>@endif
        <div class="card-body d-flex flex-column"><h2 class="h5">{{ Str::title(str_replace('_',' ',$product->name)) }}</h2><p class="text-success fw-bold mb-1">KES {{ number_format($product->price, 2) }}</p><p class="small text-secondary">{{ $product->stock }} available</p>
            <label for="qty-{{ $product->id }}" class="form-label mt-auto">Quantity</label><input id="qty-{{ $product->id }}" class="form-control" type="number" min="0" max="{{ $product->stock }}" name="items[{{ $product->id }}]" value="{{ old('items.'.$product->id, $cart[$product->id] ?? 0) }}">
        </div>
    </div></div>
@empty <div class="col-12"><div class="alert alert-info">There are no products currently in stock.</div></div>@endforelse
</div>
<div class="sticky-bottom bg-white border rounded-3 shadow-sm p-3 mt-4 d-flex justify-content-between align-items-center"><span class="text-secondary">Choose one or more products to continue.</span><button class="btn btn-success btn-lg" type="submit">Continue to Checkout</button></div>
</form>
@endsection
