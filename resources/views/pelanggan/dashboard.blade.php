@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Katalog Produk</h3>
            <p class="text-muted">
                Temukan pakaian favorit Anda di Syauqi Solution.
            </p>
        </div>

        <a href="{{ route('pelanggan.cart.index') }}"
            class="btn btn-primary">
            <i class="bi bi-cart3"></i>
            Keranjang
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <div class="row g-4">

        @forelse($products as $product)

        <div class="col-md-4 col-lg-3">

            <div class="card h-100 shadow-sm border-0">

                @if($product->image)
                <img
                    src="{{ asset('storage/'.$product->image) }}"
                    class="card-img-top"
                    style="height:220px; object-fit:cover;"
                    alt="{{ $product->name }}">
                @else
                <div class="bg-light d-flex align-items-center justify-content-center"
                    style="height:220px;">
                    <i class="bi bi-image fs-1 text-secondary"></i>
                </div>
                @endif

                <div class="card-body">

                    <span class="badge bg-primary mb-2">
                        {{ $product->category->name ?? 'Umum' }}
                    </span>

                    <h5 class="card-title fw-bold">
                        {{ $product->name }}
                    </h5>

                    <p class="text-muted small">
                        {{ Str::limit($product->description, 70) }}
                    </p>

                    <h5 class="text-primary fw-bold">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </h5>

                    <p class="small text-muted mb-3">
                        Stok: {{ $product->stock }}
                    </p>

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

                            <i class="bi bi-cart-plus"></i>
                            Tambah ke Keranjang

                        </button>

                    </form>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">
            <div class="alert alert-warning text-center">
                Belum ada produk tersedia.
            </div>
        </div>

        @endforelse

    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>

</div>

@endsection