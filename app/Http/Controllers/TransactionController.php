<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Riwayat transaksi, pencarian, dan filter tanggal
    public function index(Request $request)
    {
        $query = Sale::with(['cashier', 'payment']);

        // Pencarian berdasarkan nomor invoice
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('invoice_number', 'like', '%' . $search . '%');
        }

        // Filter tanggal mulai
        if ($request->filled('start_date')) {
            $query->whereDate(
                'transaction_date',
                '>=',
                $request->start_date
            );
        }

        // Filter tanggal akhir
        if ($request->filled('end_date')) {
            $query->whereDate(
                'transaction_date',
                '<=',
                $request->end_date
            );
        }

        // Filter status transaksi
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query
            ->latest('transaction_date')
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    // Detail transaksi
    public function show($id)
    {
        $transaction = Sale::with([
            'cashier',
            'details',
            'payment'
        ])->findOrFail($id);

        return view('transactions.show', compact('transaction'));
    }
}
