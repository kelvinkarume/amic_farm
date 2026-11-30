@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Vaccination Schedule</h2>
            <p class="text-muted mb-0">View all completed and upcoming poultry vaccination logs.</p>
        </div>
    </div>

    @if($vaccinations->isEmpty())
        <div class="alert alert-info border-0 shadow-sm rounded-3">
            🧪 No vaccinations have been recorded yet.
        </div>
    @else
        <div class="row g-4">
            @foreach($vaccinations as $vac)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden">
                        
                        {{-- Image Display Section --}}
                        @if(!empty($vac->image))
                            @php
                                // Normalizes path whether database holds "vaccinations/file.jpg" or "file.jpg"
                                $imagePath = \Illuminate\Support\Str::startsWith($vac->image, ['vaccinations/', 'images/']) 
                                    ? $vac->image 
                                    : 'vaccinations/' . $vac->image;
                            @endphp

                            <img loading="lazy" decoding="async" src="{{ asset('storage/' . $imagePath) }}"
                                 class="card-img-top" 
                                 style="height: 200px; object-fit: cover;" 
                                 alt="{{ $vac->vaccine_name }}">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center text-muted" 
                                 style="height: 200px;">
                                <div class="text-center">
                                    <span class="fs-1 d-block">💉</span>
                                    <small class="fw-semibold">No Image Attached</small>
                                </div>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold text-primary mb-0">
                                    {{ Str::title($vac->vaccine_name) }}
                                </h5>
                                <span class="badge bg-success bg-opacity-10 text-success fw-bold px-2 py-1">
                                    KES {{ number_format($vac->price, 2) }}
                                </span>
                            </div>

                            <p class="text-muted small mb-3">
                                <strong>Target Product:</strong> {{ $vac->product ? Str::title(str_replace('_', ' ', $vac->product->name)) : 'N/A' }}
                            </p>

                            <hr class="text-muted opacity-25 my-2">

                            <div class="small text-secondary mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Date Given:</span>
                                    <strong class="text-dark">
                                        {{ $vac->date_given ? \Carbon\Carbon::parse($vac->date_given)->format('M d, Y') : 'N/A' }}
                                    </strong>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <span>Next Due:</span>
                                    @if($vac->next_due)
                                        <span class="badge bg-danger">
                                            {{ \Carbon\Carbon::parse($vac->next_due)->format('M d, Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted">One-time dose</span>
                                    @endif
                                </div>
                            </div>

                            @if($vac->notes)
                                <div class="mt-auto bg-light rounded p-2 border style-notes">
                                    <small class="text-muted d-block fw-semibold">Notes:</small>
                                    <small class="text-dark">{{ $vac->notes }}</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<style>
.style-notes {
    font-size: 0.85rem;
}
</style>
@endsection
