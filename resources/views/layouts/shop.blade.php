<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My Shop')</title>
 
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="{{ asset('shop/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('shop/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('shop/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('shop/css/style.css') }}" rel="stylesheet">
</head>
<body>

    @include('partials.shop-navbar')

    @yield('content')

    @include('partials.shop-footer')
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
    <div id="cart-toast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="cart-toast-text"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('shop/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('shop/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('shop/js/main.js') }}"></script>

    <script>
    function showToast(text, ok) {
        const el = document.getElementById('cart-toast');

        document.getElementById('cart-toast-text').textContent = text;
        el.classList.remove('bg-success', 'bg-danger');
        el.classList.add('text-white', ok ? 'bg-success' : 'bg-danger');

        new bootstrap.Toast(el, { delay: 2500 }).show();
    }

    function addToCart(productId, variantId, button) {
        const token = document.querySelector('meta[name="csrf-token"]').content;

        if (button) { button.disabled = true; }

        fetch('/cart/' + productId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({ variant_id: variantId || null })
        })
        .then(function (res) {
        
            if (res.status === 401) {
                window.location.href = '/login';
                return null;
            }

            return res.json().then(function (json) {
                if (!res.ok) { throw new Error(json.message || 'Could not add to cart.'); }
                return json;
            });
        })
        .then(function (json) {
            if (!json) { return; }

            document.querySelectorAll('.cart-badge').forEach(function (badge) {
                badge.textContent = json.count;
                badge.classList.toggle('d-none', json.count === 0);
            });

            showToast(json.message, true);
        })
        .catch(function (err) { showToast(err.message, false); })
        .finally(function () { if (button) { button.disabled = false; } });
    }

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.js-add-to-cart');

        if (btn) { addToCart(btn.dataset.product, null, btn); }
    });
</script>
    @stack('scripts')
</body>
</html>