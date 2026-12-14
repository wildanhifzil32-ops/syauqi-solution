@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Pembayaran Pesanan</h3>
            <p class="text-muted">Silakan lakukan pembayaran pesanan Anda.</p>
        </div>

        <a href="{{ route('pelanggan.orders.show', $order->id) }}"
            class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <div class="row g-4">

        <div class="col-lg-7">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">Informasi Pesanan</h5>
                </div>

                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th>Nomor Pesanan</th>
                            <td>{{ $order->order_number }}</td>
                        </tr>

                        <tr>
                            <th>Total Pembayaran</th>
                            <td class="fw-bold text-primary">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Metode Pembayaran</th>
                            <td>{{ $payment->payment_method }}</td>
                        </tr>

                        <tr>
                            <th>Status Pembayaran</th>
                            <td>
                                @php
                                $colors = [
                                'Belum Dibayar' => 'warning',
                                'Menunggu Verifikasi' => 'info',
                                'Dibayar' => 'success',
                                'Ditolak' => 'danger',
                                ];
                                @endphp

                                <span class="badge bg-{{ $colors[$payment->status] ?? 'secondary' }}">
                                    {{ $payment->status }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- TOMBOL CETAK STRUK --}}
            @if($payment->status === 'Dibayar')
            <div class="mt-3">
                <a href="{{ route('pelanggan.payments.receipt', $order->id) }}"
                    class="btn btn-success w-100">
                    <i class="bi bi-printer"></i>
                    Cetak Struk Pembayaran
                </a>
            </div>
            @endif

            @if($payment->proof_image)
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">Bukti Pembayaran Anda</h5>
                </div>

                <div class="card-body">
                    <img src="{{ asset('storage/' . $payment->proof_image) }}"
                        class="img-fluid rounded"
                        style="max-height:350px"
                        alt="Bukti Pembayaran">
                </div>
            </div>
            @endif

        </div>

        <div class="col-lg-5">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">Upload Bukti Pembayaran</h5>
                </div>

                <div class="card-body">

                    @if($payment->status === 'Dibayar')

                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill"></i>
                        Pembayaran Anda telah dikonfirmasi oleh admin.
                        <hr>

                        <p class="mb-3">
                            Terima kasih telah berbelanja di Syauqi Solution.
                            Struk pembayaran Anda sudah tersedia.
                        </p>

                        <a href="{{ route('pelanggan.payments.receipt', $order->id) }}"
                            target="_blank"
                            class="btn btn-success w-100">

                            <i class="bi bi-printer me-2"></i>
                            Cetak Struk Pembayaran
                        </a>
                    </div>

                    @elseif($payment->status === 'Menunggu Verifikasi')

                    <div class="alert alert-info">
                        <i class="bi bi-clock-history"></i>
                        Bukti pembayaran sedang diperiksa oleh admin.
                        Silakan tunggu konfirmasi.
                    </div>

                    @else

                    @if($payment->status === 'Ditolak')
                    <div class="alert alert-danger">
                        Pembayaran ditolak.
                        Silakan periksa catatan admin dan unggah ulang bukti pembayaran.
                    </div>
                    @endif

                    @if($payment->notes)
                    <div class="alert alert-warning">
                        <strong>Catatan Admin:</strong>
                        <p class="mb-0">{{ $payment->notes }}</p>
                    </div>
                    @endif

                    <p class="text-muted">
                        Silakan transfer sesuai total pembayaran,
                        kemudian unggah bukti transfer Anda.
                    </p>

                    <form action="{{ route('pelanggan.payments.upload', $order->id) }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Pilih Bukti Transfer
                            </label>

                            <input type="file"
                                name="proof_image"
                                class="form-control"
                                accept="image/jpeg,image/png,image/webp"
                                required>

                            <small class="text-muted">
                                Format JPG, PNG, WEBP. Maksimal 2 MB.
                            </small>

                            @error('proof_image')
                            <div class="text-danger small">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-upload"></i>
                            Upload Bukti Pembayaran
                        </button>

                    </form>

                    @endif

                </div>
            </div>

        </div>

    </div>
</div>
@endsection