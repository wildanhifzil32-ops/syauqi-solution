@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Detail Pengiriman</h3>
            <p class="text-muted mb-0">
                Informasi dan pengelolaan pengiriman pesanan pelanggan.
            </p>
        </div>

        <a href="{{ route('admin.shipments.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row g-4">

        <!-- INFORMASI PENGIRIMAN -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white fw-bold py-3">
                    <i class="bi bi-truck"></i> Informasi Pengiriman
                </div>

                <div class="card-body">

                    <table class="table table-bordered align-middle">

                        <tr>
                            <th width="35%">Nomor Pesanan</th>
                            <td>{{ $shipment->order->order_number ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Nama Pelanggan</th>
                            <td>{{ $shipment->order->user->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Kurir</th>
                            <td>{{ $shipment->courier ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Nomor Resi</th>
                            <td>{{ $shipment->tracking_number ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Status</th>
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
                        </tr>

                        <tr>
                            <th>Tanggal Dikirim</th>
                            <td>
                                {{ $shipment->shipped_at
                                    ? $shipment->shipped_at->format('d/m/Y H:i')
                                    : 'Belum dikirim' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Tanggal Diterima</th>
                            <td>
                                {{ $shipment->delivered_at
                                    ? $shipment->delivered_at->format('d/m/Y H:i')
                                    : 'Belum diterima' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Catatan Admin</th>
                            <td>{{ $shipment->notes ?: 'Belum ada catatan' }}</td>
                        </tr>

                    </table>

                </div>
            </div>
        </div>

        <!-- FORM UPDATE PENGIRIMAN -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white fw-bold py-3">
                    <i class="bi bi-pencil-square"></i> Kelola Pengiriman
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.shipments.update', $shipment->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Kurir</label>

                            <input type="text"
                                name="courier"
                                class="form-control"
                                value="{{ old('courier', $shipment->courier) }}"
                                placeholder="Contoh: J&T Express"
                                required>

                            @error('courier')
                            <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Resi</label>

                            <input type="text"
                                name="tracking_number"
                                class="form-control"
                                value="{{ old('tracking_number', $shipment->tracking_number) }}"
                                placeholder="Masukkan nomor resi">

                            @error('tracking_number')
                            <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Pengiriman</label>

                            <select name="status" class="form-select" required>
                                @foreach([
                                'Menunggu Pengiriman',
                                'Dikirim',
                                'Dalam Perjalanan',
                                'Diterima'
                                ] as $status)

                                <option value="{{ $status }}"
                                    {{ old('status', $shipment->status) === $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>

                                @endforeach
                            </select>

                            @error('status')
                            <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan Admin</label>

                            <textarea name="notes"
                                class="form-control"
                                rows="4"
                                placeholder="Contoh: Paket sedang dalam perjalanan menuju alamat pelanggan...">{{ old('notes', $shipment->notes) }}</textarea>

                            @error('notes')
                            <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection