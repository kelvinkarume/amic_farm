@extends('layouts.guest')

@section('content')
<div class="text-center mb-4">
    <h4>Create Account</h4>
    <p class="text-muted">Join AMIC Farm</p>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Name -->
    <div class="mb-3">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
        @error('name') <small class="text-warning">{{ $message }}</small> @enderror
    </div>

    <!-- Email -->
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
        @error('email') <small class="text-warning">{{ $message }}</small> @enderror
    </div>

    <!-- Phone -->
    <div class="mb-3">
        <label>Phone Number</label>
        <input type="text" name="phone" class="form-control" required value="{{ old('phone') }}">
        @error('phone') <small class="text-warning">{{ $message }}</small> @enderror
    </div>

    <!-- Location -->
    <div class="mb-3">
        <label>Location</label>
        <input type="text" name="location" class="form-control" required value="{{ old('location') }}">
        @error('location') <small class="text-warning">{{ $message }}</small> @enderror
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
        @error('password') <small class="text-warning">{{ $message }}</small> @enderror
    </div>

    <!-- Confirm Password -->
    <div class="mb-3">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>

    <button class="btn btn-success w-100">Register</button>
    <a href="{{ route('landing') }}" class="btn btn-outline-light w-100 mt-2">Back to home</a>

    <p class="text-center mt-3">
        Already have an account? 
        <a href="{{ route('login') }}" class="text-warning">Login</a>
    </p>
</form>
@endsection
