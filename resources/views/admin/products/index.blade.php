@extends('admin.layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Products</h1>
            <p class="lead text-muted mb-0">All farm products listed here</p>
        </div>
        <!-- Add New Product Button -->
        <a href="{{ route('admin.products.create') }}" class="btn btn-success">Add New Product</a>
    </div>

    <!-- Flash messages -->
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-3">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Hatch Date</th>
                        <th>Stock</th>
                        <th>Price (KES)</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products ?? [] as $product)
                    <tr>
                        <td class="ps-3 fw-bold">#{{ $product->id }}</td>
                        <td>
                            @if($product->image)
                                <!-- ✅ FIXED STORAGE URL (Handles database values gracefully) -->
                                <img loading="lazy" decoding="async" src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}" 
                                     width="50" height="50" class="rounded border" style="object-fit: cover;">
                            @else
                                <div class="bg-light rounded border d-flex align-items-center justify-content-center text-muted fw-bold" style="width: 50px; height: 50px; font-size: 11px;">
                                    NO IMG
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $product->name }}</td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">
                                {{ Str::title(str_replace('_',' ',$product->type)) }}
                            </span>
                        </td>
                        <td>{{ $product->hatch_date ? \Carbon\Carbon::parse($product->hatch_date)->format('M d, Y') : '-' }}</td>
                        <td>
                            @if($product->stock <= 5)
                                <span class="text-danger fw-bold">{{ $product->stock }} <small>(Low)</small></span>
                            @else
                                <span class="text-dark">{{ $product->stock }}</span>
                            @endif
                        </td>
                        <td class="fw-bold text-success">KES {{ number_format($product->price, 2) }}</td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-info btn-sm text-white fw-medium">
                                    Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product record permanently?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="d-block mb-2 fs-3">🌾</i> No farm products added yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
</div>
@endsection
