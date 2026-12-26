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
    <h1>New Product</h1>

    <p class="text-success">{{ session('success') }}</p>
    <p class="text-danger">{{ $errors->first() }}</p>

    <form action="/products" method="POST" enctype="multipart/form-data" class="w-50">
        @csrf
        <input type="text" name="name" class="form-control mb-3" placeholder="Product Name">
        <input type="number" name="price" class="form-control mb-3" placeholder="Price">
        <input type="file" name="image" class="form-control mb-3">
        <button class="btn btn-primary">Save</button>
    </form>
</main>
        </div>
    </div>

    <script src="{{ asset('admin/js/scripts.js') }}"></script>
</body>
</html>