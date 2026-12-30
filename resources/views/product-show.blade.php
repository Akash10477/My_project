@extends('layouts.shop')
@section('title', $product->name)

@section('content')
<div class="container py-5">

   <a href="/" class="btn btn-outline-primary rounded-pill px-4 py-2">
    <i class="fas fa-arrow-left me-2"></i>
    To Shop
</a>

    <div class="row g-5 mt-1">

        <div class="col-lg-6">
            <img src="{{ asset('storage/' . $product->image) }}"
                 class="img-fluid rounded border w-100"
                 alt="{{ $product->name }}">
        </div>

        <div class="col-lg-6">
            @if ($product->category)
                <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>
            @endif

            <h1 class="mb-3">{{ $product->name }}</h1>
            <h3 class="text-primary mb-3">Tk {{ $product->price }}</h3>

            @if ($product->quantity > 0)
                <p class="text-success">
                    <i class="fas fa-check-circle me-1"></i>
                    In stock ({{ $product->quantity }} available)
                </p>

                <form action="/cart/{{ $product->id }}" method="POST">
                    @csrf
                    <button class="btn btn-primary rounded-pill py-2 px-4">
                        <i class="fas fa-shopping-cart me-2"></i> Add To Cart
                    </button>
                </form>
            @else
                <p class="text-danger fw-bold">Out of stock</p>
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