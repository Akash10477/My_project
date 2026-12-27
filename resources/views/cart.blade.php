@extends('layouts.shop')
@section('title', 'Cart')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Your Cart</h1>

    <table class="table">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>

        @php $total = 0; @endphp

        @foreach ($cart as $item)
            @php $total += $item['price'] * $item['quantity']; @endphp
            <tr>
                <td>{{ $item['name'] }}</td>
                <td>Tk {{ $item['price'] }}</td>
                <td>{{ $item['quantity'] }}</td>
                <td>Tk {{ $item['price'] * $item['quantity'] }}</td>
            </tr>
        @endforeach
    </table>

    <h4>Total: Tk {{ $total }}</h4>
    <a href="/" class="btn btn-primary">Back Home</a>
</div>
@endsection