@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Vaccination Schedule</h2>

    @if($vaccinations->isEmpty())
        <div class="alert alert-info">No vaccinations recorded yet.</div>
    @else
        <div class="row g-4">
            @foreach($vaccinations as $vac)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm rounded-3">
                        @if($vac->image)
                            <img src="{{ asset('storage/vaccinations/' . $vac->image) }}" 
                                 class="card-img-top" 
                                 style="height:180px; object-fit:cover;" 
                                 alt="{{ $vac->vaccine_name }}">
                        @else
                            <img src="{{ asset('images/default_vaccine.jpg') }}" 
                                 class="card-img-top" 
                                 style="height:180px; object-fit:cover;" 
                                 alt="No Image">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ Str::title($vac->vaccine_name) }}</h5>
                            <p>Chick/Chicken: {{ $vac->product->name ?? 'N/A' }}</p>
                            <p>Price: KES {{ number_format($vac->price, 2) }}</p>
                            <p>Date Given: {{ \Carbon\Carbon::parse($vac->date_given)->format('Y-m-d') }}</p>
                            <p>Next Due: 
                                @if($vac->next_due)
                                    {{ \Carbon\Carbon::parse($vac->next_due)->format('Y-m-d') }}
                                @else
                                    -
                                @endif
                            </p>
                            @if($vac->notes)
                                <p>Notes: {{ $vac->notes }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection