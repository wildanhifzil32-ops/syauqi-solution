@extends('layouts.app')

@section('content')

<div class="container-fluid py-3">

    <div class="mb-4">
        <h3 class="fw-bold">Keamanan Akun</h3>
        <p class="text-muted">
            Perbarui password untuk menjaga keamanan akun Anda.
        </p>
    </div>

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <div class="text-center mb-4">

                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width:75px;height:75px;font-size:30px;">
                            <i class="bi bi-shield-lock"></i>
                        </div>

                        <h5 class="fw-bold">
                            Ubah Password
                        </h5>

                        <p class="text-muted small">
                            Gunakan minimal 8 karakter untuk password baru.
                        </p>

                    </div>

                    <form action="{{ route('profile.password.update') }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password Saat Ini
                            </label>
                            <input type="password"
                                name="current_password"
                                class="form-control"
                                placeholder="Masukkan password saat ini"
                                required>
                            @error('current_password')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password Baru
                            </label>
                            <input type="password"
                                name="password"
                                class="form-control"
                                placeholder="Minimal 8 karakter"
                                required>
                            @error('password')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Konfirmasi Password Baru
                            </label>
                            <input type="password"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password baru"
                                required>
                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('profile.edit') }}"
                                class="btn btn-light border">
                                <i class="bi bi-arrow-left me-1"></i>
                                Kembali
                            </a>

                            <button type="submit"
                                class="btn btn-primary">
                                <i class="bi bi-shield-check me-1"></i>
                                Perbarui Password
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection