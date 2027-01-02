<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        return view('cart', ['cartItems' => $this->items()]);
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['variant_id' => 'nullable|integer']);

        abort_if($product->status !== 'active', 404);

        $variant = null;

        if ($product->variants()->exists()) {
            $variant = $product->variants()->find($request->variant_id);

            if (!$variant) {
                return $this->fail('Please choose the product options first.');
            }

            $stock = $variant->quantity;
        } else {
            $stock = $product->quantity;
        }

        $item = CartItem::firstOrNew([
            'user_id'    => Auth::id(),
            'product_id' => $product->id,
            'variant_id' => $variant?->id,
        ]);

        $newQty = ($item->quantity ?? 0) + 1;

        if ($newQty > $stock) {
            return $this->fail($stock > 0
                ? 'Only ' . $stock . ' left in stock.'
                : 'This item is out of stock.');
        }

        if ($newQty > 99) {
            return $this->fail('You can add up to 99 of one item.');
        }

        $item->quantity = $newQty;
        $item->save();

        return response()->json([
            'message' => 'Added to cart',
            'count'   => CartItem::where('user_id', Auth::id())->sum('quantity'),
        ]);
    }

    public function update(Request $request, CartItem $cartItem)
    {
        abort_if($cartItem->user_id !== Auth::id(), 403);

        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $cartItem->load(['product.variants', 'variant']);
        if ($request->quantity > $cartItem->quantity && $request->quantity > $cartItem->stock) {
            return $this->fail($cartItem->stock > 0
                ? 'Only ' . $cartItem->stock . ' left in stock.'
                : 'This item is out of stock.');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return $this->cartData($cartItem);
    }

    public function destroy(CartItem $cartItem)
    {
        abort_if($cartItem->user_id !== Auth::id(), 403);

        $cartItem->delete();

        return $this->cartData();
    }

    private function items()
    {
        return CartItem::with(['product.variants', 'variant'])
            ->where('user_id', Auth::id())
            ->get();
    }

    private function cartData(?CartItem $changed = null)
    {
        $items = $this->items();

        return response()->json([
            'line_total' => $changed ? $changed->unit_price * $changed->quantity : 0,
            'total'      => $items->sum(fn ($i) => $i->is_available ? $i->unit_price * $i->quantity : 0),
            'count'      => $items->sum('quantity'),
        ]);
    }

    private function fail(string $text)
    {
        return response()->json(['message' => $text], 422);
    }
}