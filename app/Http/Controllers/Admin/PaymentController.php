<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // Menampilkan seluruh pembayaran
    public function index()
    {
        $payments = Payment::with(['order.user'])
            ->latest()
            ->paginate(10);

        return view('admin.payments.index', [
            'payments' => $payments,
            'role' => 'admin'
        ]);
    }

    // Menampilkan detail pembayaran
    public function show(Payment $payment)
    {
        $payment->load(['order.user', 'order.items']);

        return view('admin.payments.show', [
            'payment' => $payment,
            'role' => 'admin'
        ]);
    }

    // Memperbarui status pembayaran
    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => 'required|in:Belum Dibayar,Menunggu Verifikasi,Dibayar,Ditolak',
            'notes' => 'nullable|string|max:1000',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $payment) {

            $payment->update([
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
                'paid_at' => $validated['status'] === 'Dibayar'
                    ? ($payment->paid_at ?? now())
                    : null,
            ]);

            // Sinkronisasi status pesanan
            if ($validated['status'] === 'Dibayar') {
                $payment->order->update([
                    'status' => 'Diproses',
                ]);
            }

            if ($validated['status'] === 'Ditolak') {
                $payment->order->update([
                    'status' => 'Menunggu',
                ]);
            }
        });

        return redirect()
            ->route('admin.payments.show', $payment->id)
            ->with('success', 'Status pembayaran berhasil diperbarui!');
    }
}
