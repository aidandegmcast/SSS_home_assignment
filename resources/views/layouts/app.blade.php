<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Car Listings') | {{ config('app.name', 'CarMarket') }}</title>

    <!-- <style>@@view-transition { navigation: auto; }</style> -->

    {{-- Bootstrap first, then our own styles on top --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=2">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-md sticky-top border-bottom">
        <div class="container">
            <a href="{{ route('cars.index') }}" class="navbar-brand fw-semibold">{{ config('app.name') }}</a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#main-nav" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="main-nav">
                <div class="navbar-nav me-auto">
                    <a href="{{ route('cars.index') }}"
                       class="nav-link {{ request()->routeIs('default', 'cars.index') ? 'active' : '' }}">Browse</a>

                    <a href="{{ route('my-listings.index') }}"
                       class="nav-link {{ request()->routeIs('my-listings.index') ? 'active' : '' }}">My listings</a>
                </div>

                <div class="d-flex align-items-center gap-3 py-2 py-md-0">
                    <span class="text-secondary small">Demo Seller</span>
                    <a href="{{ route('cars.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">List a car</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container flex-grow-1 py-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-top py-3">
        <div class="container small text-secondary">&copy; {{ date('Y') }} {{ config('app.name', 'CarMarket') }}</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>