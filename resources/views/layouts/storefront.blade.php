<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Syauqi Solution - Fashion Store')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .store-navbar {
            background: white;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
        }

        .brand-name {
            font-weight: 800;
            color: #212529;
            font-size: 22px;
        }

        .store-navbar .nav-link {
            color: #343a40;
            font-weight: 500;
        }

        .store-navbar .nav-link:hover {
            color: #0d6efd;
        }

        .store-content {
            min-height: 70vh;
        }

        .store-footer {
            background: #212529;
            color: #ced4da;
        }

        .hero-store {
            background: linear-gradient(120deg, #212529, #495057);
            border-radius: 18px;
            color: white;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- HEADER WEBSITE -->
    <nav class="navbar navbar-expand-lg store-navbar sticky-top">
        <div class="container">

            <a class="navbar-brand brand-name" href="{{ route('home') }}">
                <i class="bi bi-shop me-2"></i>
                Syauqi Solution
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#storeNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="storeNavbar">

                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#produk">Produk</a>
                    </li>
                </ul>

                <div class="d-flex gap-2 align-items-center">

                    @auth
                    <a href="{{ route(auth()->user()->role.'.dashboard') }}"
                        class="btn btn-outline-dark">
                        <i class="bi bi-person-circle me-1"></i>
                        Akun Saya
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-danger" type="submit">
                            Logout
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}"
                        class="btn btn-outline-primary">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="btn btn-primary">
                        Daftar
                    </a>
                    @endauth

                </div>

            </div>
        </div>
    </nav>

    <!-- ISI HALAMAN -->
    <main class="store-content">
        <div class="container py-4">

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

            @yield('content')

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="store-footer py-4 mt-5">
        <div class="container text-center">
            <h5 class="fw-bold text-white">SYAUQI SOLUTION</h5>
            <p class="mb-1">Fashion & Clothing Store</p>
            <small>© {{ date('Y') }} Syauqi Solution. All Rights Reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>