
@extends('layouts.shop')
@section('title', 'Home')

@section('content')


<!-- Home Banner -->
<div class="container-fluid px-0 mb-3">

    <div class="home-banner">

        <img src="{{ asset('images/home.jpg') }}"
             class="img-fluid w-100"
             alt="New Collections">

    </div>

</div>



<div class="container-fluid product py-5">
    <div class="container">

        <h1 class="mb-4 fw-bold">Our Products</h1>


        {{-- Category Filter --}}
        <div class="mb-4 d-flex flex-wrap gap-2">

            <a href="/"
               class="btn rounded-pill {{ request('category') ? 'btn-outline-primary' : 'btn-primary' }}">
                All
            </a>

            @foreach ($categories as $category)

                <a href="/?category={{ $category->id }}"
                   class="btn rounded-pill {{ request('category') == $category->id ? 'btn-primary' : 'btn-outline-primary' }}">

                    {{ $category->name }}

                </a>

            @endforeach

        </div>


        {{-- Product List --}}
        <div class="row g-4">

            @forelse ($products as $product)

                <div class="col-md-6 col-lg-4 col-xl-3">

                    <div class="product-item rounded">

                        <div class="product-item-inner border rounded bg-light text-white">


                            {{-- Product Image --}}
                            <div class="product-item-inner-item">

                                <a href="/product/{{ $product->id }}">

                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         class="img-fluid w-100 rounded-top"
                                         style="height: 220px; object-fit: cover;"
                                         alt="{{ $product->name }}">

                                </a>

                            </div>


                            {{-- Product Details --}}
                            <div class="text-center rounded-bottom p-4"
                                 style="border-top: 1px solid #ddd;">

                                @if ($product->category)

                                    <small class="text-muted d-block mb-1">
                                        {{ $product->category->name }}
                                    </small>

                                @endif


                                <a href="/product/{{ $product->id }}"
                                   class="d-block h4 text-dark text-decoration-none">

                                    {{ $product->name }}

                                </a>


                                <span class="text-primary fs-5 d-block mb-3">

                                    Tk {{ $product->price }}

                                </span>


                                {{-- Stock Checking --}}

                                @if ($product->quantity > 0)

                                    <form action="/cart/{{ $product->id }}" method="POST">

                                        @csrf

                                        <button class="btn btn-primary rounded-pill py-2 px-4">

                                            <i class="fas fa-shopping-cart me-2"></i>
                                            Add To Cart

                                        </button>

                                    </form>

                                @else

                                    <span class="badge bg-danger py-2 px-3">
                                        Out of stock
                                    </span>

                                @endif


                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <p class="text-muted">No products found.</p>

            @endforelse

        </div>

    </div>
</div>

@endsection
