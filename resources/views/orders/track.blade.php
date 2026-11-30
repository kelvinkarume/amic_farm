@extends('orders.layout')
@section('title', 'Track Your Order | AMIC Farm')
@section('content')
<div class="row justify-content-center"><div class="col-md-7 col-lg-6"><div class="card p-4 p-md-5"><h1 class="h2">Track your order</h1><p class="text-secondary">Enter the phone number you gave at checkout and your six-digit order code.</p>
<form action="{{ route('orders.track.lookup') }}" method="POST">@csrf
<div class="mb-3"><label for="phone" class="form-label">Phone number</label><input id="phone" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="0712345678" required></div>
<div class="mb-4"><label for="tracking_code" class="form-label">Six-digit order code</label><input id="tracking_code" name="tracking_code" class="form-control" value="{{ old('tracking_code') }}" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required></div>
<button class="btn btn-success w-100">Find Order</button></form></div></div></div>
@endsection
