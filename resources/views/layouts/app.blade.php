
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cafe POS')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex">
    <!-- Sidebar -->
    <aside class="bg-dark text-white p-3 min-vh-100" style="width:250px;">
        <h4 class="mb-4">☕ Cafe POS</h4>

        <div class="mb-4">
            <small class="text-secondary">MENU UTAMA</small>
        </div>

        <a href="{{ route('dashboard') }}" class="text-white text-decoration-none d-block p-2 mb-2 rounded bg-secondary">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <a href="#" class="text-white text-decoration-none d-block p-2 mb-2">
            <i class="bi bi-tags me-2"></i> Kategori
        </a>

        <a href="#" class="text-white text-decoration-none d-block p-2 mb-2">
            <i class="bi bi-cup-hot me-2"></i> Produk
        </a>

        <a href="#" class="text-white text-decoration-none d-block p-2 mb-2">
            <i class="bi bi-cart me-2"></i> Transaksi
        </a>

        <a href="#" class="text-white text-decoration-none d-block p-2 mb-2">
            <i class="bi bi-clock-history me-2"></i> Riwayat Transaksi
        </a>

        <a href="#" class="text-white text-decoration-none d-block p-2 mb-2">
            <i class="bi bi-bar-chart me-2"></i> Laporan
        </a>

        <hr>

        <div class="small text-secondary mb-2">AKUN</div>
        <div class="mb-3">
            {{ Auth::user()->name ?? 'Pengguna' }}
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm w-100">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </aside>

    <!-- Konten -->
    <main class="flex-grow-1">
        <nav class="navbar bg-white shadow-sm px-4">
            <span class="navbar-brand">Coffee Shop Management System</span>
            <span class="text-muted">
                {{ Auth::user()->name ?? 'Pengguna' }}
            </span>
        </nav>

        <div class="container-fluid p-4">
            @yield('content')
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

