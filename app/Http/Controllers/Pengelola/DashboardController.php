<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total pendapatan dari pembayaran yang sudah dibayar
        $totalPendapatan = Payment::where(
            'status',
            'Dibayar'
        )->sum('amount');

        // Total transaksi yang sudah dibayar
        $totalTransaksi = Order::whereHas('payment', function ($query) {
            $query->where('status', 'Dibayar');
        })->count();

        // Total produk terdaftar
        $totalProduk = Product::count();

        // Produk terjual berdasarkan pesanan yang sudah dibayar
        $produkTerjual = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('payments', 'payments.order_id', '=', 'orders.id')
            ->where('payments.status', 'Dibayar')
            ->sum('order_items.quantity');

        // Laporan penjualan berdasarkan nama produk
        $laporanPenjualan = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('payments', 'payments.order_id', '=', 'orders.id')
            ->where('payments.status', 'Dibayar')
            ->select(
                'order_items.product_name',
                DB::raw('SUM(order_items.quantity) as jumlah_terjual'),
                DB::raw('SUM(order_items.subtotal) as total_penjualan')
            )
            ->groupBy('order_items.product_name')
            ->orderByDesc('jumlah_terjual')
            ->get();

        return view('pengelola.dashboard', [
            'role' => 'pengelola',
            'totalPendapatan' => $totalPendapatan,
            'totalTransaksi' => $totalTransaksi,
            'produkTerjual' => $produkTerjual,
            'totalProduk' => $totalProduk,
            'laporanPenjualan' => $laporanPenjualan,
        ]);
    }
}
