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

        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-item rounded">
                        <div class="product-item-inner border rounded bg-light text-white">

                            <div class="product-item-inner-item">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     class="img-fluid w-100 rounded-top"
                                     style="height: 220px; object-fit: cover;"
                                     alt="{{ $product->name }}">
                            </div>

                            <div class="text-center rounded-bottom p-4" style="border-top: 1px solid #ddd;">
                                <span class="d-block h4">{{ $product->name }}</span>
                                <span class="text-primary fs-5 d-block mb-3">Tk {{ $product->price }}</span>

                                <form action="/cart/{{ $product->id }}" method="POST">
                                    @csrf
                                    <button class="btn btn-primary rounded-pill py-2 px-4">
                                        <i class="fas fa-shopping-cart me-2"></i> Add To Cart
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@endsection