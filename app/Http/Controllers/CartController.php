<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('cart', ['cartItems' => $cartItems]);
    }

    public function add(Product $product)
    {
        $item = CartItem::firstOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $product->id],
            ['quantity' => 0]
        );

        $item->increment('quantity');

        return back();
    }

    
  public function update(Request $request, CartItem $cartItem)
{
    abort_if($cartItem->user_id !== Auth::id(), 403);

    $request->validate([
        'quantity' => 'required|integer|min:1|max:99',
    ]);

    $cartItem->update(['quantity' => $request->quantity]);

    return $this->cartData($cartItem);
}

public function destroy(CartItem $cartItem)
{
    abort_if($cartItem->user_id !== Auth::id(), 403);

    $cartItem->delete();

    return $this->cartData();
}

private function cartData($cartItem = null)
{
    $items = CartItem::with('product')
        ->where('user_id', Auth::id())
        ->get();

    return response()->json([
        'line_total' => $cartItem ? $cartItem->product->price * $cartItem->quantity : 0,
        'total'      => $items->sum(fn ($i) => $i->product->price * $i->quantity),
        'count'      => $items->sum('quantity'),
    ]);
}
}