<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Car Listings') | {{ config('app.name', 'CarMarket') }}</title>

    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, Arial, sans-serif; background: #f4f5f7; color: #1f2937; }
        a { color: #2563eb; text-decoration: none; }

        /* Navbar */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 1rem 2rem; background: #fff; border-bottom: 1px solid #e5e7eb; }
        .logo { font-size: 1.3rem; font-weight: 700; color: #2563eb; }
        .nav-links { display: flex; align-items: center; gap: 1.25rem; }
        .nav-links a:not(.btn) { color: #4b5563; }
        .nav-links a:not(.btn):hover, .nav-links a.active { color: #2563eb; }
        .nav-user { color: #6b7280; font-size: 0.9rem; padding-left: 1rem; border-left: 1px solid #e5e7eb; }

        /* Layout */
        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
        main { padding: 30px 0; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .page-header h1 { margin: 0; }
        footer { text-align: center; padding: 20px 0; color: #777; font-size: 14px; }

        /* Buttons */
        .btn { display: inline-block; padding: 0.6rem 1.1rem; border-radius: 8px; font-size: 0.95rem; font-weight: 600; cursor: pointer; border: 1px solid transparent; background: #2563eb; color: #fff; }
        .btn:hover { background: #1d4ed8; }
        .btn-outline { border-color: #2563eb; color: #2563eb; background: #fff; }
        .btn-outline:hover { background: #eff6ff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; }

        /* Alerts */
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d1f2dd; color: #14532d; }
        .alert-error { background: #fde2e2; color: #7f1d1d; }

        /* Car grid + cards */
        .car-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .car-card { background: #fff; border-radius: 12px; overflow: hidden; border: 1px solid #e5e7eb; }
        .car-card a { color: inherit; }
        .car-card img, .car-card .no-photo { width: 100%; height: 190px; object-fit: cover; display: block; }
        .car-card .no-photo { display: flex; align-items: center; justify-content: center; background: #f3f4f6; color: #9ca3af; }
        .car-card .card-body { padding: 15px; }
        .price { font-weight: 700; font-size: 1.2rem; color: #2563eb; }

        /* Forms */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 6px; font: inherit; }
        .error-text { color: #c01c28; font-size: 13px; }

        /* Show page */
        .car-show { padding: 0; }
        .back-link { display: inline-block; margin-bottom: 1rem; color: #6b7280; font-size: 0.9rem; }
        .back-link:hover { color: #1f2937; }
        .car-show-top { display: grid; grid-template-columns: 3fr 2fr; gap: 1.5rem; align-items: start; }
        .main-photo { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 12px; background: #f3f4f6; }
        .main-photo.no-photo { display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 1.1rem; }
        .thumbs { display: flex; gap: 0.5rem; margin-top: 0.75rem; overflow-x: auto; }
        .thumbs img { width: 90px; height: 68px; object-fit: cover; border-radius: 8px; cursor: pointer; opacity: 0.75; border: 2px solid transparent; }
        .thumbs img:hover { opacity: 1; border-color: #2563eb; }
        .info-panel { border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.5rem; background: #fff; position: sticky; top: 1rem; }
        .info-panel .make { margin: 0; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.85rem; }
        .info-panel h1 { margin: 0.25rem 0 0.75rem; font-size: 1.9rem; }
        .show-price { margin: 0 0 1rem; font-size: 2rem; font-weight: 700; color: #2563eb; }
        .chips { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.25rem; }
        .chips span { background: #f3f4f6; border-radius: 999px; padding: 0.3rem 0.8rem; font-size: 0.85rem; }
        .seller { display: flex; justify-content: space-between; padding-top: 1rem; border-top: 1px solid #e5e7eb; }
        .seller .label { color: #6b7280; }
        .owner-actions { display: flex; gap: 0.5rem; margin-top: 1rem; }
        .owner-actions form { margin: 0; }

        /* Panels */
        .panel { margin-top: 1.5rem; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.5rem; background: #fff; }
        .panel h2 { margin: 0 0 1rem; font-size: 1.2rem; }
        .specs { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; margin: 0; }
        .specs dt { color: #6b7280; font-size: 0.85rem; }
        .specs dd { margin: 0.2rem 0 0; font-weight: 600; }
        .description { margin: 0; line-height: 1.7; white-space: pre-line; }
        .empty { text-align: center; color: #6b7280; }

        /* Phones */
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 0.75rem; }
            .car-show-top { grid-template-columns: 1fr; }
            .info-panel { position: static; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('cars.index') }}" class="logo">{{ config('app.name') }}</a>

        <div class="nav-links">
            <a href="{{ route('cars.index') }}"
               class="{{ request()->routeIs('cars.index') ? 'active' : '' }}">Browse</a>

            <a href="{{ route('my-listings.index') }}"
               class="{{ request()->routeIs('my-listings.index') ? 'active' : '' }}">My listings</a>

            <a href="{{ route('cars.create') }}" class="btn btn-outline">+ List a car</a>

            <span class="nav-user">Demo Seller</span>
        </div>
    </nav>

    <main>
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer>
        &copy; {{ date('Y') }} {{ config('app.name', 'CarMarket') }}
    </footer>
</body>
</html>