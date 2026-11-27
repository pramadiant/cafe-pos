@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
            <strong>
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                Validasi gagal!
            </strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif

    {{-- JUDUL HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Laporan Penjualan</h2>
            <p class="text-muted mb-0">
                Ringkasan dan riwayat penjualan Cafe POS.
            </p>
        </div>

        <div class="d-flex gap-2 no-print">
            <a href="{{ route('admin.reports.export', request()->all()) }}" class="btn btn-success" id="btn-export-report">
                <i class="bi bi-file-earmark-spreadsheet"></i> Ekspor CSV
            </a>
            <button onclick="window.print()" class="btn btn-dark" id="btn-print-report">
                <i class="bi bi-printer"></i> Cetak Laporan
            </button>
        </div>
    </div>

    {{-- FILTER TANGGAL DAN KASIR --}}
    <div class="card shadow-sm mb-4 no-print">
        <div class="card-body">

            <form action="{{ route('admin.reports.index') }}"
                  method="GET"
                  class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date"
                           name="start_date"
                           class="form-control"
                           value="{{ old('start_date', $startDate) }}"
                           required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date"
                           name="end_date"
                           class="form-control"
                           value="{{ old('end_date', $endDate) }}"
                           required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Kasir</label>
                    <select name="cashier_id" id="cashier-select" class="form-select">
                        <option value="">Semua Kasir</option>
                        @foreach($cashiers as $c)
                            <option value="{{ $c->id }}" {{ request('cashier_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1" id="btn-filter-report">
                        <i class="bi bi-search"></i>
                        Filter
                    </button>

                    <a href="{{ route('admin.reports.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </form>

        </div>
    </div>

    {{-- PERIODE LAPORAN --}}
    <div class="mb-3">
        <small class="text-muted">
            Periode laporan:
            {{ \Carbon\Carbon::parse($startDate)->format('d-m-Y') }}
            sampai
            {{ \Carbon\Carbon::parse($endDate)->format('d-m-Y') }}
        </small>
    </div>

    {{-- RINGKASAN PENJUALAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Pendapatan</p>
                    <h3 class="text-success mb-0">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h3>
                    <small class="text-muted">Transaksi berhasil</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Jumlah Transaksi</p>
                    <h3 class="mb-0">{{ $totalTransaksi }}</h3>
                    <small class="text-muted">Transaksi berhasil</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Produk Terjual</p>
                    <h3 class="mb-0">{{ $totalProdukTerjual }}</h3>
                    <small class="text-muted">Total kuantitas produk</small>
                </div>
            </div>
        </div>

    </div>

    {{-- PRODUK TERLARIS --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-white">
            <h5 class="mb-0">10 Produk Terlaris</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Jumlah Terjual</th>
                            <th>Total Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($produkTerlaris as $produk)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $produk->product_name }}</td>
                                <td>{{ $produk->total_terjual }}</td>
                                <td>
                                    Rp {{ number_format($produk->total_pendapatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada data penjualan pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

    </div>

    {{-- RIWAYAT PENJUALAN --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-white">
            <h5 class="mb-0">Riwayat Penjualan</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Invoice</th>
                            <th>Kasir</th>
                            <th>Tanggal</th>
                            <th>Metode Pembayaran</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksi as $item)
                            <tr>
                                <td>
                                    {{ $transaksi->firstItem() + $loop->index }}
                                </td>
                                <td>{{ $item->invoice_number }}</td>
                                <td>{{ $item->cashier->name ?? '-' }}</td>
                                <td>
                                    {{ $item->transaction_date
                                        ? $item->transaction_date->format('d-m-Y H:i')
                                        : '-' }}
                                </td>
                                <td>
                                    {{ strtoupper($item->payment->payment_method ?? '-') }}
                                </td>
                                <td>
                                    Rp {{ number_format($item->grand_total, 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada transaksi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="no-print">
                {{ $transaksi->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

{{-- CSS CETAK LAPORAN --}}
<style>
    @media print {

        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        html, body {
            width: 100% !important;
            background: white !important;
            font-size: 11px !important;
        }

        body {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Sembunyikan elemen navigasi dan tombol */
        .sidebar,
        .navbar,
        .no-print,
        button,
        form,
        .pagination {
            display: none !important;
        }

        /* Atur area konten */
        .main-content,
        .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Hilangkan efek card */
        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            margin-bottom: 12px !important;
            break-inside: avoid;
        }

        .card-header {
            padding: 6px 10px !important;
        }

        .card-body {
            padding: 8px !important;
        }

        /* Ukuran judul */
        h2 {
            font-size: 20px !important;
        }

        h3 {
            font-size: 16px !important;
        }

        h5 {
            font-size: 13px !important;
        }

        p, small {
            font-size: 10px !important;
        }

        /* Pengaturan tabel */
        table {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 10px !important;
            page-break-inside: auto;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        th, td {
            padding: 5px !important;
            vertical-align: middle !important;
        }

        /* Ringkasan tiga kolom */
        .row {
            display: flex !important;
            flex-wrap: nowrap !important;
        }

        .col-md-4 {
            width: 33.333% !important;
            flex: 0 0 33.333% !important;
        }

        /* Warna teks dan tautan */
        a {
            text-decoration: none !important;
            color: black !important;
        }

        /* Hindari pemotongan area laporan */
        .table-responsive {
            overflow: visible !important;
        }
    }
</style>

@endsection
