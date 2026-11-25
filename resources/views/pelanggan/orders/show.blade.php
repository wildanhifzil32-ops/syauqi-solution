@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Detail Pesanan</h3>
            <p class="text-muted mb-0">
                Informasi lengkap transaksi Anda.
            </p>
        </div>

        <a href="{{ route('pelanggan.orders.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Informasi Pesanan</h5>

            <div class="row mb-2">
                <div class="col-md-4 text-muted">Nomor Pesanan</div>
                <div class="col-md-8 fw-bold">
                    {{ $order->order_number }}
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-4 text-muted">Tanggal Pesanan</div>
                <div class="col-md-8">
                    {{ $order->created_at->format('d-m-Y H:i') }}
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-4 text-muted">Status</div>
                <div class="col-md-8">
                    <span class="badge bg-warning text-dark">
                        {{ $order->status }}
                    </span>
                </div>
            </div>

            <hr>

            <h6 class="fw-bold">Alamat Pengiriman</h6>

            <p class="mb-1">
                {{ $order->shipping_address }}
            </p>

            <p class="text-muted">
                {{ $order->city }} - {{ $order->postal_code }}
            </p>

            <p>
                Metode Pengiriman:
                <strong>{{ $order->shipping_method }}</strong>
            </p>

        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Produk yang Dipesan</h5>

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>

                            <td>
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>

                            <td>{{ $item->quantity }}</td>

                            <td class="fw-bold">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <hr>

            <div class="d-flex justify-content-between mb-2">
                <span>Biaya Pengiriman</span>
                <strong>
                    Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                </strong>
            </div>

            <div class="d-flex justify-content-between">
                <h5 class="fw-bold">Total Pembayaran</h5>

                <h5 class="fw-bold text-primary">
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </h5>
            </div>

        </div>
    </div>

</div>

@endsection