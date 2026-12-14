@extends('layouts.storefront')

@section('title', 'Beranda - Syauqi Solution')

@section('content')

<div class="container-fluid py-4">

    <!-- HEADER TOKO -->
    <div class="p-5 rounded-4 mb-5 text-white"
        style="background:linear-gradient(120deg,#212529,#495057);">

        <h1 class="fw-bold">SYAUQI SOLUTION</h1>

        <h4>Temukan Fashion Favoritmu!</h4>

        <p class="mb-4">
            Belanja pakaian berkualitas dengan harga terbaik.
        </p>

        <a href="#produk" class="btn btn-light">
            Mulai Belanja
        </a>

        <a href="{{ route('login') }}"
            class="btn btn-primary ms-2">
            Login
        </a>

        <a href="{{ route('register') }}"
            class="btn btn-outline-light ms-2">
            Daftar
        </a>
    </div>

    <!-- DAFTAR PRODUK -->
    <div id="produk">

        <div class="d-flex justify-content-between mb-4">
            <div>
                <h3 class="fw-bold">Produk Terbaru</h3>
                <p class="text-muted">
                    Pilihan produk terbaik Syauqi Solution.
                </p>
            </div>
        </div>

        <div class="row g-4">

            @forelse($products as $product)

            <div class="col-md-4 col-lg-3">

                <div class="card h-100 shadow-sm border-0">

                    @if($product->image)

                    <img src="{{ asset('storage/'.$product->image) }}"
                        class="card-img-top"
                        style="height:220px;object-fit:cover;"
                        alt="{{ $product->name }}">

                    @else

                    <div class="bg-light d-flex justify-content-center align-items-center"
                        style="height:220px;">
                        <i class="bi bi-image fs-1"></i>
                    </div>

                    @endif

                    <div class="card-body">

                        <span class="badge bg-primary">
                            {{ $product->category->name ?? 'Umum' }}
                        </span>

                        <h5 class="fw-bold mt-2">
                            {{ $product->name }}
                        </h5>

                        <p class="text-muted small">
                            {{ Str::limit($product->description, 70) }}
                        </p>

                        <h5 class="text-primary fw-bold">
                            Rp {{ number_format($product->price,0,',','.') }}
                        </h5>

                        <p class="small text-muted">
                            Stok: {{ $product->stock }}
                        </p>

                        <form action="{{ route('guest.cart.store') }}" method="POST">

                            @csrf

                            <input type="hidden" name="product_id"
                                value="{{ $product->id }}">

                            <input type="hidden" name="quantity" value="1">

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-cart-plus"></i>
                                Tambah ke Keranjang
                            </button>

                        </form>

                    </div>

                </div>

            </div>

            @empty

            <div class="col-12">
                <div class="alert alert-warning">
                    Belum ada produk tersedia.
                </div>
            </div>

            @endforelse

        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>

    </div>

</div>

@endsection