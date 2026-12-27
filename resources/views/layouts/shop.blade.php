<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My Shop')</title>

    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="{{ asset('shop/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('shop/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('shop/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('shop/css/style.css') }}" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="/">My Shop</a>

            @auth
                <form action="/logout" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    <span>{{ Auth::user()->name }}</span>
                    <button class="btn btn-outline-primary btn-sm">Logout</button>
                </form>
            @else
                <a class="btn btn-primary btn-sm" href="/login">Login</a>
            @endauth
        </div>
    </nav>

    @yield('content')

    <div class="container-fluid copyright py-4">
        <div class="container text-center text-white">
            &copy; 2026 My Shop.
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('shop/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('shop/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('shop/js/main.js') }}"></script>
</body>
</html>