<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class MonitoringStokController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();

        $jumlahStokMenipis = Produk::where('stok', '<=', 5)
            ->count();

        $stokHabis = Produk::where('stok', '<=', 0)
            ->count();

        $produkStok = Produk::orderBy('stok', 'asc')
            ->get();

        return view('management.monitoring-stok', compact(
            'totalProduk',
            'jumlahStokMenipis',
            'stokHabis',
            'produkStok'
        ));
    }
}
