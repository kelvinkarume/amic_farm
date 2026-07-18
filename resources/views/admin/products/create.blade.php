@extends('admin.layouts.app')

@section('content')
<div class="container" style="max-width: 800px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Add New Product</h2>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
            ← Back to Products
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3 p-4">
        <!-- ✅ Multipart Form Enabled for Image Uploads -->
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Product Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Kenbro Layer Chickens" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="type" class="form-label fw-semibold">Product Type</label>
                    <select id="type" name="type" class="form-select" required>
                        <option value="">Select type</option>
                        <option value="chick" {{ old('type') == 'chick' ? 'selected' : '' }}>Chick</option>
                        <option value="big_chicken" {{ old('type') == 'big_chicken' ? 'selected' : '' }}>Big Chicken</option>
                        <option value="egg" {{ old('type') == 'egg' ? 'selected' : '' }}>Egg</option>
                        <option value="feed" {{ old('type') == 'feed' ? 'selected' : '' }}>Feed</option>
                        <option value="vaccine" {{ old('type') == 'vaccine' ? 'selected' : '' }}>Vaccine</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="hatch_date" class="form-label fw-semibold">Hatch Date <span class="text-muted font-weight-normal">(optional)</span></label>
                    <input type="date" id="hatch_date" name="hatch_date" class="form-control" value="{{ old('hatch_date') }}">
                    <small class="text-muted d-block mt-1">Applicable only for livestock batches</small>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="stock" class="form-label fw-semibold">Initial Stock Level</label>
                    <input type="number" id="stock" name="stock" class="form-control" value="{{ old('stock', 0) }}" min="0" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label fw-semibold">Price per Unit (KSh)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted">KES</span>
                        <input type="number" step="0.01" id="price" name="price" class="form-control" value="{{ old('price', 0) }}" min="0" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Provide basic item descriptions, specifications, or packaging details details...">{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label fw-semibold">Product Feature Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                <small class="text-muted d-block mt-1">Recommended format: Square JPG/PNG under 2MB.</small>
            </div>

            <button type="submit" class="btn btn-success px-4 py-2 fw-medium">Save & Create Product</button>
        </form>
    </div>
</div>
@endsection