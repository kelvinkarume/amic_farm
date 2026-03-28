@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1>Order #{{ $order->id }}</h1>
    <p>Customer: {{ $order->customer_name }}</p>
    <p>Phone: {{ $order->phone }}</p>
    <p>Total: KES {{ $order->total_amount }}</p>
    <p>Status: {{ $order->status }}</p>
</div>
@endsection