<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use Illuminate\Support\Facades\DB;

class ProdukTerlarisController extends Controller
{
    public function index()
    {
        // Mengambil 10 produk paling banyak terjual
        $produkTerlaris = DetailPesanan::select(
                'id_produk',
                DB::raw('SUM(jumlah) as total_terjual'),
                DB::raw('SUM(subtotal) as total_pendapatan')
            )
            ->whereHas('pesanan', function ($query) {
                $query->where('status_pesanan', 'dibayar');
            })
            ->with('produk')
            ->groupBy('id_produk')
            ->orderByDesc('total_terjual')
            ->take(10)
            ->get();

        // Total seluruh produk yang pernah terjual
        $totalProdukTerjual = DetailPesanan::whereHas(
            'pesanan',
            function ($query) {
                $query->where('status_pesanan', 'dibayar');
            }
        )
            ->distinct('id_produk')
            ->count('id_produk');

        // Total unit produk yang terjual
        $totalUnitTerjual = DetailPesanan::whereHas(
            'pesanan',
            function ($query) {
                $query->where('status_pesanan', 'dibayar');
            }
        )->sum('jumlah');

        // Total pendapatan dari seluruh produk
        $totalPendapatan = DetailPesanan::whereHas(
            'pesanan',
            function ($query) {
                $query->where('status_pesanan', 'dibayar');
            }
        )->sum('subtotal');

        return view('management.produk-terlaris', compact(
            'produkTerlaris',
            'totalProdukTerjual',
            'totalUnitTerjual',
            'totalPendapatan'
        ));
    }
}