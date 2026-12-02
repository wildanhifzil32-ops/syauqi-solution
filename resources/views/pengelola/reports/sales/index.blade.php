@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Laporan Penjualan</h3>
        <p class="text-muted">Ringkasan dan riwayat transaksi penjualan.</p>
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Transaksi</p>
                    <h3 class="fw-bold">{{ $totalTransactions }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pendapatan</p>
                    <h3 class="fw-bold text-success">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Pesanan Menunggu</p>
                    <h3 class="fw-bold text-warning">{{ $waiting }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- STATUS PESANAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Status Pesanan</h5>

            <div class="row text-center g-3">
                <div class="col">
                    <h4>{{ $processing }}</h4>
                    <small class="text-info">Diproses</small>
                </div>

                <div class="col">
                    <h4>{{ $shipping }}</h4>
                    <small class="text-primary">Dikirim</small>
                </div>

                <div class="col">
                    <h4>{{ $completed }}</h4>
                    <small class="text-success">Selesai</small>
                </div>

                <div class="col">
                    <h4>{{ $cancelled }}</h4>
                    <small class="text-danger">Dibatalkan</small>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER TANGGAL --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('pengelola.sales-report.index') }}">
                <div class="row align-items-end g-3">

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ $startDate }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date"
                            name="end_date"
                            class="form-control"
                            value="{{ $endDate }}">
                    </div>

                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Filter
                        </button>

                        <a href="{{ route('pengelola.sales-report.index') }}"
                            class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Riwayat Penjualan</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>{{ $orders->firstItem() + $loop->index }}</td>

                            <td>{{ $order->order_number }}</td>

                            <td>{{ $order->user->name ?? '-' }}</td>

                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>

                            <td>
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>

                            <td>
                                @php
                                $colors = [
                                'Menunggu' => 'warning',
                                'Diproses' => 'info',
                                'Dikirim' => 'primary',
                                'Selesai' => 'success',
                                'Dibatalkan' => 'danger',
                                ];
                                @endphp

                                <span class="badge bg-{{ $colors[$order->status] ?? 'secondary' }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data transaksi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $orders->links() }}
            </div>

        </div>
    </div>

</div>
@endsection