@extends('layouts.guest')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required autofocus>
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="d-flex justify-content-between mb-3">
        <div><input type="checkbox" name="remember"> Remember Me</div>
        <a href="#">Forgot?</a>
    </div>

    <button class="btn btn-success w-100">Login</button>

    <p class="text-center mt-3">
        Don’t have an account? <a href="{{ route('register') }}" class="text-warning">Sign Up</a>
    </p>
</form>
@endsection