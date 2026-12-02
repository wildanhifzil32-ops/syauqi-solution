@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- JUDUL --}}
    <div class="mb-4">
        <h3 class="fw-bold">Data Pelanggan</h3>
        <p class="text-muted">
            Informasi seluruh pelanggan Syauqi Solution.
        </p>
    </div>

    {{-- PENCARIAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('pengelola.customers.index') }}"
                method="GET">

                <div class="input-group">

                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama, email, telepon, atau kota..."
                        value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                    <a href="{{ route('pengelola.customers.index') }}"
                        class="btn btn-secondary">
                        Reset
                    </a>

                </div>

            </form>

        </div>
    </div>

    {{-- TABEL PELANGGAN --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-people me-2"></i>
                Daftar Pelanggan
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Kota</th>
                            <th>Alamat</th>
                            <th>Kode Pos</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($customers as $customer)

                        <tr>

                            <td>
                                {{ $customers->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $customer->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ $customer->user->email ?? '-' }}
                            </td>

                            <td>
                                {{ $customer->phone ?? '-' }}
                            </td>

                            <td>
                                {{ $customer->city ?? '-' }}
                            </td>

                            <td style="min-width: 180px;">
                                {{ $customer->address ?? '-' }}
                            </td>

                            <td>
                                {{ $customer->postal_code ?? '-' }}
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="7"
                                class="text-center text-muted py-4">

                                <i class="bi bi-person-x fs-2 d-block mb-2"></i>

                                Data pelanggan belum tersedia.

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $customers->links() }}
            </div>

        </div>

    </div>

</div>

@endsection