@extends('layouts.storefront')

@section('title', 'Beranda - Syauqi Solution')

@section('content')

@php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
@endphp

<style>
    .store-hero {
        background: linear-gradient(120deg, #171c24, #495563);
        border-radius: 18px;
        padding: 60px 50px;
        color: white;
        overflow: hidden;
    }

    .store-hero h1 {
        font-size: 42px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .store-hero p {
        color: #dee2e6;
        line-height: 1.8;
    }

    .hero-icon {
        font-size: 130px;
        color: rgba(255, 255, 255, .15);
    }

    .section-title {
        font-weight: 800;
        color: #212529;
    }

    .feature-card {
        background: white;
        border: none;
        border-radius: 14px;
        padding: 25px;
        height: 100%;
    }

    .feature-icon {
        font-size: 32px;
        color: #0d6efd;
        margin-bottom: 12px;
    }

    .product-card {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        background: white;
        height: 100%;
        transition: .3s ease;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, .12) !important;
    }

    .product-image,
    .product-placeholder {
        width: 100%;
        height: 250px;
    }

    .product-image {
        object-fit: cover;
        display: block;
        background: #f1f3f5;
    }

    .product-placeholder {
        background: linear-gradient(135deg, #e9ecef, #dee2e6);
        display: flex;
        justify-content: center;
        align-items: center;
        color: #adb5bd;
    }

    .product-placeholder i {
        font-size: 65px;
    }

    .product-name {
        font-size: 17px;
        font-weight: 700;
        min-height: 42px;
        color: #212529;
    }

    .product-price {
        color: #0d6efd;
        font-size: 19px;
        font-weight: 800;
    }

    .product-card .card-body {
        padding: 18px;
    }

    .category-badge {
        font-size: 11px;
        padding: 6px 10px;
    }

    .product-status {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 2;
    }

    .promo-section {
        background: #212529;
        color: white;
        border-radius: 18px;
        padding: 40px;
    }

    @media(max-width:767px) {
        .store-hero {
            padding: 35px 25px;
        }

        .store-hero h1 {
            font-size: 30px;
        }

        .hero-icon {
            display: none;
        }

        .product-image,
        .product-placeholder {
            height: 190px;
        }

        .promo-section {
            padding: 25px;
        }
    }
</style>

<div class="container-fluid py-4">

    <!-- HERO SECTION -->
    <div class="store-hero mb-5 shadow-sm">

        <div class="row align-items-center">

            <div class="col-md-8">

                <span class="badge bg-primary mb-3">
                    WELCOME TO SYAUQI SOLUTION
                </span>

                <h1>SYAUQI SOLUTION</h1>

                <h4 class="mb-3">
                    Temukan Fashion Favoritmu!
                </h4>

                <p class="mb-4">
                    Tampil percaya diri dengan koleksi fashion
                    berkualitas, harga terbaik, dan berbagai
                    pilihan produk menarik untuk gaya sehari-hari.
                </p>

                <a href="#produk" class="btn btn-light px-4 py-2">
                    <i class="bi bi-bag me-2"></i>
                    Mulai Belanja
                </a>

                @guest
                <a href="{{ route('login') }}"
                    class="btn btn-primary px-4 py-2 ms-2">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="btn btn-outline-light px-4 py-2 ms-2">
                    Daftar
                </a>
                @endguest

            </div>

            <div class="col-md-4 text-center">
                <i class="bi bi-bag-heart hero-icon"></i>
            </div>

        </div>
    </div>


    <!-- FITUR TOKO -->
    <div class="row g-3 mb-5">

        <div class="col-md-4">
            <div class="feature-card shadow-sm">
                <i class="bi bi-patch-check feature-icon"></i>
                <h6 class="fw-bold">Produk Berkualitas</h6>
                <p class="text-muted small mb-0">
                    Pilihan fashion dengan kualitas terbaik.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card shadow-sm">
                <i class="bi bi-tags feature-icon"></i>
                <h6 class="fw-bold">Harga Terjangkau</h6>
                <p class="text-muted small mb-0">
                    Dapatkan produk favorit dengan harga bersahabat.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card shadow-sm">
                <i class="bi bi-truck feature-icon"></i>
                <h6 class="fw-bold">Pengiriman Mudah</h6>
                <p class="text-muted small mb-0">
                    Nikmati proses pemesanan yang praktis.
                </p>
            </div>
        </div>

    </div>


    <!-- DAFTAR PRODUK -->
    <div id="produk" class="pt-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

            <div>
                <h3 class="section-title mb-1">
                    Produk Terbaru
                </h3>

                <p class="text-muted mb-0">
                    Temukan koleksi fashion pilihan Syauqi Solution.
                </p>
            </div>

            <span class="badge bg-primary px-3 py-2">
                <i class="bi bi-stars me-1"></i>
                Koleksi Fashion
            </span>

        </div>


        <div class="row g-4">

            @forelse($products as $product)

            @php
            $imageUrl = null;
            $imagePath = $product->image;

            if (!empty($imagePath)) {

            // Jika gambar berasal dari URL internet.
            if (Str::startsWith($imagePath, ['https://', 'http://'])) {
            $imageUrl = $imagePath;
            }

            // Jika gambar berasal dari storage Laravel.
            elseif (Storage::disk('public')->exists($imagePath)) {
            $imageUrl = Storage::disk('public')->url($imagePath);
            }
            }
            @endphp

            <div class="col-6 col-md-4 col-lg-3">

                <div class="card product-card shadow-sm">

                    <!-- FOTO PRODUK -->
                    <div class="position-relative">

                        @if($imageUrl)

                        <img
                            src="{{ $imageUrl }}"
                            class="product-image"
                            alt="{{ $product->name }}"
                            loading="lazy"
                            onerror="
                                        this.style.display='none';
                                        this.nextElementSibling.style.display='flex';
                                    ">

                        <div class="product-placeholder" style="display:none;">
                            <i class="bi bi-image"></i>
                        </div>

                        @else

                        <div class="product-placeholder">
                            <i class="bi bi-image"></i>
                        </div>

                        @endif

                        @if($product->stock > 0)
                        <span class="badge bg-success product-status">
                            Tersedia
                        </span>
                        @else
                        <span class="badge bg-danger product-status">
                            Stok Habis
                        </span>
                        @endif

                    </div>


                    <!-- INFORMASI PRODUK -->
                    <div class="card-body">

                        <span class="badge bg-primary category-badge">
                            {{ $product->category->name ?? 'Umum' }}
                        </span>

                        <h5 class="product-name mt-3 mb-2">
                            {{ $product->name }}
                        </h5>

                        <p class="text-muted small mb-2">
                            {{ Str::limit(
                                    $product->description ?? 'Produk fashion pilihan.',
                                    65
                                ) }}
                        </p>

                        <div class="product-price mb-2">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <span class="text-muted small">
                                <i class="bi bi-box-seam me-1"></i>
                                Stok: {{ $product->stock }}
                            </span>

                            <span class="text-muted small">
                                {{ $product->condition }}
                            </span>

                        </div>


                        <!-- TOMBOL PEMBELIAN -->
                        @if($product->stock > 0)

                        @auth

                        @if(auth()->user()->role === 'pelanggan')

                        <form action="{{ route('pelanggan.cart.store') }}"
                            method="POST">

                            @csrf

                            <input type="hidden"
                                name="product_id"
                                value="{{ $product->id }}">

                            <input type="hidden"
                                name="quantity"
                                value="1">

                            <button type="submit"
                                class="btn btn-primary w-100">

                                <i class="bi bi-cart-plus me-1"></i>
                                Tambah Keranjang

                            </button>

                        </form>

                        @else

                        <a href="{{ route(auth()->user()->role.'.dashboard') }}"
                            class="btn btn-outline-secondary w-100">

                            <i class="bi bi-speedometer2 me-1"></i>
                            Dashboard

                        </a>

                        @endif

                        @else

                        <a href="{{ route('login') }}"
                            class="btn btn-primary w-100">

                            <i class="bi bi-cart-plus me-1"></i>
                            Login untuk Membeli

                        </a>

                        @endauth

                        @else

                        <button class="btn btn-secondary w-100" disabled>
                            <i class="bi bi-x-circle me-1"></i>
                            Stok Habis
                        </button>

                        @endif

                    </div>

                </div>

            </div>

            @empty

            <div class="col-12">

                <div class="text-center bg-white rounded-4 shadow-sm p-5">

                    <i class="bi bi-bag-x display-3 text-secondary"></i>

                    <h5 class="mt-3 fw-bold">
                        Belum Ada Produk
                    </h5>

                    <p class="text-muted mb-0">
                        Produk akan ditampilkan setelah tersedia.
                    </p>

                </div>

            </div>

            @endforelse

        </div>


        <!-- PAGINATION -->
        <div class="d-flex justify-content-center mt-5">
            {{ $products->links() }}
        </div>

    </div>


    <!-- PROMO FOOTER -->
    <div class="promo-section shadow-sm mt-5">

        <div class="row align-items-center">

            <div class="col-md-8">

                <h4 class="fw-bold">
                    Temukan Gaya Terbaikmu!
                </h4>

                <p class="text-white-50 mb-0">
                    Jelajahi berbagai pilihan fashion menarik
                    hanya di Syauqi Solution.
                </p>

            </div>

            <div class="col-md-4 text-md-end mt-3 mt-md-0">

                <a href="#produk" class="btn btn-light px-4">
                    Belanja Sekarang
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>

        </div>

    </div>

</div>

@endsection