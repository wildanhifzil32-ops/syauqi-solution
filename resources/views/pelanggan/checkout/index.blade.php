@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Checkout</h3>
        <p class="text-muted">
            Lengkapi informasi pengiriman untuk menyelesaikan pesanan.
        </p>
    </div>

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <form action="{{ route('pelanggan.checkout.store') }}" method="POST">
        @csrf

        <div class="row">

            <div class="col-lg-7">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">

                        <h5 class="fw-bold mb-4">
                            Informasi Pengiriman
                        </h5>

                        <div class="mb-3">
                            <label class="form-label">Nama Penerima</label>
                            <input
                                type="text"
                                class="form-control"
                                value="{{ Auth::user()->name }}"
                                readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea
                                name="shipping_address"
                                class="form-control"
                                rows="3"
                                required>{{ old('shipping_address', $customer->address ?? '') }}</textarea>
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kota</label>
                                <input
                                    type="text"
                                    name="city"
                                    class="form-control"
                                    value="{{ old('city', $customer->city ?? '') }}"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kode Pos</label>
                                <input
                                    type="text"
                                    name="postal_code"
                                    class="form-control"
                                    maxlength="10"
                                    value="{{ old('postal_code') }}"
                                    required>
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Metode Pengiriman</label>

                            <select
                                name="shipping_method"
                                class="form-select"
                                required>

                                <option value="">Pilih Pengiriman</option>

                                <option value="Reguler"
                                    {{ old('shipping_method') == 'Reguler' ? 'selected' : '' }}>
                                    Reguler
                                </option>

                                <option value="Express"
                                    {{ old('shipping_method') == 'Express' ? 'selected' : '' }}>
                                    Express
                                </option>

                            </select>
                        </div>

                    </div>
                </div>

            </div>

            <div class="col-lg-5">

                <div class="card border-0 shadow-sm">
                    <div class="card-body">

                        <h5 class="fw-bold mb-4">
                            Ringkasan Pesanan
                        </h5>

                        @foreach($cart->items as $item)

                        <div class="d-flex justify-content-between mb-3">

                            <div>
                                <strong>
                                    {{ $item->product->name }}
                                </strong>

                                <div class="text-muted small">
                                    {{ $item->quantity }} x
                                    Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="fw-bold">
                                Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                            </div>

                        </div>

                        @endforeach

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Produk</span>
                            <strong>{{ $cart->items->sum('quantity') }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal</span>
                            <strong>
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Ongkos Kirim</span>
                            <strong>Rp 0</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="fw-bold">Total Pembayaran</h5>

                            <h5 class="fw-bold text-primary">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </h5>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-bag-check"></i>
                            Buat Pesanan
                        </button>

                        <a href="{{ route('pelanggan.cart.index') }}"
                            class="btn btn-outline-secondary w-100 mt-2">
                            Kembali ke Keranjang
                        </a>

                    </div>
                </div>

            </div>

        </div>

    </form>

</div>

@endsection