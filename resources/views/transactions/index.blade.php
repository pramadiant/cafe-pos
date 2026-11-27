
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Riwayat Transaksi</h3>
        <p class="text-muted">
            Cari dan filter data transaksi penjualan.
        </p>
    </div>

    {{-- FORM PENCARIAN DAN FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('transactions.index') }}">
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Nomor Invoice</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nomor invoice..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input
                            type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ request('start_date') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Tanggal Akhir</label>
                        <input
                            type="date"
                            name="end_date"
                            class="form-control"
                            value="{{ request('end_date') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" id="status-select" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" id="btn-search-tx" class="btn btn-primary w-100">
                            Cari
                        </button>
                    </div>

                </div>

                <div class="mt-3">
                    <a href="{{ route('transactions.index') }}"
                       class="btn btn-outline-secondary btn-sm">
                        Reset Filter
                    </a>
                </div>
            </form>

        </div>
    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="card border-0 shadow-sm">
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
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>
                                    {{ $transactions->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $transaction->invoice_number }}
                                </td>

                                <td>
                                    {{ $transaction->cashier->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transaction->transaction_date
                                        ? $transaction->transaction_date->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <td class="fw-semibold">
                                    Rp {{ number_format((float) $transaction->grand_total, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ strtoupper($transaction->payment->payment_method ?? '-') }}
                                </td>

                                <td>
                                    @if($transaction->status === 'completed')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($transaction->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('transactions.show', $transaction->id) }}"
                                       class="btn btn-sm btn-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Data transaksi tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $transactions->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
