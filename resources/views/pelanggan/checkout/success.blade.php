@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-5">

                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 70px;"></i>
                    </div>

                    <h2 class="fw-bold text-success">Pesanan Berhasil Dibuat!</h2>
                    <p class="text-muted">
                        Terima kasih telah berbelanja di Syauqi Solution.
                    </p>

                    <hr>

                    <div class="text-start">
                        <h5 class="fw-bold mb-3">Detail Pesanan</h5>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Nomor Pesanan</span>
                            <strong>{{ $order->order_number }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Status</span>
                            <span class="badge bg-warning text-dark">
                                {{ $order->status }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Metode Pengiriman</span>
                            <strong>{{ $order->shipping_method }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Kota</span>
                            <strong>{{ $order->city }}</strong>
                        </div>

                        <div class="mb-3">
                            <span class="text-muted">Alamat Pengiriman</span>
                            <p class="fw-semibold mb-0">{{ $order->shipping_address }}</p>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Total Pembayaran</span>
                            <strong class="text-success fs-5">
                                Rp{{ number_format($order->total_price, 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-primary">
                            Kembali ke Dashboard
                        </a>

                        <a href="{{ route('pelanggan.catalog') }}" class="btn btn-outline-primary">
                            Belanja Lagi
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection