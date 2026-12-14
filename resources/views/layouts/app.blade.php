<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Syauqi Solution</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6f9;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #212529;
            padding: 20px 15px;
        }

        .sidebar h5 {
            font-weight: bold;
            font-size: 20px;
        }

        .sidebar a {
            color: #ced4da;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 5px;
            transition: all 0.2s ease;
            font-size: 15px;
        }

        .sidebar a i {
            font-size: 18px;
            width: 28px;
            display: inline-block;
        }

        .sidebar a:hover {
            background: #343a40;
            color: white;
        }

        .sidebar a.active {
            background: #0d6efd;
            color: white;
        }

        .sidebar .menu-title {
            color: #8b949e;
            font-size: 12px;
            margin-top: 15px;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .content {
            padding: 25px;
        }

        .navbar {
            min-height: 60px;
        }

        .logout-btn {
            width: 100%;
            border: none;
            background: transparent;
            color: #ff8b8b;
            text-align: left;
            padding: 12px 15px;
            border-radius: 6px;
        }

        .logout-btn:hover {
            background: #343a40;
            color: white;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .content {
                padding: 15px;
            }
        }
    </style>

</head>

<body>

    @php
    $role = auth()->user()->role ?? 'pelanggan';
    @endphp

    <div class="container-fluid">
        <div class="row">

            <!-- SIDEBAR -->
            <div class="col-md-2 sidebar">

                <!-- LOGO -->
                <h5 class="text-white mb-4">
                    <i class="bi bi-shop me-2"></i>
                    Syauqi Solution
                </h5>

                <p class="menu-title">
                    MENU {{ strtoupper($role) }}
                </p>

                <!-- DASHBOARD -->
                <a href="{{ route($role.'.dashboard') }}"
                    class="{{ request()->routeIs($role.'.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                @if($role == 'admin')

                <!-- MENU ADMIN -->

                <a href="{{ route('admin.categories.index') }}"
                    class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    Kategori
                </a>

                <a href="{{ route('admin.products.index') }}"
                    class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    Produk
                </a>

                <a href="{{ route('admin.customers.index') }}"
                    class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Pelanggan
                </a>

                <!-- PESANAN ADMIN -->
                <a href="{{ route('admin.orders.index') }}"
                    class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="bi bi-cart-check"></i>
                    Pesanan
                </a>

                <a href="{{ route('admin.payments.index') }}"
                    class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i>
                    Pembayaran
                </a>

                <a href="{{ route('admin.shipments.index') }}"
                    class="{{ request()->routeIs('admin.shipments.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i>
                    Pengiriman
                </a>

                @elseif($role == 'pelanggan')

                <!-- MENU PELANGGAN -->

                <a href="{{ route('pelanggan.catalog') }}"
                    class="{{ request()->routeIs('pelanggan.catalog') ? 'active' : '' }}">
                    <i class="bi bi-bag"></i>
                    Katalog Produk
                </a>

                <a href="{{ route('pelanggan.cart.index') }}"
                    class="{{ request()->routeIs('pelanggan.cart.*') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i>
                    Keranjang
                </a>

                <a href="{{ route('pelanggan.orders.index') }}"
                    class="{{ request()->routeIs('pelanggan.orders.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    Riwayat Pesanan
                </a>

                <!-- PROFIL SEMUA ROLE -->
                <a href="{{ route('profile.edit') }}"
                    class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">

                    <i class="bi bi-person-circle"></i>
                    Profil Saya

                </a>


                @elseif($role == 'pengelola')

                <a href="{{ route('pengelola.products.index') }}"
                    class="{{ request()->routeIs('pengelola.products.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Data Produk
                </a>

                <a href="{{ route('pengelola.customers.index') }}"
                    class="{{ request()->routeIs('pengelola.customers.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Data Pelanggan
                </a>

                <a href="{{ route('pengelola.transactions.index') }}"
                    class="{{ request()->routeIs('pengelola.transactions.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i> Data Transaksi
                </a>

                <a href="{{ route('pengelola.sales-report.index') }}"
                    class="{{ request()->routeIs('pengelola.sales-report.*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up"></i> Laporan Penjualan
                </a>


                @endif

                <hr class="border-secondary">



                @auth

                <!-- INFORMASI AKUN -->
                <div class="text-white small mb-2">
                    <i class="bi bi-person-circle me-2"></i>
                    {{ auth()->user()->name }}
                </div>

                <div class="text-secondary small mb-3">
                    {{ auth()->user()->email }}
                </div>

                <!-- LOGOUT -->
                <form action="{{ route('logout') }}" method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin logout?')">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </button>
                </form>

                @else

                <!-- AKUN PENGUNJUNG -->
                <div class="text-white small mb-3">
                    <i class="bi bi-person-circle me-2"></i>
                    Pengunjung
                </div>

                <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">
                    Login
                </a>

                <a href="{{ route('register') }}" class="btn btn-outline-light w-100">
                    Daftar Akun
                </a>

                @endauth


            </div>

            <!-- MAIN CONTENT -->
            <div class="col-md-10">

                <!-- NAVBAR -->
                <nav class="navbar bg-white shadow-sm px-4">

                    <span class="navbar-brand">
                        <i class="bi bi-grid me-2"></i>
                        Dashboard {{ ucfirst($role) }}
                    </span>

                    <span class="text-secondary">
                        <i class="bi bi-shop me-1"></i>
                        Syauqi Solution
                    </span>

                </nav>

                <!-- CONTENT -->
                <div class="content">

                    @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif

                    @yield('content')

                </div>

            </div>

        </div>
    </div>

    <!-- Bootstrap JavaScript CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>