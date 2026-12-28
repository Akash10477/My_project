@extends('layouts.shop')
@section('title', 'Cart')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Your Cart</h1>

    @if (count($cart) > 0)
        <table class="table align-middle">
            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Unit Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>

            @php $total = 0; @endphp

            @foreach ($cart as $item)
                @php $total += $item['price'] * $item['quantity']; @endphp
                <tr>
                    <td>
                        @if (!empty($item['image']))
                            <img src="{{ asset('storage/' . $item['image']) }}"
                                 width="60" height="60"
                                 style="object-fit: cover;"
                                 class="rounded"
                                 alt="{{ $item['name'] }}">
                        @endif
                    </td>
                    <td>{{ $item['name'] }}</td>
                    <td>Tk {{ $item['price'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>Tk {{ $item['price'] * $item['quantity'] }}</td>
                </tr>
            @endforeach
        </table>

        <h4>Total: Tk {{ $total }}</h4>
    @else
        <p>Your cart is empty.</p>
    @endif

    <a href="/" class="btn btn-primary mt-3">Continue Shopping</a>
</div>
@endsection