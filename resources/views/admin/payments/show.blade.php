@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Detail Pembayaran</h3>
            <p class="text-muted mb-0">
                Informasi dan verifikasi pembayaran pelanggan.
            </p>
        </div>

        <a href="{{ route('admin.payments.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <div class="row">

        {{-- INFORMASI PEMBAYARAN --}}
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-receipt me-2"></i>
                        Informasi Pembayaran
                    </h5>

                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Nomor Pesanan</th>
                            <td>{{ $payment->order->order_number ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Nama Pelanggan</th>
                            <td>{{ $payment->order->user->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>{{ $payment->order->user->email ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Metode Pembayaran</th>
                            <td>{{ $payment->payment_method }}</td>
                        </tr>

                        <tr>
                            <th>Total Pembayaran</th>
                            <td class="fw-bold text-primary">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Status</th>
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

                        <tr>
                            <th>Tanggal Pembayaran</th>
                            <td>
                                {{ $payment->paid_at ? $payment->paid_at->format('d-m-Y H:i') : '-' }}
                            </td>
                        </tr>
                    </table>

                </div>
            </div>

            {{-- PRODUK PESANAN --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-box-seam me-2"></i>
                        Produk yang Dipesan
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($payment->order->items ?? [] as $item)
                                <tr>
                                    <td>
                                        {{ $item->product->name ?? '-' }}
                                    </td>
                                    <td>
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>
                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        Tidak ada detail produk.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>

        {{-- BUKTI DAN VERIFIKASI --}}
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-image me-2"></i>
                        Bukti Pembayaran
                    </h5>

                    @if($payment->proof_image)

                    <img
                        src="{{ asset('storage/' . $payment->proof_image) }}"
                        class="img-fluid rounded border mb-3"
                        alt="Bukti Pembayaran">

                    <a href="{{ asset('storage/' . $payment->proof_image) }}"
                        target="_blank"
                        class="btn btn-outline-primary w-100">
                        <i class="bi bi-zoom-in"></i>
                        Lihat Gambar Penuh
                    </a>

                    @else

                    <div class="text-center py-5 bg-light rounded">
                        <i class="bi bi-image fs-1 text-secondary"></i>
                        <p class="text-muted mt-2 mb-0">
                            Pelanggan belum mengunggah bukti pembayaran.
                        </p>
                    </div>

                    @endif

                </div>
            </div>

            {{-- FORM VERIFIKASI --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-check-circle me-2"></i>
                        Verifikasi Pembayaran
                    </h5>

                    <form action="{{ route('admin.payments.update', $payment->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Status Pembayaran
                            </label>

                            <select name="status" class="form-select" required>

                                <option value="Belum Dibayar"
                                    {{ $payment->status == 'Belum Dibayar' ? 'selected' : '' }}>
                                    Belum Dibayar
                                </option>

                                <option value="Menunggu Verifikasi"
                                    {{ $payment->status == 'Menunggu Verifikasi' ? 'selected' : '' }}>
                                    Menunggu Verifikasi
                                </option>

                                <option value="Dibayar"
                                    {{ $payment->status == 'Dibayar' ? 'selected' : '' }}>
                                    Dibayar
                                </option>

                                <option value="Ditolak"
                                    {{ $payment->status == 'Ditolak' ? 'selected' : '' }}>
                                    Ditolak
                                </option>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Catatan Admin
                            </label>

                            <textarea name="notes"
                                class="form-control"
                                rows="4"
                                placeholder="Masukkan catatan pembayaran...">{{ old('notes', $payment->notes) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-save me-1"></i>
                            Simpan Verifikasi
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection