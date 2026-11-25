<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Menampilkan riwayat pesanan
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('pelanggan.orders.index', [
            'orders' => $orders,
            'role' => 'pelanggan'
        ]);
    }

    // Menampilkan detail pesanan
    public function show(Order $order)
    {
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403
        );

        $order->load('items.product');

        return view('pelanggan.orders.show', [
            'order' => $order,
            'role' => 'pelanggan'
        ]);
    }
}
