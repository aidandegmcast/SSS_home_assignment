<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Car Listings') | {{ config('app.name', 'CarMarket') }}</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('cars.index') }}" class="logo">{{ config('app.name') }}</a>

            <div class="nav-links">
                <a href="{{ route('cars.index') }}"
                   class="{{ request()->routeIs('default', 'cars.index') ? 'active' : '' }}">Browse</a>

                <a href="{{ route('my-listings.index') }}"
                   class="{{ request()->routeIs('my-listings.index') ? 'active' : '' }}">My listings</a>
            </div>

            <div class="nav-actions">
                <span class="nav-user">Demo Seller</span>
                <a href="{{ route('cars.create') }}" class="btn btn-small">List a car</a>
            </div>
        </div>
    </nav>

    <main>
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer>
        <div class="container">&copy; {{ date('Y') }} {{ config('app.name', 'CarMarket') }}</div>
    </footer>
</body>
</html>