@extends('admin.layouts.app')

@section('content')
<div class="container py-2">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="mb-1 fw-bold text-dark">Vaccination Records</h1>
            <p class="text-muted mb-0">Track and manage all batch vaccination schedules</p>
        </div>

        <a href="{{ route('admin.vaccinations.create') }}"
           class="btn btn-primary rounded-pill px-3 shadow-sm">
            Add New Record
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">ID</th>
                        <th>Target Stock Item</th>
                        <th>Vaccine Label</th>
                        <th>Date Given</th>
                        <th>Next Due</th>
                        <th>Visual Proof</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($vaccinations as $vac)

                    <tr>

                        <td class="ps-3 fw-semibold text-muted">
                            #{{ $vac->id }}
                        </td>

                        <td>
                            {{ $vac->product ? \Illuminate\Support\Str::title(str_replace('_',' ',$vac->product->name)) : 'N/A' }}
                        </td>

                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $vac->vaccine_name }}
                            </span>
                        </td>

                        <td>
                            {{ is_string($vac->date_given) ? date('Y-m-d', strtotime($vac->date_given)) : $vac->date_given->format('Y-m-d') }}
                        </td>

                        <td>

                            @if($vac->next_due)

                                <span class="text-danger fw-semibold">
                                    {{ is_string($vac->next_due) ? date('Y-m-d', strtotime($vac->next_due)) : $vac->next_due->format('Y-m-d') }}
                                </span>

                            @else

                                <span class="text-muted">
                                    One-time batch
                                </span>

                            @endif

                        </td>

                        <td>

                            @if(!empty($vac->image))

                                @php
                                    // Resolves path gracefully whether DB holds 'filename.jpg', 'images/filename.jpg', or 'vaccinations/filename.jpg'
                                    if (\Illuminate\Support\Str::startsWith($vac->image, ['vaccinations/', 'images/'])) {
                                        $finalPath = $vac->image;
                                    } else {
                                        $finalPath = 'vaccinations/' . $vac->image;
                                    }
                                @endphp

                                <img loading="lazy" decoding="async" src="{{ Storage::disk('public')->url($finalPath) }}"
                                     alt="Vaccination"
                                     width="50"
                                     height="50"
                                     class="rounded border shadow-sm style-cover">

                            @else

                                <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                                     style="width:50px;height:50px;">
                                    🧪
                                </div>

                            @endif

                        </td>

                        <td class="text-end pe-3">

                            <form action="{{ route('admin.vaccinations.destroy',$vac->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-outline-danger btn-sm rounded-pill"
                                    onclick="return confirm('Delete this vaccination record?')">
                                    Remove
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            🔬 No vaccination records found.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>
        </div>
    </div>
</div>

<style>
.style-cover{
    object-fit:cover;
}
</style>
@endsection
