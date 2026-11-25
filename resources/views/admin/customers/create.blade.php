@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Tambah Pelanggan</h3>
        <p class="text-muted">Masukkan informasi pelanggan baru.</p>
    </div>

    <div class="card stat-card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.customers.store') }}" method="POST">

                @csrf

                <h5 class="fw-bold mb-3">Informasi Akun</h5>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        required>

                    @error('name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        required>

                    @error('email')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password"
                            name="password"
                            class="form-control"
                            required>

                        @error('password')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password"
                            name="password_confirmation"
                            class="form-control"
                            required>
                    </div>

                </div>

                <hr>

                <h5 class="fw-bold mb-3">Informasi Kontak</h5>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        maxlength="20">
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="address"
                        class="form-control"
                        rows="3">{{ old('address') }}</textarea>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kota</label>
                        <input type="text"
                            name="city"
                            class="form-control"
                            value="{{ old('city') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Pos</label>
                        <input type="text"
                            name="postal_code"
                            class="form-control"
                            value="{{ old('postal_code') }}"
                            maxlength="10">
                    </div>

                </div>

                <div class="mt-3">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Pelanggan
                    </button>

                    <a href="{{ route('admin.customers.index') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection