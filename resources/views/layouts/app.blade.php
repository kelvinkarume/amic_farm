<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AMIC Farm</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f8f9fa;
        overflow-x: hidden;
    }
    .sidebar {
        height: 100vh;
        background-color: #1e1e2d;
        color: white;
        padding: 20px 0;
        position: fixed;
        width: 220px;
    }
    .sidebar h4 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 1.5rem;
        font-weight: bold;
    }
    .sidebar hr {
        border-color: #444;
        margin: 10px 0 20px;
    }
    .sidebar a {
        display: flex;
        align-items: center;
        padding: 10px 20px;
        color: #ccc;
        text-decoration: none;
        font-weight: 500;
        margin-bottom: 5px;
        border-radius: 5px;
        transition: all 0.2s;
    }
    .sidebar a:hover {
        background-color: #343a40;
        color: #fff;
        text-decoration: none;
    }
    .sidebar a.active {
        background-color: #007bff;
        color: white;
    }
    .sidebar .logout-btn {
        position: absolute;
        bottom: 20px;
        width: 180px;
        left: 50%;
        transform: translateX(-50%);
    }
    .content {
        margin-left: 220px;
        padding: 20px;
    }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>AMIC Farm</h4>
    <hr>

    <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
    <a href="{{ route('user.products.index', ['type' => 'chick']) }}" class="{{ request()->routeIs('user.products.index') && request('type')=='chick' ? 'active' : '' }}">🐔 Chicken Products</a>
    <a href="{{ route('user.products.index', ['type' => 'feed']) }}" class="{{ request()->routeIs('user.products.index') && request('type')=='feed' ? 'active' : '' }}">🌾 Feeds</a>
    <a href="{{ route('user.products.index', ['type' => 'vaccination']) }}" class="{{ request()->routeIs('user.products.index') && request('type')=='vaccination' ? 'active' : '' }}">💉 Vaccinations</a>
    <a href="{{ route('user.orders.index') }}" class="{{ request()->routeIs('user.orders.*') ? 'active' : '' }}">📦 My Orders</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-danger logout-btn">Logout</button>
    </form>
</div>

<!-- Content -->
<div class="content">
    @yield('content')
</div>

</body>
</html>