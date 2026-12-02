@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Detail Pengiriman</h3>
            <p class="text-muted mb-0">Informasi pengiriman pesanan pelanggan</p>
        </div>
        <a href="{{ route('admin.shipments.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <strong>Informasi Pengiriman</strong>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="30%">Nomor Pesanan</th>
                    <td>{{ $shipment->order->order_number ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Pelanggan</th>
                    <td>{{ $shipment->order->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kurir</th>
                    <td>{{ $shipment->courier }}</td>
                </tr>
                <tr>
                    <th>Nomor Resi</th>
                    <td>{{ $shipment->tracking_number ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ $shipment->status }}</td>
                </tr>
                <tr>
                    <th>Tanggal Dikirim</th>
                    <td>{{ $shipment->shipped_at ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal Diterima</th>
                    <td>{{ $shipment->delivered_at ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Catatan</th>
                    <td>{{ $shipment->notes ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection