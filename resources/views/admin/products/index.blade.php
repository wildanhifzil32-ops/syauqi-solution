@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Data Produk</h3>
            <p class="text-muted mb-0">
                Kelola seluruh produk Syauqi Solution.
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Produk
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Validasi --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Tabel Produk --}}
    <div class="card stat-card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Foto</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Ukuran</th>
                            <th>Kondisi</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)

                        @php
                        $imageUrl = null;

                        if ($product->image) {
                        $imageUrl = \Illuminate\Support\Str::startsWith(
                        $product->image,
                        ['http://', 'https://']
                        )
                        ? $product->image
                        : asset('storage/' . $product->image);
                        }
                        @endphp

                        <tr>
                            {{-- Nomor --}}
                            <td class="text-center">
                                {{ $products->firstItem() + $loop->index }}
                            </td>

                            {{-- Foto Produk --}}
                            <td class="text-center">
                                @if($imageUrl)
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $product->name }}"
                                    width="65"
                                    height="65"
                                    loading="lazy"
                                    style="object-fit: cover; border-radius: 8px; border: 1px solid #dee2e6;"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                <div
                                    class="bg-light text-muted align-items-center justify-content-center"
                                    style="display:none; width:65px; height:65px; border-radius:8px;">
                                    <i class="bi bi-image fs-4"></i>
                                </div>
                                @else
                                <div
                                    class="bg-light text-muted d-flex align-items-center justify-content-center mx-auto"
                                    style="width:65px; height:65px; border-radius:8px;">
                                    <i class="bi bi-image fs-4"></i>
                                </div>
                                <small class="text-muted">Tidak ada foto</small>
                                @endif
                            </td>

                            {{-- Nama Produk --}}
                            <td>
                                <strong>{{ $product->name }}</strong>
                            </td>

                            {{-- Kategori --}}
                            <td>
                                {{ $product->category->name ?? '-' }}
                            </td>

                            {{-- Harga --}}
                            <td>
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </td>

                            {{-- Stok --}}
                            <td class="text-center">
                                {{ $product->stock }}
                            </td>

                            {{-- Ukuran --}}
                            <td class="text-center">
                                {{ $product->size ?? '-' }}
                            </td>

                            {{-- Kondisi --}}
                            <td>
                                {{ $product->condition ?? '-' }}
                            </td>

                            {{-- Status --}}
                            <td class="text-center">
                                @if($product->is_active)
                                <span class="badge bg-success">
                                    Aktif
                                </span>
                                @else
                                <span class="badge bg-secondary">
                                    Nonaktif
                                </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="text-center">
                                <div class="d-flex flex-column gap-1">

                                    <a
                                        href="{{ route('admin.products.edit', $product->id) }}"
                                        class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.products.destroy', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm w-100">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada data produk.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <small class="text-muted">
                    Menampilkan {{ $products->firstItem() ?? 0 }}
                    sampai {{ $products->lastItem() ?? 0 }}
                    dari {{ $products->total() }} produk.
                </small>

                {{ $products->links() }}
            </div>

        </div>
    </div>

</div>

@endsection