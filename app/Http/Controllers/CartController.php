<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $cart->load(['items' => function ($query) {
            $query->with(['product' => function ($q) {
                $q->withTrashed()->with('category');
            }])->orderBy('created_at', 'desc');
        }]);

        $hasBlockingIssue = $cart->items->contains(fn (CartItem $item) => $item->hasBlockingIssue());

        return view('customer.cart', compact('cart', 'hasBlockingIssue'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.min' => 'Jumlah minimal 1.',
        ]);

        $product = Product::find($validated['product_id']);

        if (! $product || $product->status !== 'Aktif') {
            return back()->with('error', 'Produk tidak tersedia atau sedang tidak aktif.');
        }

        if ($product->stock <= 0) {
            return back()->with('error', "Stok produk \"{$product->name}\" sedang habis.");
        }

        $result = DB::transaction(function () use ($request, $product, $validated) {
            $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);

            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            $newQty = ($existingItem ? $existingItem->quantity : 0) + (int) $validated['quantity'];

            if ($newQty > $product->stock) {
                return [
                    'ok' => false,
                    'message' => "Jumlah melebihi stok tersedia. Stok \"{$product->name}\" tersisa {$product->stock} {$product->unit}" . ($existingItem ? " (di keranjang sudah ada {$existingItem->quantity})." : '.'),
                ];
            }

            if ($existingItem) {
                $existingItem->update(['quantity' => $newQty]);
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'quantity' => $newQty,
                ]);
            }

            return [
                'ok' => true,
                'message' => "\"{$product->name}\" berhasil ditambahkan ke keranjang.",
            ];
        });

        if (! $result['ok']) {
            return back()->with('error', $result['message']);
        }

        if ($request->boolean('go_to_cart')) {
            return redirect()->route('cart.index')->with('success', $result['message']);
        }

        return back()->with('success', $result['message']);
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        if (! $cartItem->cart || $cartItem->cart->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke item keranjang ini.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.min' => 'Jumlah minimal 1.',
        ]);

        $product = Product::withTrashed()->find($cartItem->product_id);

        if (! $product || $product->trashed() || $product->status !== 'Aktif') {
            return back()->with('error', 'Produk sudah tidak aktif atau telah dihapus. Silakan hapus item ini dari keranjang.');
        }

        if ($product->stock <= 0) {
            return back()->with('error', "Stok produk \"{$product->name}\" sedang habis. Silakan hapus item ini dari keranjang.");
        }

        if ((int) $validated['quantity'] > $product->stock) {
            return back()->with('error', "Jumlah melebihi stok tersedia ({$product->stock} {$product->unit}).");
        }

        $cartItem->update(['quantity' => (int) $validated['quantity']]);

        return redirect()->route('cart.index')->with('success', 'Jumlah produk di keranjang berhasil diperbarui.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        if (! $cartItem->cart || $cartItem->cart->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke item keranjang ini.');
        }

        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
