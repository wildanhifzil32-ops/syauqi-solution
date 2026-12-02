@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Data Pengiriman</h3>
            <p class="text-muted">Kelola pengiriman pesanan pelanggan.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nomor Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Kurir</th>
                            <th>Nomor Resi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($shipments as $shipment)

                        <tr>
                            <td>{{ $shipments->firstItem() + $loop->index }}</td>

                            <td class="fw-bold">
                                {{ $shipment->order->order_number ?? '-' }}
                            </td>

                            <td>
                                {{ $shipment->order->user->name ?? '-' }}
                            </td>

                            <td>{{ $shipment->courier }}</td>

                            <td>{{ $shipment->tracking_number ?? '-' }}</td>

                            <td>
                                @php
                                $colors = [
                                'Menunggu Pengiriman' => 'warning',
                                'Dikirim' => 'primary',
                                'Dalam Perjalanan' => 'info',
                                'Diterima' => 'success',
                                ];
                                @endphp

                                <span class="badge bg-{{ $colors[$shipment->status] ?? 'secondary' }}">
                                    {{ $shipment->status }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.shipments.show', $shipment->id) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada data pengiriman.
                            </td>
                        </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $shipments->links() }}

        </div>
    </div>

</div>

@endsection