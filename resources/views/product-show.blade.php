@extends('layouts.shop')
@section('title', $product->name)

@section('content')
@php
    $paths = $product->images->isNotEmpty()
        ? $product->images->pluck('path')
        : collect([$product->image]);

    [$low, $high] = $product->priceRange();
    $category = $product->category;
    $categoryName = $category
        ? (($category->parent ? $category->parent->name . ' › ' : '') . $category->name)
        : null;
@endphp

<div class="container py-5">

    <a href="/" class="btn btn-outline-primary rounded-pill px-4 py-2">
        <i class="fas fa-arrow-left me-2"></i>
        To Shop
    </a>

    <div class="row g-5 mt-1">

        {{-- ছবি --}}
        <div class="col-lg-6">
            <img id="main-image" src="{{ asset('storage/' . $paths->first()) }}"
                 class="img-fluid rounded border w-100" alt="{{ $product->name }}">

            @if ($paths->count() > 1)
                <div class="d-flex flex-wrap gap-2 mt-3">
                    @foreach ($paths as $path)
                        <img src="{{ asset('storage/' . $path) }}" class="rounded border thumb"
                             style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;" alt="">
                    @endforeach
                </div>
            @endif
        </div>

        {{-- তথ্য --}}
        <div class="col-lg-6">

            @if ($categoryName)
                <span class="badge bg-secondary mb-2">{{ $categoryName }}</span>
            @endif

            <h1 class="mb-3">{{ $product->name }}</h1>

            <div class="mb-3">
                @if ($product->hasVariants())
                    <h3 class="text-primary mb-0" id="price-text">
                        {{ $low === $high ? '' : 'From ' }}Tk {{ $low }}
                    </h3>
                @elseif ($product->isOnSale())
                    <h3 class="mb-0">
                        <span class="text-danger">Tk {{ $product->sale_price }}</span>
                        <small class="text-muted text-decoration-line-through fs-6 ms-2">Tk {{ $product->price }}</small>
                    </h3>
                @else
                    <h3 class="text-primary mb-0">Tk {{ $product->price }}</h3>
                @endif
            </div>

            @if ($product->description)
                <p class="text-muted" style="white-space: pre-line;">{{ $product->description }}</p>
            @endif

            @if ($product->hasVariants())

                @foreach ($groups as $group)
                    <div class="mb-3">
                        <div class="fw-bold mb-2">{{ $group['name'] }}</div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($group['values'] as $value)
                                <button type="button" class="btn btn-outline-secondary option-btn"
                                        data-group="{{ $group['name'] }}" data-value="{{ $value }}">
                                    {{ $value }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                @if ($product->quantity > 0)
                    <p class="text-muted" id="stock-text">Please select your options.</p>
                @else
                    <p class="text-danger fw-bold" id="stock-text">Out of stock</p>
                @endif

                <button type="button" id="add-btn" class="btn btn-primary rounded-pill py-2 px-4" disabled>
                    <i class="fas fa-shopping-cart me-2"></i> Add To Cart
                </button>

            @else

                @if ($product->quantity > 0)
                    <p class="text-success">
                        <i class="fas fa-check-circle me-1"></i>
                        In stock ({{ $product->quantity }} available)
                    </p>

                    <button type="button" class="btn btn-primary rounded-pill py-2 px-4 js-add-to-cart"
                            data-product="{{ $product->id }}">
                        <i class="fas fa-shopping-cart me-2"></i> Add To Cart
                    </button>
                @else
                    <p class="text-danger fw-bold">Out of stock</p>
                @endif

            @endif

            @if ($product->specs)
                <h5 class="mt-4">Specifications</h5>
                <table class="table table-bordered">
                    @foreach ($product->specs as $label => $value)
                        <tr>
                            <th class="bg-light" style="width: 40%;">{{ $label }}</th>
                            <td>{{ $value }}</td>
                        </tr>
                    @endforeach
                </table>
            @endif
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.thumb').forEach(function (t) {
        t.addEventListener('click', function () {
            document.getElementById('main-image').src = t.src;
        });
    });

    @if ($product->hasVariants())
    const variants     = @json($variants);
    const groups       = @json($groups);
    const productId    = {{ $product->id }};
    const regularPrice = {{ $product->price }};
    const selected     = {};

    const priceText = document.getElementById('price-text');
    const stockText = document.getElementById('stock-text');
    const addBtn    = document.getElementById('add-btn');
    const optionBtns = Array.from(document.querySelectorAll('.option-btn'));

    function matches(v, skipGroup) {
        return groups.every(function (g) {
            if (g.name === skipGroup) { return true; }
            return selected[g.name] === undefined || v.options[g.name] === selected[g.name];
        });
    }

    function isAvailable(group, value) {
        return variants.some(function (v) {
            return v.options[group] === value && v.stock > 0 && matches(v, group);
        });
    }

    function currentVariant() {
        if (groups.some(function (g) { return selected[g.name] === undefined; })) { return null; }

        return variants.find(function (v) {
            return groups.every(function (g) { return v.options[g.name] === selected[g.name]; });
        }) || null;
    }

    function refresh() {
        optionBtns.forEach(function (btn) {
            const g = btn.dataset.group;
            const val = btn.dataset.value;

            btn.classList.toggle('active', selected[g] === val);
            btn.disabled = !isAvailable(g, val);
        });

        const v = currentVariant();

        if (!v) {
            addBtn.disabled = true;
            return;
        }

        priceText.textContent = 'Tk ' + v.price;

        if (v.price < regularPrice) {
            const old = document.createElement('small');
            old.className = 'text-muted text-decoration-line-through fs-6 ms-2';
            old.textContent = 'Tk ' + regularPrice;
            priceText.appendChild(old);
        }

        stockText.className = 'text-success';
        stockText.textContent = 'In stock (' + v.stock + ' available)';
        addBtn.disabled = false;
    }

    optionBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const g = btn.dataset.group;

            if (selected[g] === btn.dataset.value) {
                delete selected[g];
            } else {
                selected[g] = btn.dataset.value;
            }

            groups.forEach(function (other) {
                if (other.name === g || selected[other.name] === undefined) { return; }
                if (!isAvailable(other.name, selected[other.name])) { delete selected[other.name]; }
            });

            if (!currentVariant()) {
                stockText.className = 'text-muted';
                stockText.textContent = 'Please select your options.';
            }

            refresh();
        });
    });

    addBtn.addEventListener('click', function () {
        const v = currentVariant();
        if (v) { addToCart(productId, v.id, addBtn); }
    });

    refresh();
    @endif
</script>
@endpush