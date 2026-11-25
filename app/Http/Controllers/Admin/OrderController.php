<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Menampilkan seluruh pesanan
    public function index()
    {
        $orders = Order::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', [
            'orders' => $orders,
            'role' => 'admin'
        ]);
    }

    // Menampilkan detail pesanan
    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);

        return view('admin.orders.show', [
            'order' => $order,
            'role' => 'admin'
        ]);
    }

    // Memperbarui status pesanan
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Dikirim,Selesai,Dibatalkan',
        ]);

        $order->update([
            'status' => $validated['status']
        ]);

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
