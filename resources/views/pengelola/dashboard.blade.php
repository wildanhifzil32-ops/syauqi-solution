@extends('layouts.app')

@section('content')

<h3 class="fw-bold">Dashboard Pengelola</h3>
<p class="text-muted">
    Ringkasan perkembangan usaha Syauqi Solution.
</p>

<div class="row g-3">

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total Pendapatan</h6>
            <h2 class="text-primary">
                Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
            </h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total Transaksi</h6>
            <h2>{{ $totalTransaksi }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Produk Terjual</h6>
            <h2>{{ $produkTerjual }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Produk Terdaftar</h6>
            <h2>{{ $totalProduk }}</h2>
        </div>
    </div>

</div>

<div class="card shadow-sm p-3 mt-4">

    <h5>Laporan Penjualan</h5>

    <div class="table-responsive">

        <table class="table table-bordered mt-3">

            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Jumlah Terjual</th>
                    <th>Total Penjualan</th>
                </tr>
            </thead>

            <tbody>

                @forelse($laporanPenjualan as $laporan)

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $laporan->product_name }}</td>

                    <td>{{ $laporan->jumlah_terjual }}</td>

                    <td>
                        Rp{{ number_format($laporan->total_penjualan, 0, ',', '.') }}
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="4" class="text-center">
                        Belum ada data penjualan.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection 