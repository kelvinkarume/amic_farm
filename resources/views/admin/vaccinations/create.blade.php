@extends('admin.layouts.app')

@section('content')
<div class="container py-2" style="max-width: 800px;">
    <div class="mb-4">
        <h1 class="fw-bold text-dark mb-1">Add Vaccination Log</h1>
        <p class="text-muted">Register administered medical items or scheduling benchmarks</p>
    </div>

    <div class="card border-0 shadow-sm rounded-3 p-2 bg-white">
        <div class="card-body">
            <form action="{{ route('admin.vaccinations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Chick/Chicken Select -->
                <div class="mb-3">
                    <label for="product_id" class="form-label fw-semibold text-muted small text-uppercase">Target Poultry Product</label>
                    <select name="product_id" id="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                        <option value="">-- Choose Stock Category --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ Str::title(str_replace('_',' ',$product->name)) }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <!-- Vaccine Name -->
                    <div class="col-md-6 mb-3">
                        <label for="vaccine_name" class="form-label fw-semibold text-muted small text-uppercase">Vaccine Nomenclature Name</label>
                        <input type="text" name="vaccine_name" id="vaccine_name" 
                               class="form-control @error('vaccine_name') is-invalid @enderror" 
                               placeholder="e.g. Gumboro, Newcastle" value="{{ old('vaccine_name') }}" required>
                        @error('vaccine_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Price -->
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label fw-semibold text-muted small text-uppercase">Log Overhead Price (KES)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted fw-medium border-end-0">KES</span>
                            <input type="number" name="price" id="price" 
                                   class="form-control border-start-0 @error('price') is-invalid @enderror" 
                                   step="0.01" min="0" placeholder="0.00" value="{{ old('price') }}" required>
                        </div>
                        @error('price') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Date Given -->
                    <div class="col-md-6 mb-3">
                        <label for="date_given" class="form-label fw-semibold text-muted small text-uppercase">Administration Date Given</label>
                        <input type="date" name="date_given" id="date_given" 
                               class="form-control @error('date_given') is-invalid @enderror" 
                               value="{{ old('date_given', date('Y-m-d')) }}" required>
                        @error('date_given') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Next Due -->
                    <div class="col-md-6 mb-3">
                        <label for="next_due" class="form-label fw-semibold text-muted small text-uppercase">Next Dynamic Booster Due (Optional)</label>
                        <input type="date" name="next_due" id="next_due" 
                               class="form-control @error('next_due') is-invalid @enderror" 
                               value="{{ old('next_due') }}">
                        @error('next_due') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Notes Textbox Section -->
                <div class="mb-3">
                    <label for="notes" class="form-label fw-semibold text-muted small text-uppercase">Batch Condition Observations/Notes</label>
                    <textarea name="notes" id="notes" class="form-control" rows="3" 
                              placeholder="Write batch reactions, syringe sizing measurements, or instructions here...">{{ old('notes') }}</textarea>
                </div>

                <!-- Document Image Field + Dynamic Frontend Script Preview Grid Element -->
                <div class="mb-4">
                    <label for="image" class="form-label fw-semibold text-muted small text-uppercase">Vial Label / Medicine Photo Attachment</label>
                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" onchange="previewUploadImage(this);">
                    @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    
                    <!-- Dynamic client-side container block logic -->
                    <div id="live-upload-preview-box" class="mt-3 d-none">
                        <span class="d-block small text-muted mb-2 fw-medium">Selected image viewport preview:</span>
                        <img id="preview-viewport-element" src="#" alt="" class="img-thumbnail style-contain-img" style="max-height: 140px;">
                    </div>
                </div>

                <div class="pt-2 border-top d-flex gap-2">
                    <button type="submit" class="btn btn-success fw-bold px-4">Save Entry Record</button>
                    <a href="{{ route('admin.vaccinations.index') }}" class="btn btn-light border fw-medium px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Pure JS logic mechanism block for image file rendering directly on-the-fly -->
<script>
function previewUploadImage(inputElement) {
    const visualBox = document.getElementById('live-upload-preview-box');
    const visualTarget = document.getElementById('preview-viewport-element');
    
    if (inputElement.files && inputElement.files[0]) {
        const fileReaderObject = new FileReader();
        fileReaderObject.onload = function(e) {
            visualTarget.src = e.target.result;
            visualBox.classList.remove('d-none');
        }
        fileReaderObject.readAsDataURL(inputElement.files[0]);
    } else {
        visualBox.classList.add('d-none');
    }
}
</script>

<style>
.style-contain-img { object-fit: contain; }
</style>
@endsection