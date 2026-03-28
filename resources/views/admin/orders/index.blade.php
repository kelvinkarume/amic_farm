@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Orders</h1>

    <!-- Flash messages -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Status Filter -->
    <div class="mb-3">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">All</a>

        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" 
           class="btn btn-warning btn-sm">
            Pending
        </a>

        <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" 
           class="btn btn-success btn-sm">
            Delivered
        </a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->phone }}</td>

                <td>
                    @if($order->product && $order->product->image)
                        <img src="{{ asset('storage/images/' . $order->product->image) }}" 
                             alt="{{ $order->product->name }}" 
                             width="50" class="me-1">
                        {{ ucfirst(str_replace('_',' ',$order->product->name)) }}
                    @else
                        N/A
                    @endif
                </td>

                <td>{{ $order->quantity ?? 1 }}</td>

                <td>KES {{ number_format($order->total_amount, 2) }}</td>

                <td>
                    @if($order->status == 'pending')
                        <span class="badge bg-warning text-dark">Pending</span>
                    @else
                        <span class="badge bg-success">Delivered</span>
                    @endif
                </td>

                <td>
                    <!-- ✅ FIXED ROUTES -->
                    <a href="{{ route('admin.orders.show', $order) }}" 
                       class="btn btn-info btn-sm mb-1">
                        View
                    </a>

                    @if($order->status == 'pending')
                        <form action="{{ route('admin.orders.update', $order) }}" 
                              method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="delivered">
                            <button class="btn btn-success btn-sm mb-1">
                                Mark Delivered
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('admin.orders.destroy', $order) }}" 
                          method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm mb-1">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center text-muted">
                    No orders found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection