<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CartController extends Controller
{
  public function index()
    {
    $cart = session('cart', []);
     return view('cart', ['cart' => $cart]);
    }
 
 public function add(Product $product)
    
  {
     $cart = session('cart', []);
        $quantity = ($cart[$product->id]['quantity'] ?? 0) + 1;

        $cart[$product->id] = [
            'name'     => $product->name,
            'price'    => $product->price,
            'quantity' => $quantity,
        ];

        session(['cart' => $cart]);

        return redirect('/cart');
    }
}