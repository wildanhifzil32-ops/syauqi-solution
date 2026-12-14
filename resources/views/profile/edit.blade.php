@extends('layouts.app')

@section('content')

<div class="container-fluid py-3">

    <div class="mb-4">
        <h3 class="fw-bold">Profil Saya</h3>
        <p class="text-muted">
            Kelola informasi akun dan data pribadi Anda.
        </p>
    </div>

    <div class="row g-4">

        <!-- KARTU PROFIL -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center p-4">

                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                        style="width:100px;height:100px;font-size:38px;">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <h5 class="fw-bold mb-1">
                        {{ $user->name }}
                    </h5>

                    <p class="text-muted small mb-3">
                        {{ $user->email }}
                    </p>

                    <span class="badge bg-primary px-3 py-2">
                        {{ ucfirst($user->role) }}
                    </span>

                    <hr>

                    <div class="text-start small">
                        <p>
                            <i class="bi bi-envelope text-primary me-2"></i>
                            {{ $user->email }}
                        </p>

                        <p>
                            <i class="bi bi-calendar3 text-primary me-2"></i>
                            Bergabung {{ $user->created_at->format('d M Y') }}
                        </p>
                    </div>

                    <a href="{{ route('profile.password') }}"
                        class="btn btn-outline-primary w-100 mt-2">
                        <i class="bi bi-shield-lock me-2"></i>
                        Ubah Password
                    </a>

                </div>
            </div>
        </div>

        <!-- FORM PROFIL -->
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-person-gear text-primary me-2"></i>
                        Informasi Akun
                    </h5>
                    <p class="text-muted small mb-0">
                        Perbarui informasi akun Anda.
                    </p>
                </div>

                <div class="card-body px-4 pb-4">

                    <form action="{{ route('profile.update') }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Lengkap
                            </label>
                            <input type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $user->name) }}"
                                required>
                            @error('name')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Email
                            </label>
                            <input type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email', $user->email) }}"
                                required>
                            @error('email')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        @if($user->role === 'pelanggan')

                        <hr class="my-4">

                        <h6 class="fw-bold mb-3">
                            Informasi Kontak dan Alamat
                        </h6>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nomor Telepon
                            </label>
                            <input type="text"
                                name="phone"
                                class="form-control"
                                value="{{ old('phone', $customer?->phone) }}"
                                placeholder="Contoh: 081234567890">
                            @error('phone')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Alamat Lengkap
                            </label>
                            <textarea name="address"
                                class="form-control"
                                rows="3"
                                placeholder="Masukkan alamat lengkap">{{ old('address', $customer?->address) }}</textarea>
                            @error('address')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label class="form-label fw-semibold">
                                    Kota
                                </label>
                                <input type="text"
                                    name="city"
                                    class="form-control"
                                    value="{{ old('city', $customer?->city) }}">
                            </div>

                            <div class="col-md-5 mb-3">
                                <label class="form-label fw-semibold">
                                    Kode Pos
                                </label>
                                <input type="text"
                                    name="postal_code"
                                    class="form-control"
                                    value="{{ old('postal_code', $customer?->postal_code) }}">
                            </div>
                        </div>

                        @endif

                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <button type="reset"
                                class="btn btn-light border">
                                Reset
                            </button>

                            <button type="submit"
                                class="btn btn-primary px-4">
                                <i class="bi bi-save me-2"></i>
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection