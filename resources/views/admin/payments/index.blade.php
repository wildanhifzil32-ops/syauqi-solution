@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Data Pembayaran</h3>
        <p class="text-muted">Kelola pembayaran seluruh pelanggan.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($payments as $payment)

                        @php
                        $colors = [
                        'Belum Dibayar' => 'warning',
                        'Menunggu Verifikasi' => 'info',
                        'Dibayar' => 'success',
                        'Ditolak' => 'danger',
                        ];

                        $color = $colors[$payment->status] ?? 'secondary';
                        @endphp

                        <tr>
                            <td>{{ $payments->firstItem() + $loop->index }}</td>

                            <td class="fw-semibold">
                                {{ $payment->order->order_number ?? '-' }}
                            </td>

                            <td>
                                {{ $payment->order->user->name ?? '-' }}
                            </td>

                            <td>{{ $payment->payment_method }}</td>

                            <td>
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge bg-{{ $color }}">
                                    {{ $payment->status }}
                                </span>
                            </td>

                            <td>
                                {{ $payment->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                <a href="{{ route('admin.payments.show', $payment->id) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada data pembayaran.
                            </td>
                        </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $payments->links() }}

        </div>
    </div>
</div>
@endsection