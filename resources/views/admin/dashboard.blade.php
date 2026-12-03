@extends('layouts.app')

@section('content')

<h3 class="fw-bold">Dashboard Admin</h3>
<p class="text-muted">
    Selamat datang di panel admin Syauqi Solution.
</p>


<div class="row g-3">

    <!-- Total Produk -->
    <div class="col-md">
        <div class="card stat-card shadow-sm p-3 h-100">
            <h6>Total Produk</h6>
            <h2>{{ $totalProduk }}</h2>
            <small class="text-muted">Produk terdaftar</small>
        </div>
    </div>

    <!-- Total Pesanan -->
    <div class="col-md">
        <div class="card stat-card shadow-sm p-3 h-100">
            <h6>Total Pesanan</h6>
            <h2>{{ $totalPesanan }}</h2>
            <small class="text-muted">Pesanan masuk</small>
        </div>
    </div>

    <!-- Total Pelanggan -->
    <div class="col-md">
        <div class="card stat-card shadow-sm p-3 h-100">
            <h6>Total Pelanggan</h6>
            <h2>{{ $totalPelanggan }}</h2>
            <small class="text-muted">Pelanggan terdaftar</small>
        </div>
    </div>

    <!-- Pembayaran Selesai -->
    <div class="col-md">
        <div class="card stat-card shadow-sm p-3 h-100">
            <h6>Pembayaran Selesai</h6>
            <h2 class="text-success">{{ $pembayaranSelesai }}</h2>
            <small class="text-muted">Sudah dibayar</small>
        </div>
    </div>

    <!-- Pembayaran Belum Selesai -->
    <div class="col-md">
        <div class="card stat-card shadow-sm p-3 h-100">
            <h6>Pembayaran Belum Selesai</h6>
            <h2 class="text-danger">{{ $pembayaranBelumSelesai }}</h2>
            <small class="text-muted">Belum dibayar atau ditolak</small>
        </div>
    </div>

</div>


<div class="card shadow-sm mt-4 p-3">
    <h5>Pesanan Terbaru</h5>

    <div class="table-responsive">
        <table class="table table-bordered mt-3">

            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pesananTerbaru as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $order->user->name ?? '-' }}</td>

                    <td>
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>

                    <td>
                        <span class="badge bg-primary">
                            {{ $order->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">
                        Belum ada data pesanan.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection