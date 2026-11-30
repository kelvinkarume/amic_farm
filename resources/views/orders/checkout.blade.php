@extends('orders.layout')
@section('title', 'Checkout | AMIC Farm')
@section('content')
<h1 class="h2 mb-4">Delivery and payment</h1>
<div class="row g-4"><div class="col-lg-5"><div class="card p-4"><h2 class="h5 mb-3">Your order</h2>
@foreach($lines as $line)<div class="d-flex justify-content-between gap-3 border-bottom py-2"><span>{{ $line['product']->name }} × {{ $line['quantity'] }}</span><strong>KES {{ number_format($line['total'], 2) }}</strong></div>@endforeach
<div class="d-flex justify-content-between pt-3 fs-5"><strong>Total</strong><strong>KES {{ number_format($total, 2) }}</strong></div><a class="mt-3" href="{{ route('orders.catalog') }}">Change quantities</a></div></div>
<div class="col-lg-7"><form class="card p-4" action="{{ route('orders.checkout.store') }}" method="POST">@csrf
<div class="mb-3"><label class="form-label" for="customer_name">Your name</label><input class="form-control" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="255"></div>
<div class="mb-3"><label class="form-label" for="phone">Phone for order tracking</label><input class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="0712345678" required maxlength="30"><div class="form-text">Use this same number when looking up your order.</div></div>
<div class="mb-3"><label class="form-label" for="location">Delivery location / directions</label><textarea class="form-control" id="location" name="location" rows="3" required maxlength="500">{{ old('location') }}</textarea></div>
<fieldset class="mb-3"><legend class="fs-6">How would you like to pay?</legend>
<div class="form-check"><input class="form-check-input" type="radio" name="payment_method" id="cash" value="cash" @checked(old('payment_method', 'cash') === 'cash')><label class="form-check-label" for="cash">Cash on delivery / collection (admin will confirm)</label></div>
<div class="form-check"><input class="form-check-input" type="radio" name="payment_method" id="mpesa" value="mpesa" @checked(old('payment_method') === 'mpesa')><label class="form-check-label" for="mpesa">M-Pesa STK Push</label></div></fieldset>
<div class="mb-4"><label class="form-label" for="mpesa_phone">M-Pesa phone number</label><input class="form-control" id="mpesa_phone" name="mpesa_phone" value="{{ old('mpesa_phone', old('phone')) }}" placeholder="0712345678"><div class="form-text">Required for STK Push. You will enter your M-Pesa PIN on your phone.</div></div>
<button class="btn btn-success btn-lg w-100" type="submit">Place Order</button>
</form></div></div>
@endsection
