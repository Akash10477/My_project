<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cart</title>
    <link href="{{ asset('shop/css/styles.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h1>Your Cart</h1>

        <table class="table">
     <tr>
      <th>Product</th>
  <th>Price</th>
  <th>Quantity</th>
        <th>Total</th>
   </tr>
 @php $total = 0;
  @endphp
    @foreach ($cart as $item)
  @php $total += $item['price'] * $item['quantity']; @endphp
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>Tk{{ $item['price'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>Tk {{ $item['price'] * $item['quantity'] }}</td>
                </tr>
            @endforeach
        </table>

        <h4>Total: Tk {{ $total }}</h4>
        <a href="/" class="btn btn-dark">Back Home</a>
    </div>
</body>
</html>