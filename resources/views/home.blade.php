@extends('layouts.shop')
@section('title', 'Home')

@section('content')

<div class="container-fluid bg-light py-5 text-center">
    <h1 class="display-5 fw-bold">Best Electronics Deals</h1>
    <p class="lead mb-0">Find the latest gadgets at the best price</p>
</div>

<div class="container-fluid product py-5">
    <div class="container">
        <h1 class="mb-4">Our Products</h1>

        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-item rounded">
                        <div class="product-item-inner border rounded">

                            <div class="product-item-inner-item">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     class="img-fluid w-100 rounded-top"
                                     style="height: 220px; object-fit: cover;"
                                     alt="{{ $product->name }}">
                            </div>

                            <div class="text-center rounded-bottom p-4">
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