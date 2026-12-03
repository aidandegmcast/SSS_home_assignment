<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Car Listings') | {{ config('app.name', 'CarMarket') }}</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f5f7;
            color: #222;
        }

        a { color: #1a5fb4; text-decoration: none; }
        a:hover { text-decoration: underline; }

        /* Navbar */
        .navbar {
            background: #1e293b;
            padding: 14px 0;
        }
        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a, .navbar span, .navbar button {
            color: #fff;
            margin-left: 18px;
        }
        .navbar .brand {
            font-size: 20px;
            font-weight: bold;
            margin-left: 0;
        }
        .nav-links {
            display: flex;
            align-items: center;
        }
        .nav-links form { display: inline; }
        .nav-links button {
            background: none;
            border: none;
            font: inherit;
            cursor: pointer;
            padding: 0;
        }
        .nav-links button:hover { text-decoration: underline; }

        /* Layout */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }
        main { padding: 30px 0; }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            background: #1a5fb4;
            color: #fff;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn:hover { background: #164f96; text-decoration: none; }
        .btn-danger { background: #c01c28; }
        .btn-danger:hover { background: #a51d2d; }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .alert-success { background: #d1f2dd; color: #14532d; }
        .alert-error   { background: #fde2e2; color: #7f1d1d; }

        /* Car grid and cards */
        .car-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .car-card {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
        }
        .car-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
        }
        .car-card .card-body { padding: 15px; }

        /* Forms */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font: inherit;
        }
        .error-text { color: #c01c28; font-size: 13px; }

        .pagination { margin-top: 30px; }

        footer {
            text-align: center;
            padding: 20px 0;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="{{ route('cars.index') }}" class="brand">{{ config('app.name', 'CarMarket') }}</a>

            <div class="nav-links">
                <a href="{{ route('cars.index') }}">All Cars</a>

                @auth
                    @if (Route::has('cars.my-listings'))
                        <a href="{{ route('cars.my-listings') }}">My Listings</a>
                    @endif
                    <a href="{{ route('cars.create') }}">Sell a Car</a>
                    <span>Hi, {{ Auth::user()->name }}</span>

                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    @endif
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}">Login</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">Register</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <main>
        <div class="container">
            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer>
        &copy; {{ date('Y') }} {{ config('app.name', 'CarMarket') }}
    </footer>
</body>
</html>