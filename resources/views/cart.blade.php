@extends('layouts.shop')
@section('title', 'Cart')

@section('content')
@php
    $total = $cartItems->sum(fn ($i) => $i->is_available ? $i->unit_price * $i->quantity : 0);
@endphp

<div class="container py-5">
    <h1 class="mb-4">Your Cart</h1>

    @if ($cartItems->count() > 0)
        <div class="row g-4">

            <div class="col-lg-8">
               @foreach ($cartItems as $item)
    @php $unavailable = !$item->is_available; @endphp

    <div class="card mb-3 cart-row {{ $unavailable ? 'border-danger' : '' }}"
         data-id="{{ $item->id }}" data-max="{{ $item->stock }}">
        <div class="card-body d-flex align-items-center gap-3">

            @if ($item->product->image)
                <img src="{{ asset('storage/' . $item->product->image) }}"
                     width="80" height="80"
                     style="object-fit: cover;"
                     class="rounded"
                     alt="{{ $item->product->name }}">
            @endif

            <div class="flex-grow-1">
                <h5 class="mb-1">
                    <a href="/product/{{ $item->product_id }}" class="text-dark">{{ $item->product->name }}</a>
                </h5>

                @if ($item->label)
                    <div class="text-muted small">{{ $item->label }}</div>
                @endif

                <div class="text-muted">Tk {{ $item->unit_price }} each</div>

                @if ($unavailable)
                    <div class="text-danger small fw-bold">Currently unavailable</div>
                @elseif ($item->quantity > $item->stock)
                    <div class="text-danger small">Only {{ $item->stock }} left. Please reduce the quantity.</div>
                @endif
            </div>

            <div class="text-end">
                <div class="fw-bold fs-5 mb-2">
                    Tk <span class="line-total">{{ $unavailable ? 0 : $item->unit_price * $item->quantity }}</span>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-2">
                    <button class="btn btn-outline-secondary rounded-circle qty-minus"
                            style="width: 26px; height: 26px; padding: 0;">&minus;</button>

                    <span class="qty px-4">{{ $item->quantity }}</span>

                    <button class="btn btn-outline-secondary rounded-circle qty-plus"
                            style="width: 26px; height: 26px; padding: 0;">+</button>

                    <button class="btn btn-outline-danger btn-remove"
                            style="width: 34px; height: 34px; padding: 0;"
                            title="Remove">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>
@endforeach
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="mb-3">Cart summary</h4>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total</span>
                            <span>Tk <span class="cart-total">{{ $total }}</span></span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @else
        <p>Your cart is empty.</p>
    @endif

    <a href="/" class="btn btn-primary mt-4">Continue Shopping</a>
</div>
@endsection

@push('scripts')
<script>
    const token = document.querySelector('meta[name="csrf-token"]').content;

    function send(method, url, body) {
        return fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: body ? JSON.stringify(body) : null
        }).then(function (res) {
            return res.json().then(function (json) {
                if (!res.ok) { throw new Error(json.message || 'Something went wrong.'); }
                return json;
            });
        });
    }

    function refreshTotals(data) {
        document.querySelectorAll('.cart-total').forEach(function (el) {
            el.textContent = data.total;
        });

        document.querySelectorAll('.cart-badge').forEach(function (badge) {
            badge.textContent = data.count;
            badge.classList.toggle('d-none', data.count === 0);
        });
    }

    document.querySelectorAll('.cart-row').forEach(function (row) {
        const id = row.dataset.id;
        const max = Math.min(parseInt(row.dataset.max) || 0, 99);
        const qtyEl = row.querySelector('.qty');
        const lineEl = row.querySelector('.line-total');
        const minusBtn = row.querySelector('.qty-minus');
        const plusBtn = row.querySelector('.qty-plus');

        function updateButtons() {
            const q = parseInt(qtyEl.textContent);
            minusBtn.disabled = q <= 1;
            plusBtn.disabled = q >= max;
        }
        updateButtons();

        function changeQty(newQty) {
            if (newQty < 1 || newQty > 99) { return; }

            send('PATCH', '/cart/' + id, { quantity: newQty })
                .then(function (data) {
                    qtyEl.textContent = newQty;
                    lineEl.textContent = data.line_total;
                    refreshTotals(data);
                    updateButtons();
                })
                .catch(function (err) {
                    showToast(err.message, false);
                });
        }

        minusBtn.addEventListener('click', function () {
            changeQty(parseInt(qtyEl.textContent) - 1);
        });

        plusBtn.addEventListener('click', function () {
            changeQty(parseInt(qtyEl.textContent) + 1);
        });

        row.querySelector('.btn-remove').addEventListener('click', function () {
            if (!confirm('Remove this product from cart?')) { return; }

            send('DELETE', '/cart/' + id)
                .then(function (data) {
                    row.remove();
                    refreshTotals(data);
                    if (data.count === 0) { location.reload(); }
                })
                .catch(function (err) {
                    showToast(err.message, false);
                });
        });
    });
</script>
@endpush