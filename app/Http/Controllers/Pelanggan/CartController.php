<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function catalog()
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->with('category')
            ->latest()
            ->paginate(12);

        return view('pelanggan.catalog.index', [
            'products' => $products,
            'role' => 'pelanggan'
        ]);
    }

    public function index()
    {
        $userId = Auth::id();

        $cart = Cart::firstOrCreate([
            'user_id' => $userId
        ]);

        $cart->load('items.product');

        $total = $cart->items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('pelanggan.cart.index', [
            'cart' => $cart,
            'total' => $total,
            'role' => 'pelanggan'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        DB::transaction(function () use ($validated) {

            $product = Product::where('is_active', true)
                ->lockForUpdate()
                ->findOrFail($validated['product_id']);

            $cart = Cart::firstOrCreate([
                'user_id' => Auth::id()
            ]);

            $item = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->first();

            $newQuantity = ($item ? $item->quantity : 0)
                + $validated['quantity'];

            if ($newQuantity > $product->stock) {
                throw new \Exception('Stok produk tidak mencukupi.');
            }

            if ($item) {
                $item->update([
                    'quantity' => $newQuantity
                ]);
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'quantity' => $validated['quantity']
                ]);
            }
        });

        return redirect()
            ->route('pelanggan.cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        abort_unless(
            (int) $cartItem->cart->user_id === (int) Auth::id(),
            403
        );

        if ($validated['quantity'] > $cartItem->product->stock) {
            return back()->withErrors([
                'quantity' => 'Jumlah melebihi stok yang tersedia.'
            ]);
        }

        $cartItem->update([
            'quantity' => $validated['quantity']
        ]);

        return back()->with(
            'success',
            'Jumlah produk berhasil diperbarui!'
        );
    }

    public function destroy(CartItem $cartItem)
    {
        abort_unless(
            (int) $cartItem->cart->user_id === (int) Auth::id(),
            403
        );

        $cartItem->delete();

        return back()->with(
            'success',
            'Produk berhasil dihapus dari keranjang!'
        );
    }
}
