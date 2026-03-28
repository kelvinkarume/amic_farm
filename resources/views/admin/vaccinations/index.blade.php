@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1>Vaccinations</h1>
    <p class="lead">Track all vaccination schedules</p>

    <a href="{{ route('admin.vaccinations.create') }}" class="btn btn-primary mb-3">Add Vaccination</a>

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Chick/Chicken Name</th>
                <th>Vaccine</th>
                <th>Date Given</th>
                <th>Next Due</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vaccinations as $vac)
                <tr>
                    <td>{{ $vac->id }}</td>
                    <td>{{ $vac->product->name ?? 'N/A' }}</td>
                    <td>{{ $vac->vaccine_name }}</td>
                    <td>{{ $vac->date_given->format('Y-m-d') }}</td>
                    <td>{{ $vac->next_due ? $vac->next_due->format('Y-m-d') : '-' }}</td>
                    <td>
                        @if($vac->image)
                            <img src="{{ asset('storage/vaccinations/'.$vac->image) }}" width="60" height="60" class="rounded" alt="Vaccine Image">
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.vaccinations.destroy', $vac->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No vaccinations found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection