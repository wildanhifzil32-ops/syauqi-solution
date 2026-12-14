<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class GuestCartController extends Controller
{
    public function index()
    {
        $cart = session()->get('guest_cart', []);

        $products = Product::whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $total = 0;

        foreach ($cart as $id => $quantity) {
            if (isset($products[$id])) {
                $total += $products[$id]->price * $quantity;
            }
        }

        return view('guest.cart.index', compact(
            'cart',
            'products',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::where('is_active', true)
            ->findOrFail($validated['product_id']);

        if ($product->stock < $validated['quantity']) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $cart = session()->get('guest_cart', []);

        $newQuantity = ($cart[$product->id] ?? 0)
            + $validated['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia.');
        }

        $cart[$product->id] = $newQuantity;

        session()->put('guest_cart', $cart);

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function destroy($id)
    {
        $cart = session()->get('guest_cart', []);

        unset($cart[$id]);

        session()->put('guest_cart', $cart);

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
