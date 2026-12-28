<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="/">My Shop</a>

        <div class="d-flex align-items-center">

            @php $cartCount = collect(session('cart', []))->sum('quantity'); @endphp

            <a href="/cart" class="btn btn-outline-primary btn-sm position-relative me-3">
                <i class="fas fa-shopping-cart"></i>
                @if ($cartCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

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
    </div>
</nav>