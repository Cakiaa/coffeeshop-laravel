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
        $items = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get()
            ->filter(fn ($i) => $i->product !== null);

        $subtotal = $items->sum(fn ($i) => $i->lineTotal());

        return view('cart.index', compact('items', 'subtotal'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['quantity' => ['nullable', 'integer', 'min:1']]);
        $qty = (int) $request->input('quantity', 1);

        $item = CartItem::firstOrNew([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);
        $item->quantity = ($item->exists ? $item->quantity : 0) + $qty;

        if ($item->quantity > $product->stock) {
            $item->quantity = max(1, $product->stock);
        }
        $item->save();

        return redirect()->route('cart.index')->with('ok', $product->name.' ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $item)
    {
        $this->authorizeItem($item);
        $request->validate(['quantity' => ['required', 'integer', 'min:1']]);

        $qty = (int) $request->input('quantity');
        $stock = $item->product->stock ?? 1;
        $item->update(['quantity' => min($qty, $stock)]);

        return redirect()->route('cart.index')->with('ok', 'Keranjang diperbarui.');
    }

    public function remove(CartItem $item)
    {
        $this->authorizeItem($item);
        $item->delete();

        return redirect()->route('cart.index')->with('ok', 'Item dihapus dari keranjang.');
    }

    protected function authorizeItem(CartItem $item): void
    {
        abort_unless($item->user_id === Auth::id(), 403);
    }
}
