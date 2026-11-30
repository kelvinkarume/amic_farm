<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Order | AMIC Farm')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}?v=3" rel="stylesheet">
    <script src="{{ asset('js/theme.js') }}?v=3"></script>
    <style>body{background:#f6f8f5}.brand{font-weight:800;color:#174c2c;text-decoration:none}.card{border:0;box-shadow:0 8px 24px #14351b12}.product-photo{height:170px;object-fit:cover}.status{font-weight:700;text-transform:capitalize}.order-nav{position:relative}.order-nav-center{position:absolute;left:50%;transform:translateX(-50%);display:flex;gap:1.5rem;white-space:nowrap}.order-nav-center a{color:inherit;text-decoration:none;font-weight:600}.order-nav-right{margin-left:auto;display:flex;align-items:center;gap:1rem}.order-nav-right a{color:inherit;text-decoration:none;font-weight:600}@media(max-width:700px){.order-nav{flex-wrap:wrap;gap:.65rem}.order-nav-center{position:static;transform:none;order:3;width:100%;justify-content:center;gap:1rem}.order-nav-right{gap:.5rem}.order-nav-right a{font-size:.9rem}}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white shadow-sm"><div class="container order-nav">
    <a class="navbar-brand brand" href="{{ route('landing') }}">AMIC Farm</a>
    <div class="order-nav-center">
        <a href="{{ route('orders.catalog') }}">Place Order</a>
        <a href="{{ route('orders.track') }}">Track Your Order</a>
        <a href="{{ route('landing') }}#about">About Us</a>
    </div>
    <div class="order-nav-right">
        <a href="{{ route('login') }}">Staff Sign In</a>
        <x-theme-toggle />
    </div>
</div></nav>
<main class="container py-4 py-md-5">
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
</body></html>
