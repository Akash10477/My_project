
@php
    $cartCount = Auth::check()
        ? \App\Models\CartItem::where('user_id', Auth::id())->sum('quantity')
        : 0;
@endphp

<div class="container-fluid px-5 d-none border-bottom d-lg-block">
    <div class="row gx-0 align-items-center">
        <div class="col-lg-6 text-lg-start">
            <div class="d-inline-flex align-items-center" style="height: 45px;">
                <a href="#" class="text-muted me-2">Help</a><small> / </small>
                <a href="#" class="text-muted mx-2">Support</a><small> / </small>
                <a href="#" class="text-muted ms-2">Contact</a>
            </div>
        </div>

        <div class="col-lg-6 text-lg-end">
            <div class="d-inline-flex align-items-center" style="height: 45px;">

                @auth
                    <small class="text-muted me-3">
                        <i class="fa fa-user me-1"></i>
                        {{ Auth::user()->name }}
                    </small>

                    {{-- Only Admin Can See Dashboard Link --}}
                    @if (Auth::user()->is_admin)
                        <a href="/dashboard" class="text-muted">
                            <small>
                                <i class="fa fa-home me-1"></i> My Dashboard
                            </small>
                        </a>
                    @endif

                @else
                    <a href="/login" class="text-muted me-2">
                        <small>Login</small>
                    </a>
                    <small> / </small>
                    <a href="/register" class="text-muted ms-2">
                        <small>Register</small>
                    </a>
                @endauth

            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-5 py-4 d-none d-lg-block">
    <div class="row gx-0 align-items-center text-center">
        <div class="col-md-4 col-lg-3 text-center text-lg-start">
            <a href="/" class="navbar-brand p-0">
                <h1 class="display-5 text-primary m-0">
                    <i class="fas fa-shopping-bag text-secondary me-2"></i>My Shop
                </h1>
            </a>
        </div>

        <div class="col-md-4 col-lg-6 text-center">
            <form action="/" method="GET" class="position-relative ps-4">
                <div class="d-flex border rounded-pill">
                    <input
                        class="form-control border-0 rounded-pill w-100 py-3"
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search products..."
                    >

                    <button class="btn btn-primary rounded-pill py-3 px-5" style="border: 0;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="col-md-4 col-lg-3 text-center text-lg-end">
            <a href="/cart" class="text-muted d-inline-flex align-items-center position-relative">
                <span class="rounded-circle btn-md-square border">
                    <i class="fas fa-shopping-cart"></i>
                </span>

                <span class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger {{ $cartCount > 0 ? '' : 'd-none' }}">
                    {{ $cartCount }}
                </span>
            </a>
        </div>
    </div>
</div>

<div class="container-fluid nav-bar p-0">
    <div class="row gx-0 bg-primary px-5 align-items-center">
        <div class="col-12">
            <nav class="navbar navbar-expand-lg navbar-light bg-primary">

                <a href="/" class="navbar-brand d-block d-lg-none">
                    <h1 class="display-5 text-secondary m-0">
                        <i class="fas fa-shopping-bag text-white me-2"></i>My Shop
                    </h1>
                </a>

                <a href="/cart" class="btn btn-secondary position-relative ms-auto me-3 d-lg-none">
                    <i class="fas fa-shopping-cart"></i>

                    <span class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger {{ $cartCount > 0 ? '' : 'd-none' }}">
                        {{ $cartCount }}
                    </span>
                </a>

                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse"
                >
                    <span class="fa fa-bars fa-1x"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarCollapse">

                    <div class="navbar-nav me-auto py-0">
                        <a href="/" class="nav-item nav-link {{ request()->is('/') ? 'active' : '' }}">
                            Home
                        </a>
                    </div>

                    @auth
                        <form action="/logout" method="POST" class="mb-3 mb-lg-0">
                            @csrf

                            <button class="btn btn-secondary rounded-pill py-2 px-4">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    @else
                        <a href="/login" class="btn btn-secondary rounded-pill py-2 px-4 mb-3 mb-lg-0">
                            <i class="fas fa-sign-in-alt me-2"></i> Login
                        </a>
                    @endauth

                </div>
            </nav>
        </div>
    </div>
</div>
