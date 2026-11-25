@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">Edit Produk</h3>

    <div class="card stat-card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.products.update', $product->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $product->name) }}" required>
                    @error('name')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control"
                        rows="3">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control"
                            min="0" step="0.01"
                            value="{{ old('price', $product->price) }}" required>
                        @error('price')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" class="form-control"
                            min="0"
                            value="{{ old('stock', $product->stock) }}" required>
                        @error('stock')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ukuran</label>
                        <input type="text" name="size" class="form-control"
                            value="{{ old('size', $product->size) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi</label>
                        <select name="condition" class="form-select" required>
                            <option value="Baru" {{ old('condition', $product->condition) == 'Baru' ? 'selected' : '' }}>Baru</option>
                            <option value="Bekas" {{ old('condition', $product->condition) == 'Bekas' ? 'selected' : '' }}>Bekas</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Produk Saat Ini</label>
                    <br>

                    @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}"
                        width="130"
                        class="rounded mb-2">
                    @else
                    <p class="text-muted">Belum ada foto produk.</p>
                    @endif

                    <input type="file" name="image" class="form-control"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>

                    @error('image')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Status Produk</label>
                    <select name="is_active" class="form-select" required>
                        <option value="1" {{ old('is_active', (string)(int)$product->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active', (string)(int)$product->is_active) == '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update Produk
                </button>

                <a href="{{ route('admin.products.index') }}"
                    class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

@endsection