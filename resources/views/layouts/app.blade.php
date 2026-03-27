<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zivora Luxe - @yield('title', 'Luxury Store')</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3e6ff; margin: 0; color: #333; }
        .navbar { background: #fff; display: flex; justify-content: space-between; align-items: center; padding: 12px 20px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
        .navbar .logo { font-weight: bold; font-size: 1.5em; color: #b159d8; }
        .navbar a { margin-left: 15px; text-decoration: none; font-weight: bold; color: #b159d8; }
        .navbar a:hover { color: #913fbf; }
        .container { max-width: 1200px; margin: 50px auto; padding: 0 15px; }
        footer { text-align: center; padding: 15px; background: #b159d8; color: white; margin-top: 50px; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">Zivora Luxe</div>
        <div class="nav-links">
            @yield('nav-links')
            @auth
                <a href="/my-orders">My Orders</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #b159d8; font-weight: bold; cursor: pointer;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </div>

    <div class="container">
        @yield('content')
    </div>

    <footer>
        &copy; 2026 Zivora Luxe. All rights reserved.
    </footer>
</body>
</html>

