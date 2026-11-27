
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Transaksi</h3>
            <p class="text-muted mb-0">
                Informasi lengkap transaksi penjualan.
            </p>
        </div>

        <a href="{{ route('transactions.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- INFORMASI TRANSAKSI --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Informasi Transaksi</h5>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nomor Invoice</small>
                    <h6 class="fw-bold">
                        {{ $transaction->invoice_number }}
                    </h6>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nama Kasir</small>
                    <h6 class="fw-bold">
                        {{ $transaction->cashier->name ?? '-' }}
                    </h6>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Tanggal Transaksi</small>
                    <h6>
                        {{ $transaction->transaction_date
                            ? $transaction->transaction_date->format('d-m-Y H:i:s')
                            : '-' }}
                    </h6>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Status Transaksi</small>
                    <h6>
                        @if($transaction->status === 'completed')
                            <span class="badge bg-success">Selesai</span>
                        @else
                            <span class="badge bg-secondary">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        @endif
                    </h6>
                </div>

                @if($transaction->notes)
                <div class="col-12 mb-2">
                    <small class="text-muted">Catatan Pesanan</small>
                    <p class="mb-0 fw-semibold text-primary"><i class="bi bi-chat-left-text me-1"></i> {{ $transaction->notes }}</p>
                </div>
                @endif

            </div>
        </div>
    </div>

    {{-- DETAIL PRODUK --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Produk yang Dibeli</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaction->details as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $detail->product_name }}
                                </td>

                                <td>
                                    Rp {{ number_format((float) $detail->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $detail->quantity }}
                                </td>

                                <td class="fw-semibold">
                                    Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Tidak ada detail produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    {{-- RINGKASAN PEMBAYARAN --}}
    <div class="row justify-content-end">
        <div class="col-md-5">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Ringkasan Pembayaran</h5>
                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal</span>
                        <span>
                            Rp {{ number_format((float) $transaction->subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Diskon</span>
                        <span>
                            Rp {{ number_format((float) $transaction->discount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Pajak</span>
                        <span>
                            Rp {{ number_format((float) $transaction->tax, 0, ',', '.') }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total Pembayaran</strong>
                        <strong class="text-success">
                            Rp {{ number_format((float) $transaction->grand_total, 0, ',', '.') }}
                        </strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Metode Pembayaran</span>
                        <strong>
                            {{ strtoupper($transaction->payment->payment_method ?? '-') }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Uang Diterima</span>
                        <span>
                            Rp {{ number_format((float) ($transaction->payment->amount_paid ?? 0), 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <strong>Kembalian</strong>
                        <strong>
                            Rp {{ number_format((float) ($transaction->payment->change_amount ?? 0), 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="mt-3">
                        <span class="text-muted">Status Pembayaran:</span>

                        <span class="badge bg-success">
                            {{ ucfirst($transaction->payment->payment_status ?? 'unknown') }}
                        </span>
                    </div>

                </div>
            </div>

        </div>
    </div>

    {{-- TOMBOL CETAK --}}
    <div class="mt-4 mb-4">
        <button onclick="window.print()"
                class="btn btn-primary">
            Cetak Detail Transaksi
        </button>
    </div>

</div>

@endsection
