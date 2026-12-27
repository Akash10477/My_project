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