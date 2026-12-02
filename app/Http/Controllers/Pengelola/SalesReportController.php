<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter tanggal
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Query dasar laporan
        $query = Order::with('user')
            ->when($validated['start_date'] ?? null, function ($q, $date) {
                $q->whereDate('created_at', '>=', $date);
            })
            ->when($validated['end_date'] ?? null, function ($q, $date) {
                $q->whereDate('created_at', '<=', $date);
            });

        // Total seluruh transaksi
        $totalTransactions = (clone $query)->count();

        // Total pendapatan dari pesanan yang selesai
        $totalRevenue = (clone $query)
            ->where('status', 'Selesai')
            ->sum('total_price');

        // Jumlah pesanan berdasarkan status
        $waiting = (clone $query)
            ->where('status', 'Menunggu')
            ->count();

        $processing = (clone $query)
            ->where('status', 'Diproses')
            ->count();

        $shipping = (clone $query)
            ->where('status', 'Dikirim')
            ->count();

        $completed = (clone $query)
            ->where('status', 'Selesai')
            ->count();

        $cancelled = (clone $query)
            ->where('status', 'Dibatalkan')
            ->count();

        // Data rincian laporan
        $orders = (clone $query)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pengelola.reports.sales.index', [
            'orders' => $orders,
            'totalTransactions' => $totalTransactions,
            'totalRevenue' => $totalRevenue,
            'waiting' => $waiting,
            'processing' => $processing,
            'shipping' => $shipping,
            'completed' => $completed,
            'cancelled' => $cancelled,
            'startDate' => $validated['start_date'] ?? '',
            'endDate' => $validated['end_date'] ?? '',
            'role' => 'pengelola',
        ]);
    }
}
