@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1>Add New Product</h1>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary mb-3">Back to Products</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Product Type</label>
            <select name="type" class="form-select" required>
                <option value="">Select type</option>
                <option value="chick" {{ old('type') == 'chick' ? 'selected' : '' }}>Chick</option>
                <option value="big_chicken" {{ old('type') == 'big_chicken' ? 'selected' : '' }}>Big Chicken</option>
                <option value="egg" {{ old('type') == 'egg' ? 'selected' : '' }}>Egg</option>
                <option value="feed" {{ old('type') == 'feed' ? 'selected' : '' }}>Feed</option>
                <option value="vaccine" {{ old('type') == 'vaccine' ? 'selected' : '' }}>Vaccine</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="hatch_date" class="form-label">Hatch Date (optional)</label>
            <input type="date" name="hatch_date" class="form-control" value="{{ old('hatch_date') }}">
            <small class="text-muted">Only for chicks or big chickens</small>
        </div>

        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ old('stock', 0) }}" min="0" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price (KSh)</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', 0) }}" min="0" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Product Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">Create Product</button>
    </form>
</div>
@endsection