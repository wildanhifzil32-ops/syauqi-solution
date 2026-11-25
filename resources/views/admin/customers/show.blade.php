@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Detail Pelanggan</h3>
            <p class="text-muted mb-0">Informasi lengkap pelanggan Syauqi Solution.</p>
        </div>

        <a href="{{ route('admin.customers.index') }}"
            class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card stat-card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-person-circle me-2"></i>
                Informasi Pelanggan
            </h5>
        </div>

        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-4 text-muted">ID Pelanggan</div>
                <div class="col-md-8 fw-semibold">
                    {{ $customer->id }}
                </div>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Nama Lengkap</div>
                <div class="col-md-8 fw-semibold">
                    {{ $customer->user->name ?? '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Email</div>
                <div class="col-md-8">
                    {{ $customer->user->email ?? '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Nomor Telepon</div>
                <div class="col-md-8">
                    {{ $customer->phone ?? '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Alamat</div>
                <div class="col-md-8">
                    {{ $customer->address ?? '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Kota</div>
                <div class="col-md-8">
                    {{ $customer->city ?? '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Kode Pos</div>
                <div class="col-md-8">
                    {{ $customer->postal_code ?? '-' }}
                </div>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Tanggal Dibuat</div>
                <div class="col-md-8">
                    {{ $customer->created_at->format('d-m-Y H:i') }}
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 text-muted">Terakhir Diperbarui</div>
                <div class="col-md-8">
                    {{ $customer->updated_at->format('d-m-Y H:i') }}
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('admin.customers.edit', $customer->id) }}"
                    class="btn btn-warning">
                    <i class="bi bi-pencil-square me-1"></i> Edit Pelanggan
                </a>
            </div>

        </div>
    </div>

</div>

@endsection