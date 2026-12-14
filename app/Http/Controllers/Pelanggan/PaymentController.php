<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Menampilkan halaman pembayaran
    public function show(Order $order)
    {
        abort_unless(
            $order->user_id === Auth::id(),
            403
        );

        $order->load('payment');

        return view('pelanggan.payments.show', [
            'order' => $order,
            'payment' => $order->payment,
            'role' => 'pelanggan'
        ]);
    }

    // Mengunggah bukti pembayaran
    public function upload(Request $request, Order $order)
    {
        abort_unless(
            $order->user_id === Auth::id(),
            403
        );

        $payment = $order->payment;

        abort_if(!$payment, 404);

        if ($payment->status === 'Dibayar') {
            return back()->with(
                'error',
                'Pembayaran sudah dikonfirmasi.'
            );
        }

        $validated = $request->validate([
            'proof_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($payment->proof_image) {
            Storage::disk('public')->delete(
                $payment->proof_image
            );
        }

        $path = $request->file('proof_image')
            ->store('payments', 'public');

        $payment->update([
            'proof_image' => $path,
            'status' => 'Menunggu Verifikasi',
        ]);

        return back()->with(
            'success',
            'Bukti pembayaran berhasil diunggah!'
        );
    }

    // CETAK STRUK PEMBAYARAN
    public function receipt(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->load(['items', 'payment', 'user']);

        abort_if(!$order->payment, 404);

        abort_unless(
            $order->payment->status === 'Dibayar',
            403,
            'Struk hanya tersedia setelah pembayaran dikonfirmasi.'
        );

        return view('pelanggan.payments.receipt', [
            'order' => $order,
            'payment' => $order->payment,
            'role' => 'pelanggan'
        ]);
    }
}
