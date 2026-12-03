<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();

        $totalPesanan = Order::count();

        $totalPelanggan = Customer::count();

        // Pembayaran yang sudah selesai
        $pembayaranSelesai = Payment::where(
            'status',
            'Dibayar'
        )->count();

        // Semua pembayaran yang belum selesai
        $pembayaranBelumSelesai = Payment::where(
            'status',
            '!=',
            'Dibayar'
        )->count();

        $pesananTerbaru = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'role' => 'admin',
            'totalProduk' => $totalProduk,
            'totalPesanan' => $totalPesanan,
            'totalPelanggan' => $totalPelanggan,
            'pembayaranSelesai' => $pembayaranSelesai,
            'pembayaranBelumSelesai' => $pembayaranBelumSelesai,
            'pesananTerbaru' => $pesananTerbaru,
        ]);
    }
}
