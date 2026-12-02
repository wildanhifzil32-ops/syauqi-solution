@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Riwayat Pesanan</h3>
        <p class="text-muted">
            Lihat semua transaksi dan perkembangan pesanan Anda.
        </p>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @if($orders->isEmpty())

            <div class="text-center py-5">
                <i class="bi bi-receipt display-1 text-secondary"></i>

                <h5 class="mt-3 fw-bold">
                    Belum Ada Pesanan
                </h5>

                <p class="text-muted">
                    Anda belum melakukan transaksi.
                </p>

                <a href="{{ route('pelanggan.catalog') }}"
                    class="btn btn-primary">
                    <i class="bi bi-bag"></i>
                    Mulai Belanja
                </a>
            </div>

            @else

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nomor Pesanan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($orders as $index => $order)
                        <tr>
                            <td>
                                {{ $orders->firstItem() + $index }}
                            </td>

                            <td class="fw-bold">
                                {{ $order->order_number }}
                            </td>

                            <td>
                                {{ $order->created_at->format('d-m-Y H:i') }}
                            </td>

                            <td class="fw-bold">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>

                            <td>
                                @php
                                $statusClass = match($order->status) {
                                'Menunggu' => 'warning',
                                'Diproses' => 'info',
                                'Dikirim' => 'primary',
                                'Selesai' => 'success',
                                'Dibatalkan' => 'danger',
                                default => 'secondary',
                                };
                                @endphp

                                <span class="badge bg-{{ $statusClass }}">
                                    {{ $order->status }}
                                </span>
                            </td>

                            <td>
                                {{-- TOMBOL DETAIL --}}
                                <a href="{{ route('pelanggan.orders.show', $order->id) }}"
                                    class="btn btn-sm btn-primary mb-1">
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>

                                {{-- TOMBOL PEMBAYARAN --}}
                                <a href="{{ route('pelanggan.payments.show', $order->id) }}"
                                    class="btn btn-sm btn-success mb-1">
                                    <i class="bi bi-credit-card"></i>
                                    Bayar Sekarang
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $orders->links() }}
            </div>

            @endif

        </div>
    </div>

</div>

@endsection