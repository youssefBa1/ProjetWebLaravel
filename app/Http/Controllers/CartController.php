<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartItemRequest;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function show(): View
    {
        $cart = $this->cart()->load('items.product.media');
        $items = $cart->items->map(function ($item) {
            $item->subtotal = (float) $item->quantity * (float) $item->product->price;

            return $item;
        });

        return view('cart.show', ['cart' => $cart, 'items' => $items, 'total' => $items->sum('subtotal')]);
    }

    public function store(CartItemRequest $request, Product $product): RedirectResponse
    {
        if ($product->stock < 1) {
            return back()->withErrors(['quantity' => 'Ce produit est momentanément indisponible.']);
        }

        $cart = $this->cart();
        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
        $quantity = $item->exists ? $item->quantity + $request->validated('quantity') : $request->validated('quantity');
        if ($quantity > $product->stock) {
            return back()->withErrors(['quantity' => 'La quantité demandée dépasse le stock disponible.']);
        }
        $item->quantity = $quantity;
        $item->save();

        return redirect()->route('cart.show')->with('success', 'Produit ajouté au panier.');
    }

    public function update(CartItemRequest $request, int $item): RedirectResponse
    {
        $cartItem = $this->cart()->items()->with('product')->findOrFail($item);
        if ($request->validated('quantity') > $cartItem->product->stock) {
            return back()->withErrors(['quantity' => 'La quantité demandée dépasse le stock disponible.']);
        }
        $cartItem->update(['quantity' => $request->validated('quantity')]);

        return back()->with('success', 'Panier mis à jour.');
    }

    public function destroy(int $item): RedirectResponse
    {
        $this->cart()->items()->findOrFail($item)->delete();

        return back()->with('success', 'Produit retiré du panier.');
    }

    private function cart(): Cart
    {
        return auth()->user()->cart()->firstOrCreate([]);
    }
}
