<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Cafe POS')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #212529;
            flex-shrink: 0;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 11px 14px;
            margin-bottom: 5px;
            border-radius: 6px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #495057;
            color: #fff;
        }

        .sidebar-title {
            color: #6c757d;
            font-size: 12px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
        }

        .main-content {
            min-width: 0;
            flex-grow: 1;
        }

        .navbar {
            min-height: 65px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 180px;
            }

            .sidebar a {
                font-size: 13px;
                padding: 9px;
            }

            .main-content .container-fluid {
                padding: 15px !important;
            }
        }
    </style>
</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <aside class="sidebar text-white p-3">

        <h4 class="mb-4">
            <i class="bi bi-cup-hot-fill text-warning"></i>
            Cafe POS
        </h4>

        <div class="sidebar-title">
            MENU {{ auth()->user()->role === 'admin' ? 'ADMIN' : 'KASIR' }}
        </div>

        <nav>

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>

            <!-- MENU KHUSUS ADMIN -->
            @if(auth()->user()->role === 'admin')

                <!-- PRODUK -->
                <a href="{{ route('admin.products.index') }}"
                   class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">

                    <i class="bi bi-cup-hot me-2"></i>
                    Produk
                </a>

                <!-- KATEGORI -->
                <a href="{{ route('admin.categories.index') }}"
                   class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">

                    <i class="bi bi-tags me-2"></i>
                    Kategori
                </a>

                <!-- PENGGUNA -->
                <a href="{{ route('admin.users.index') }}"
                   class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">

                    <i class="bi bi-people me-2"></i>
                    Pengguna
                </a>

            @endif

            <!-- POS / TRANSAKSI -->
            <a href="{{ route('cashier.pos') }}"
               class="{{ request()->routeIs('cashier.pos') ? 'active' : '' }}">

                <i class="bi bi-cart me-2"></i>
                Transaksi
            </a>

            <!-- RIWAYAT TRANSAKSI -->
            <a href="{{ route('transactions.index') }}"
               class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">

                <i class="bi bi-clock-history me-2"></i>
                Riwayat Transaksi
            </a>

            <!-- LAPORAN KHUSUS ADMIN -->
            @if(auth()->user()->role === 'admin')

                <a href="{{ route('admin.reports.index') }}"
                   class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">

                    <i class="bi bi-bar-chart-line me-2"></i>
                    Laporan Penjualan
                </a>

            @endif

        </nav>

        <hr class="border-secondary">

        <!-- INFORMASI AKUN -->
        <div class="sidebar-title">AKUN</div>

        <div class="mb-3 text-white">
            <i class="bi bi-person-circle me-2"></i>
            {{ auth()->user()->name ?? 'Pengguna' }}

            <div class="small text-secondary mt-1">
                {{ ucfirst(auth()->user()->role ?? 'user') }}
            </div>
        </div>

        <!-- LOGOUT -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-danger btn-sm w-100">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </button>
        </form>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- NAVBAR -->
        <nav class="navbar bg-white shadow-sm px-4">

            <span class="navbar-brand fw-semibold">
                {{ auth()->user()->role === 'admin' ? 'Admin Panel' : 'Kasir Panel' }} - Cafe POS
            </span>

            <span class="text-muted">
                <i class="bi bi-person-circle me-1"></i>
                {{ auth()->user()->name ?? 'Pengguna' }}
            </span>

        </nav>

        <!-- ISI HALAMAN -->
        <div class="container-fluid p-4">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </div>

    </main>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
