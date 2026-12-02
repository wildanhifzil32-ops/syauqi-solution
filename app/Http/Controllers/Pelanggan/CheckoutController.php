<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id()
        ]);

        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()
                ->route('pelanggan.cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $total = $cart->items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $customer = Auth::user()->customer;

        return view('pelanggan.checkout.index', [
            'cart' => $cart,
            'total' => $total,
            'customer' => $customer,
            'role' => 'pelanggan'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string|max:1000',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'shipping_method' => 'required|in:Reguler,Express',
        ]);

        try {
            $order = DB::transaction(function () use ($validated) {

                $cart = Cart::where('user_id', Auth::id())
                    ->with('items')
                    ->firstOrFail();

                if ($cart->items->isEmpty()) {
                    throw new \Exception(
                        'Keranjang belanja masih kosong.'
                    );
                }

                $total = 0;
                $orderItems = [];

                foreach ($cart->items as $item) {

                    $product = Product::whereKey($item->product_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (
                        !$product->is_active ||
                        $product->stock < $item->quantity
                    ) {
                        throw new \Exception(
                            'Stok produk ' . $product->name .
                                ' tidak mencukupi.'
                        );
                    }

                    $subtotal = $product->price * $item->quantity;

                    $total += $subtotal;

                    $orderItems[] = [
                        'product' => $product,
                        'quantity' => $item->quantity,
                        'subtotal' => $subtotal,
                    ];
                }

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'order_number' => 'ORD-' .
                        strtoupper(Str::random(10)),
                    'shipping_address' =>
                    $validated['shipping_address'],
                    'city' => $validated['city'],
                    'postal_code' => $validated['postal_code'],
                    'shipping_method' =>
                    $validated['shipping_method'],
                    'shipping_cost' => 0,
                    'total_price' => $total,
                    'status' => 'Menunggu',
                ]);

                // Membuat data pembayaran otomatis
                $order->payment()->create([
                    'payment_method' => 'Transfer Bank',
                    'amount' => $total,
                    'status' => 'Belum Dibayar',
                ]);

                foreach ($orderItems as $data) {

                    $product = $data['product'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $data['quantity'],
                        'subtotal' => $data['subtotal'],
                    ]);

                    $product->decrement(
                        'stock',
                        $data['quantity']
                    );
                }

                $cart->items()->delete();

                return $order;
            });

            return redirect()
                ->route('pelanggan.orders.show', $order->id)
                ->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function success(Order $order)
    {
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403
        );

        $order->load('items');

        return view('pelanggan.checkout.success', [
            'order' => $order,
            'role' => 'pelanggan'
        ]);
    }
}
