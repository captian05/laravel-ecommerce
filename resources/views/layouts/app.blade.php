<!DOCTYPE html>
<html>
<head>
    <title>Ecommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">Ecommerce</a>

        <div>
            @auth
                <a href="{{ route('cart.index') }}" class="btn btn-warning btn-sm">Cart</a>
                <a href="{{ route('orders.index') }}" class="btn btn-info btn-sm">Orders</a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.products.index') }}" class="btn btn-success btn-sm">Admin</a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-danger btn-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
