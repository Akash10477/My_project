<nav class="sb-topnav navbar navbar-dark bg-warning">
    <a class="navbar-brand ps-3 text-dark fw-bold" href="/dashboard">Shop Admin </a>
    <button class="btn btn-link text-dark me-auto fw-bold" id="sidebarToggle">☰</button>

    <form action="/logout" method="POST" class="me-3">
        @csrf
        <button class="btn btn-danger px-3 py-2">Logout</button>
    </form>
</nav>