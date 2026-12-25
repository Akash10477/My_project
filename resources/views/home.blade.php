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
@for ($i = 1; $i <= 12; $i++)
    
<div class="col">
    <div class="card h-100 text-center">
    <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg" alt="Product">
    <div class="card-body">
                <h5>Product {{ $i }}</h5>
    <p>৳5000</p>
        <button class="btn btn-outline-dark">Add to cart</button>
        </div>
        </div>
        </div>
 @endfor
        </div>
    </div>
</section>
@endsection