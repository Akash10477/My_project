<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="{{ asset('admin/css/styles.css') }}" rel="stylesheet">
</head>
<body class="sb-nav-fixed">

<nav class="sb-topnav navbar navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="/dashboard">Shop Admin</a>
        <button class="btn btn-link text-white me-auto" id="sidebarToggle">☰</button>
    </nav>

    <div id="layoutSidenav">
    <div id="layoutSidenav_nav">
      <nav class="sb-sidenav sb-sidenav-dark">
  <div class="sb-sidenav-menu">
                    <div class="nav">
      <a class="nav-link" href="/dashboard">Dashboard</a>
  <a class="nav-link" href="/products/create">Products</a>
      <a class="nav-link" href="/">Visit Shop</a>
    </div>
       </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main class="container-fluid p-4">
                <h1>Dashboard</h1>
            </main>
        </div>
    </div>

    <script src="{{ asset('admin/js/scripts.js') }}"></script>
</body>
</html>