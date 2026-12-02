@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Pesanan</h3>
            <p class="text-muted mb-0">Informasi lengkap pesanan pelanggan.</p>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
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

        <div class="col-lg-7">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">
                    Informasi Pesanan
                </div>

                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th width="35%">Nomor Pesanan</th>
                            <td>{{ $order->order_number }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Pesanan</th>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>{{ $order->status }}</td>
                        </tr>
                        <tr>
                            <th>Metode Pengiriman</th>
                            <td>{{ $order->shipping_method ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">
                    Produk yang Dipesan
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($order->items as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->product_name }}</td>
                                    <td>
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Tidak ada produk dalam pesanan.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-lg-5">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">
                    Informasi Pelanggan
                </div>

                <div class="card-body">
                    <p class="mb-2">
                        <strong>Nama:</strong>
                        {{ $order->user->name ?? '-' }}
                    </p>

                    <p class="mb-0">
                        <strong>Email:</strong>
                        {{ $order->user->email ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">
                    Alamat Pengiriman
                </div>

                <div class="card-body">
                    <p>{{ $order->shipping_address }}</p>
                    <p class="mb-1">
                        <strong>Kota:</strong> {{ $order->city }}
                    </p>
                    <p class="mb-0">
                        <strong>Kode Pos:</strong> {{ $order->postal_code }}
                    </p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">
                    Ringkasan Pembayaran
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Ongkos Kirim</span>
                        <strong>
                            Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                        </strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">Total Pembayaran</span>
                        <strong class="text-primary">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>
            </div>

            {{-- KELOLA PENGIRIMAN --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-truck"></i> Informasi Pengiriman
                </div>

                <div class="card-body">

                    @if($order->shipment)

                    <div class="alert alert-success">
                        Pengiriman untuk pesanan ini sudah dibuat.
                    </div>

                    <a href="{{ route('admin.shipments.show', $order->shipment->id) }}"
                        class="btn btn-primary w-100">
                        <i class="bi bi-eye"></i> Lihat Detail Pengiriman
                    </a>

                    @elseif($order->payment && $order->payment->status === 'Dibayar')

                    <p class="text-muted">
                        Pembayaran sudah dikonfirmasi.
                        Silakan buat data pengiriman.
                    </p>

                    <form action="{{ route('admin.shipments.store', ['order' => $order->id]) }}" method="POST">
                        @csrf

                        <input type="hidden" name="order_id"
                            value="{{ $order->id }}">

                        <div class="mb-3">
                            <label class="form-label">Kurir</label>
                            <select name="courier" class="form-select" required>
                                <option value="">Pilih Kurir</option>
                                <option value="JNE">JNE</option>
                                <option value="J&T Express">J&T Express</option>
                                <option value="SiCepat">SiCepat</option>
                                <option value="Pos Indonesia">Pos Indonesia</option>
                                <option value="Anteraja">Anteraja</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Resi</label>
                            <input type="text"
                                name="tracking_number"
                                class="form-control"
                                placeholder="Masukkan nomor resi">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status Pengiriman</label>
                            <select name="status" class="form-select" required>
                                <option value="Menunggu Pengiriman">
                                    Menunggu Pengiriman
                                </option>
                                <option value="Dikirim">Dikirim</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="notes"
                                class="form-control"
                                rows="3"
                                placeholder="Catatan pengiriman (opsional)"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-truck"></i>
                            Buat Pengiriman
                        </button>
                    </form>

                    @else

                    <div class="alert alert-warning mb-0">
                        Pesanan belum memiliki pembayaran yang dikonfirmasi.
                    </div>

                    @endif

                </div>
            </div>


            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">
                    Ubah Status Pesanan
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.orders.update', $order->id) }}"
                        method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="status" class="form-label">
                                Status Pesanan
                            </label>

                            <select name="status" id="status" class="form-select" required>
                                @foreach(['Menunggu', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $status)
                                <option value="{{ $status }}"
                                    {{ $order->status === $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                                @endforeach
                            </select>

                            @error('status')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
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