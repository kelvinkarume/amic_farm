@extends('orders.layout')
@section('title', 'Order Status | AMIC Farm')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="card p-4 p-md-5"><div class="d-flex flex-wrap justify-content-between gap-3"><div><h1 class="h2">Order {{ $order->tracking_code }}</h1><p class="text-secondary">Placed {{ $order->created_at->format('M j, Y g:i A') }}</p></div><span class="badge text-bg-success fs-6 align-self-start status">{{ str_replace('_', ' ', $order->status) }}</span></div>
<p><strong>Payment method:</strong> {{ strtoupper($order->payment_method) }}</p><p><strong>Delivery location:</strong> {{ $order->location }}</p><h2 class="h5 mt-3">Items</h2>
@foreach($order->items as $item)<div class="d-flex justify-content-between border-bottom py-2"><span>{{ $item->product_name }} × {{ $item->quantity }}</span><strong>KES {{ number_format($item->line_total,2) }}</strong></div>@endforeach
<div class="d-flex justify-content-between fs-5 pt-3"><strong>Total</strong><strong>KES {{ number_format($order->total_amount,2) }}</strong></div>
@if($order->mpesa_receipt_number)<p class="mt-3 mb-0"><strong>M-Pesa receipt:</strong> {{ $order->mpesa_receipt_number }}</p>@endif
<a href="{{ route('orders.track') }}" class="mt-4">Track another order</a></div></div></div>
@endsection
