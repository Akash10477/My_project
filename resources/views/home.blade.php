@extends('layouts.shop')
@section('title', 'Home')

@section('content')
<header class="bg-dark py-5 text-center text-white">
    <h1 class="display-4 fw-bold">Shop in style</h1>
    <p class="lead">New Collections!</p>
</header>

<section class="py-5">

<div class="container">
   <div class="row row-cols-2 row-cols-lg-4 g-4">
@foreach ($products as $product)
    <div class="col">
 <div class="card h-100 text-center">
   <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
      <div class="card-body">
       <h5>{{ $product->name }}</h5>
           <p>Tk {{ $product->price }}</p>
  <form action="/cart/{{ $product->id }}" method="POST">
    @csrf
    <button class="btn btn-outline-dark">Add to cart</button>
</form>
            </div>
        </div>
    </div>
@endforeach
        </div>
    </div>
</section>
@endsection