<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // VALIDASI TANGGAL
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ], [
            'start_date.date' => 'Format tanggal mulai tidak valid.',
            'end_date.date' => 'Format tanggal akhir tidak valid.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
        ]);

        // DEFAULT PERIODE LAPORAN
        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? now()->toDateString();

        // QUERY TRANSAKSI
        $query = Sale::where('status', 'completed')
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);

        // FILTER KASIR
        if ($request->filled('cashier_id')) {
            $query->where('cashier_id', $request->cashier_id);
        }

        $cashiers = \App\Models\User::all();

        // RINGKASAN PENJUALAN
        $totalTransaksi = (clone $query)->count();

        $totalPendapatan = (clone $query)->sum('grand_total');

        // TOTAL PRODUK TERJUAL
        $totalProdukTerjual = DB::table('transaction_details')
            ->join(
                'transactions',
                'transaction_details.transaction_id',
                '=',
                'transactions.id'
            )
            ->where('transactions.status', 'completed')
            ->whereDate('transactions.transaction_date', '>=', $startDate)
            ->whereDate('transactions.transaction_date', '<=', $endDate)
            ->sum('transaction_details.quantity');

        // PRODUK PALING LARIS
        $produkTerlaris = DB::table('transaction_details')
            ->join(
                'transactions',
                'transaction_details.transaction_id',
                '=',
                'transactions.id'
            )
            ->select(
                'transaction_details.product_name',
                DB::raw('SUM(transaction_details.quantity) as total_terjual'),
                DB::raw('SUM(transaction_details.subtotal) as total_pendapatan')
            )
            ->where('transactions.status', 'completed')
            ->whereDate('transactions.transaction_date', '>=', $startDate)
            ->whereDate('transactions.transaction_date', '<=', $endDate)
            ->groupBy('transaction_details.product_name')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->get();

        // RIWAYAT PENJUALAN
        $transaksi = (clone $query)
            ->with(['cashier', 'payment'])
            ->latest('transaction_date')
            ->paginate(10)
            ->withQueryString();

        // TAMPILKAN HALAMAN LAPORAN
        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalTransaksi',
            'totalPendapatan',
            'totalProdukTerjual',
            'produkTerlaris',
            'transaksi',
            'cashiers'
        ));
    }

    public function export(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? now()->toDateString();

        $query = Sale::with(['cashier', 'payment'])
            ->where('status', 'completed')
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);

        if ($request->filled('cashier_id')) {
            $query->where('cashier_id', $request->cashier_id);
        }

        $transactions = $query->latest('transaction_date')->get();

        $filename = "laporan-penjualan-" . date('Ymd-His') . ".csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Invoice', 'Kasir', 'Tanggal', 'Metode Pembayaran', 'Total', 'Status']);

            foreach ($transactions as $idx => $item) {
                fputcsv($file, [
                    $idx + 1,
                    $item->invoice_number,
                    $item->cashier->name ?? '-',
                    $item->transaction_date ? $item->transaction_date->format('d-m-Y H:i') : '-',
                    strtoupper($item->payment->payment_method ?? '-'),
                    $item->grand_total,
                    ucfirst($item->status),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
