@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1>Products</h1>
    <p class="lead">All farm products listed here</p>

    <!-- Add New Product Button -->
    <a href="{{ route('admin.products.create') }}" class="btn btn-success mb-3">Add New Product</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th> <!-- ✅ Added Image Column -->
                <th>Name</th>
                <th>Type</th>
                <th>Hatch Date</th>
                <th>Stock</th>
                <th>Price (KES)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products ?? [] as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="50">
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $product->name }}</td>
                <td>{{ Str::title(str_replace('_',' ',$product->type)) }}</td>
                <td>{{ $product->hatch_date ?? '-' }}</td>
                <td>{{ $product->stock }}</td>
                <td>{{ number_format($product->price, 2) }}</td>
                <td>
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-info btn-sm mb-1">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm mb-1">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center text-muted">No products found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection