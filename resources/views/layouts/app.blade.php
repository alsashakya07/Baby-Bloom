<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Baby Bloom — quality baby clothing, toys, feeding, skincare & diapers in Nepal. Cash on Delivery across Nepal.')">
    <meta property="og:title" content="@yield('title', 'Baby Bloom') — Baby Products Nepal">
    <title>@yield('title', 'Baby Bloom') | Baby Products Nepal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
<header class="bg-white shadow-sm sticky-top">
    <div class="container py-2 d-flex flex-wrap align-items-center gap-3">
        <a href="{{ route('home') }}" class="navbar-brand fw-bold fs-4 text-bloom">🌸 Baby Bloom</a>
        <form action="{{ route('search') }}" method="GET" class="flex-grow-1 d-flex" role="search">
            <input name="q" value="{{ request('q') }}" class="form-control rounded-pill" type="search" placeholder="Search baby products…" aria-label="Search">
            <button class="btn btn-bloom rounded-pill ms-2" type="submit">Search</button>
        </form>
        <nav class="d-flex gap-3 align-items-center">
            <a href="{{ route('products.index') }}">Shop</a>
            @auth
                <a href="{{ route('wishlist.index') }}">Wishlist</a>
                <a href="{{ route('orders.index') }}">My Orders</a>
                <a href="{{ route('cart.index') }}">Cart</a>
                @if(auth()->user()->isAdmin()) <a href="{{ route('admin.dashboard') }}">Admin</a> @endif
                <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf<button class="btn btn-link p-0">Logout</button></form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}" class="btn btn-bloom btn-sm rounded-pill">Sign Up</a>
            @endauth
        </nav>
    </div>
    <nav class="bg-bloom-soft"><div class="container py-2 d-flex gap-4 overflow-auto">
        @foreach($navCategories ?? [] as $cat)<a href="{{ route('products.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a>@endforeach
    </div></nav>
</header>
<main class="container py-4">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @yield('content')
</main>
<footer class="bg-bloom-soft mt-5 py-4">
    <div class="container row">
        <div class="col-md-4"><h5>Baby Bloom</h5><p>Quality baby products delivered across Nepal. COD available.</p></div>
        <div class="col-md-4"><h6>Delivery</h6><p>Inside Kathmandu Valley: Rs. 100<br>Outside Valley: Rs. 200<br>Free delivery above Rs. 5,000</p></div>
        <div class="col-md-4"><h6>Track your order</h6>
            <form action="{{ route('orders.track') }}" method="POST" class="d-flex">@csrf<input name="order_number" class="form-control" placeholder="Order no. e.g. BB-XXXXXXXX" required><button class="btn btn-bloom ms-2">Track</button></form>
        </div>
    </div>
    <p class="text-center small mt-3 mb-0">© {{ date('Y') }} Baby Bloom, Kathmandu, Nepal</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
