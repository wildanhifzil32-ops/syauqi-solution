@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Data Transaksi</h3>
        <p class="text-muted">
            Daftar seluruh transaksi penjualan Syauqi Solution.
        </p>
    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('pengelola.transactions.index') }}"
                method="GET">

                <div class="row g-2">

                    <div class="col-md-6">
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nomor pesanan atau pelanggan..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            @foreach(['Menunggu', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $status)
                            <option value="{{ $status }}"
                                {{ request('status') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-search"></i> Filter
                        </button>

                        <a href="{{ route('pengelola.transactions.index') }}"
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

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-receipt me-2"></i>
                Daftar Transaksi
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($transactions as $transaction)

                        @php
                        $statusClass = [
                        'Menunggu' => 'warning',
                        'Diproses' => 'info',
                        'Dikirim' => 'primary',
                        'Selesai' => 'success',
                        'Dibatalkan' => 'danger',
                        ][$transaction->status] ?? 'secondary';
                        @endphp

                        <tr>

                            <td>
                                {{ $transactions->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $transaction->order_number }}
                            </td>

                            <td>
                                {{ $transaction->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ $transaction->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge bg-{{ $statusClass }}">
                                    {{ $transaction->status }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('pengelola.transactions.show', $transaction->id) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="7"
                                class="text-center text-muted py-4">
                                Belum ada transaksi.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $transactions->links() }}
            </div>

        </div>
    </div>

</div>

@endsection