<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My Shop')</title>
    <link href="{{ asset('shop/css/styles.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="/">My Shop</a>
            <a class="btn btn-outline-dark" href="/login">Login</a>
        </div>
    </nav>

    @yield('content')

    <footer class="py-4 bg-dark text-center text-white">&copy; 2026 My Shop</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('shop/js/scripts.js') }}"></script>
</body>
</html>