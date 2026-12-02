@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Data Produk</h3>
        <p class="text-muted">
            Lihat seluruh data produk Syauqi Solution.
        </p>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    {{-- PENCARIAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('pengelola.products.index') }}"
                method="GET">

                <div class="input-group">
                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama produk atau kategori..."
                        value="{{ request('search') }}">

                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('pengelola.products.index') }}"
                        class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </form>

        </div>
    </div>

    {{-- TABEL PRODUK --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Daftar Produk</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Ukuran</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $product)

                        <tr>
                            <td>
                                {{ $products->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}"
                                    width="65"
                                    height="65"
                                    style="object-fit: cover; border-radius: 6px;">
                                @else
                                <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </td>

                            <td class="fw-semibold">
                                {{ $product->name }}
                            </td>

                            <td>
                                {{ $product->category->name ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <td>{{ $product->stock }}</td>

                            <td>{{ $product->size ?? '-' }}</td>

                            <td>{{ $product->condition }}</td>

                            <td>
                                @if($product->is_active)
                                <span class="badge bg-success">
                                    Aktif
                                </span>
                                @else
                                <span class="badge bg-danger">
                                    Nonaktif
                                </span>
                                @endif
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="9"
                                class="text-center text-muted py-4">
                                Data produk belum tersedia.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $products->links() }}
            </div>

        </div>
    </div>

</div>

@endsection