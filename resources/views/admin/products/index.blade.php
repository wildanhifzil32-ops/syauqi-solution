@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Data Produk</h3>
            <p class="text-muted">Kelola seluruh produk Syauqi Solution.</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Produk
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card stat-card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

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
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td>{{ $products->firstItem() + $loop->index }}</td>

                            <td>
                                @if($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}"
                                    width="65"
                                    height="65"
                                    style="object-fit: cover; border-radius: 8px;">
                                @else
                                <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </td>

                            <td>{{ $product->name }}</td>

                            <td>{{ $product->category->name ?? '-' }}</td>

                            <td>Rp {{ number_format((float)$product->price, 0, ',', '.') }}</td>

                            <td>{{ $product->stock }}</td>

                            <td>{{ $product->size ?? '-' }}</td>

                            <td>{{ $product->condition }}</td>

                            <td>
                                @if($product->is_active)
                                <span class="badge bg-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                    class="btn btn-warning btn-sm mb-1">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form action="{{ route('admin.products.destroy', $product->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>

                                </form>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">
                                Belum ada data produk.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $products->links() }}

        </div>
    </div>

</div>

@endsection