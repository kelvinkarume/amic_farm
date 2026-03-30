@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Customer Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name }} </p>

    
@endsection