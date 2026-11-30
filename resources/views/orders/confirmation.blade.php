@extends('orders.layout')
@section('title', 'Order Received | AMIC Farm')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="card p-4 p-md-5 text-center">
<div class="display-6 mb-2">Order received</div><p class="text-secondary">Keep this six-digit code. You will need it together with your phone number to track the order.</p>
<div class="bg-success-subtle rounded-3 py-3 my-3"><div class="small text-uppercase text-secondary">Your order code</div><div class="display-4 fw-bold text-success" style="letter-spacing:.16em">{{ $order->tracking_code }}</div></div>
@if(session('payment_error'))<div class="alert alert-warning">{{ session('payment_error') }}</div>@elseif($order->payment_method === 'mpesa' && $order->status === 'pending')<div class="alert alert-info">An M-Pesa prompt has been sent to your phone. Complete the prompt; payment status updates automatically.</div>@elseif($order->payment_method === 'cash')<div class="alert alert-info">Your cash order is waiting for admin confirmation.</div>@endif
<div class="text-start"><p><strong>Status:</strong> <span class="status">{{ str_replace('_', ' ', $order->status) }}</span></p><p><strong>Payment:</strong> {{ strtoupper($order->payment_method) }}</p><p><strong>Total:</strong> KES {{ number_format($order->total_amount, 2) }}</p>@foreach($order->items as $item)<div>{{ $item->product_name }} × {{ $item->quantity }} — KES {{ number_format($item->line_total,2) }}</div>@endforeach</div>
<a class="btn btn-success mt-4" href="{{ route('orders.track') }}">Track this order</a>
</div></div></div>
@endsection
