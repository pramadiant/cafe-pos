<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::where('is_active', true)->count();

        $totalKategori = Category::count();

        $totalTransaksi = Sale::where('status', 'completed')->count();

        $totalPendapatan = Sale::where('status', 'completed')
            ->sum('grand_total');

        $transaksiTerbaru = Sale::with('cashier')
            ->where('status', 'completed')
            ->latest('transaction_date')
            ->take(5)
            ->get();

        $stokMenipis = Product::where('is_active', true)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();

        $view = auth()->user()->role === 'admin'
            ? 'admin.dashboard'
            : 'cashier.dashboard';

        return view($view, compact(
            'totalProduk',
            'totalKategori',
            'totalTransaksi',
            'totalPendapatan',
            'transaksiTerbaru',
            'stokMenipis'
        ));
    }
}
