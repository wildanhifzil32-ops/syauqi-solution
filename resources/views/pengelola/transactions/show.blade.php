@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold">Detail Transaksi</h3>
            <p class="text-muted mb-0">
                Nomor Pesanan: {{ $order->order_number }}
            </p>
        </div>

        <a href="{{ route('pengelola.transactions.index') }}"
            class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

    </div>

    {{-- INFORMASI PELANGGAN --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">Informasi Pelanggan</h5>
        </div>

        <div class="card-body">

            <p><strong>Nama:</strong>
                {{ $order->user->name ?? '-' }}
            </p>

            <p><strong>Email:</strong>
                {{ $order->user->email ?? '-' }}
            </p>

            <p><strong>Alamat:</strong>
                {{ $order->shipping_address }}
            </p>

            <p><strong>Kota:</strong>
                {{ $order->city }}
            </p>

            <p><strong>Kode Pos:</strong>
                {{ $order->postal_code }}
            </p>

        </div>

    </div>

    {{-- PRODUK TRANSAKSI --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">Produk yang Dibeli</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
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

                            <td>
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="text-end">

                <p>
                    Biaya Pengiriman:
                    <strong>
                        Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                    </strong>
                </p>

                <h5 class="fw-bold">
                    Total:
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </h5>

            </div>

        </div>

    </div>

    {{-- STATUS --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <h5 class="fw-bold">Status Pesanan</h5>

            <span class="badge bg-primary fs-6">
                {{ $order->status }}
            </span>

            <p class="text-muted mt-3 mb-0">
                Informasi status transaksi hanya dapat dilihat oleh Pengelola.
            </p>

        </div>

    </div>

</div>

@endsection