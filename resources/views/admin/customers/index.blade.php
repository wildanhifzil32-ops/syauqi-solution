@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Pelanggan</h3>
            <p class="text-muted mb-0">Kelola seluruh data pelanggan Syauqi Solution.</p>
        </div>

        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Pelanggan
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <div class="card stat-card shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('admin.customers.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama, email, atau nomor telepon..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <div class="card stat-card shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-people me-2"></i> Tabel Pelanggan
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Pelanggan</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Kota</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($customers as $index => $customer)
                        <tr>
                            <td>{{ $customers->firstItem() + $index }}</td>

                            <td class="fw-semibold">
                                {{ $customer->user->name ?? '-' }}
                            </td>

                            <td>{{ $customer->user->email ?? '-' }}</td>

                            <td>{{ $customer->phone ?? '-' }}</td>

                            <td>{{ $customer->city ?? '-' }}</td>

                            <td>
                                <div class="d-flex gap-1">

                                    <a href="{{ route('admin.customers.show', $customer->id) }}"
                                        class="btn btn-sm btn-info text-white"
                                        title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.customers.edit', $customer->id) }}"
                                        class="btn btn-sm btn-warning"
                                        title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.customers.destroy', $customer->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pelanggan ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Data pelanggan belum tersedia.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $customers->links() }}
            </div>

        </div>
    </div>

</div>

@endsection