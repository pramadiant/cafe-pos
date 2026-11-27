
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Dashboard Admin</h3>
        <p class="text-muted">Ringkasan aktivitas Cafe POS.</p>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Produk Aktif</p>
                    <h3 class="fw-bold">{{ $totalProduk }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Kategori</p>
                    <h3 class="fw-bold">{{ $totalKategori }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Transaksi</p>
                    <h3 class="fw-bold">{{ $totalTransaksi }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pendapatan</p>
                    <h4 class="fw-bold text-success">
                        Rp {{ number_format((float) $totalPendapatan, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

    {{-- TRANSAKSI TERBARU --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">5 Transaksi Terbaru</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Invoice</th>
                            <th>Kasir</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksiTerbaru as $transaksi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $transaksi->invoice_number }}
                                </td>

                                <td>
                                    {{ $transaksi->cashier->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transaksi->transaction_date
                                        ? $transaksi->transaction_date->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format((float) $transaksi->grand_total, 0, ',', '.') }}
                                </td>

                                <td>
                                    <a href="{{ route('transactions.show', $transaksi->id) }}"
                                       class="btn btn-sm btn-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Belum ada transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <a href="{{ route('transactions.index') }}"
               class="btn btn-outline-primary btn-sm">
                Lihat Semua Transaksi
            </a>
        </div>
    </div>

    {{-- STOK MENIPIS --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Peringatan Stok Menipis</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">

                    <thead class="table-light">
                        <tr>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th>Stok Tersisa</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($stokMenipis as $produk)
                            <tr>
                                <td>{{ $produk->sku }}</td>
                                <td>{{ $produk->name }}</td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        {{ $produk->stock }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    Tidak ada produk dengan stok menipis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>

@endsection
