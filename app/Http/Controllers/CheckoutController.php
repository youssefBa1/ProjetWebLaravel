<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function store(): RedirectResponse
    {
        $order = DB::transaction(function (): Order {
            $cart = auth()->user()->cart()->with('items')->firstOrFail();
            $items = $cart->items;
            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Votre panier est vide.']);
            }

            $lockedItems = $items->map(function ($item) {
                $product = $item->product()->lockForUpdate()->first();
                if (! $product || $item->quantity > $product->stock) {
                    throw ValidationException::withMessages(['cart' => 'Le stock a changé pour un produit du panier.']);
                }

                return ['item' => $item, 'product' => $product];
            });
            $total = $lockedItems->sum(fn (array $line): float => (float) $line['product']->price * $line['item']->quantity);
            $order = auth()->user()->orders()->create(['total' => $total, 'status' => 'confirmed']);
            foreach ($lockedItems as $line) {
                $product = $line['product'];
                $item = $line['item'];
                $order->items()->create(['product_id' => $product->id, 'quantity' => $item->quantity, 'unit_price' => $product->price]);
                $product->decrement('stock', $item->quantity);
            }
            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Commande confirmée.');
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        return view('shop.order', ['order' => $order->load('items.product.media')]);
    }
}
