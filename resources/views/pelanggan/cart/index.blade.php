@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- JUDUL HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">
                <i class="bi bi-cart3 me-2"></i>
                Keranjang Belanja
            </h3>
            <p class="text-muted mb-0">
                Periksa kembali produk yang ingin Anda beli.
            </p>
        </div>

        <a href="{{ route('pelanggan.catalog') }}"
            class="btn btn-outline-primary">
            <i class="bi bi-bag me-1"></i>
            Lanjut Belanja
        </a>
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}

        <button type="button" class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            {{-- JIKA KERANJANG KOSONG --}}
            @if($cart->items->isEmpty())

            <div class="text-center py-5">

                <i class="bi bi-cart-x display-1 text-secondary"></i>

                <h5 class="mt-3 fw-bold">
                    Keranjang Belanja Kosong
                </h5>

                <p class="text-muted">
                    Anda belum memiliki produk di keranjang.
                </p>

                <a href="{{ route('pelanggan.catalog') }}"
                    class="btn btn-primary mt-2">
                    <i class="bi bi-bag me-1"></i>
                    Mulai Belanja
                </a>

            </div>

            @else

            {{-- TABEL KERANJANG --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th width="160">Jumlah</th>
                            <th>Subtotal</th>
                            <th width="80">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($cart->items as $item)

                        <tr>

                            {{-- INFORMASI PRODUK --}}
                            <td>
                                <div class="d-flex align-items-center gap-3">

                                    @if($item->product->image)

                                    <img
                                        src="{{ asset('storage/'.$item->product->image) }}"
                                        width="65"
                                        height="65"
                                        class="rounded"
                                        style="object-fit: cover;">

                                    @else

                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                        style="width:65px;height:65px;">
                                        <i class="bi bi-image fs-3 text-secondary"></i>
                                    </div>

                                    @endif

                                    <div>
                                        <strong>
                                            {{ $item->product->name }}
                                        </strong>

                                        <div class="small text-muted">
                                            Kategori:
                                            {{ $item->product->category->name ?? '-' }}
                                        </div>

                                        <div class="small text-muted">
                                            Stok tersedia:
                                            {{ $item->product->stock }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            {{-- HARGA --}}
                            <td>
                                Rp {{ number_format($item->product->price, 0, ',', '.') }}
                            </td>

                            {{-- UPDATE JUMLAH --}}
                            <td>

                                <form
                                    action="{{ route('pelanggan.cart.update', $item->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('PUT')

                                    <input
                                        type="number"
                                        name="quantity"
                                        value="{{ $item->quantity }}"
                                        min="1"
                                        max="{{ $item->product->stock }}"
                                        class="form-control mb-2"
                                        required>

                                    <button type="submit"
                                        class="btn btn-sm btn-primary w-100">
                                        <i class="bi bi-arrow-repeat"></i>
                                        Perbarui
                                    </button>

                                </form>

                            </td>

                            {{-- SUBTOTAL --}}
                            <td class="fw-bold">
                                Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                            </td>

                            {{-- HAPUS PRODUK --}}
                            <td>

                                <form
                                    action="{{ route('pelanggan.cart.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus produk ini dari keranjang?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- RINGKASAN BELANJA --}}
            <div class="row justify-content-end mt-4">

                <div class="col-md-5 col-lg-4">

                    <div class="card bg-light border-0">

                        <div class="card-body">

                            <h5 class="fw-bold mb-4">
                                Ringkasan Belanja
                            </h5>

                            <div class="d-flex justify-content-between mb-3">
                                <span>Total Jenis Produk</span>

                                <strong>
                                    {{ $cart->items->count() }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span>Total Barang</span>

                                <strong>
                                    {{ $cart->items->sum('quantity') }}
                                </strong>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="fw-bold">
                                    Total Belanja
                                </span>

                                <h5 class="text-primary fw-bold mb-0">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </h5>
                            </div>

                            <a href="{{ route('pelanggan.catalog') }}"
                                class="btn btn-outline-secondary w-100 mb-2">
                                <i class="bi bi-arrow-left me-1"></i>
                                Lanjut Belanja
                            </a>

                            <button type="button"
                                class="btn btn-success w-100"
                                disabled>
                                <i class="bi bi-credit-card me-1"></i>
                                Checkout (Segera Hadir)
                            </button>

                            <small class="text-muted d-block text-center mt-2">
                                Fitur checkout akan diaktifkan pada tahap berikutnya.
                            </small>

                        </div>

                    </div>

                </div>

            </div>

            @endif

        </div>
    </div>

</div>

@endsection