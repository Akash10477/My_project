<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('admin/css/styles.css') }}" rel="stylesheet">
</head>
<body class="sb-nav-fixed">

    @include('partials.admin-navbar')

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            @include('partials.admin-sidebar')
        </div>

        <div id="layoutSidenav_content">
            <main class="container-fluid p-4">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('admin/js/scripts.js') }}"></script>
    @stack('scripts')
</body>
</html>