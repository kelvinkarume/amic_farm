<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Order | AMIC Farm')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f6f8f5}.brand{font-weight:800;color:#174c2c;text-decoration:none}.card{border:0;box-shadow:0 8px 24px #14351b12}.product-photo{height:170px;object-fit:cover}.status{font-weight:700;text-transform:capitalize}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white shadow-sm"><div class="container">
    <a class="navbar-brand brand" href="{{ route('landing') }}">AMIC Farm</a>
    <div class="d-flex gap-2 ms-auto">
        <a class="btn btn-success" href="{{ route('orders.catalog') }}">Place an Order</a>
        <a class="btn btn-outline-success" href="{{ route('orders.track') }}">Track Your Order</a>
    </div>
</div></nav>
<main class="container py-4 py-md-5">
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
</body></html>
