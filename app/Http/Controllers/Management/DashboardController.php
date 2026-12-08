<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\DetailPesanan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total seluruh pesanan
        $totalPesanan = Pesanan::count();

        // 2. Total pesanan yang sudah dibayar
        $pesananDibayar = Pesanan::where(
            'status_pesanan',
            'dibayar'
        )->count();

        // 3. Total pendapatan dari pesanan yang sudah dibayar
        $totalPendapatan = Pesanan::where(
            'status_pesanan',
            'dibayar'
        )->sum('total_harga');

        // 4. Total produk
        $totalProduk = Produk::count();

        // 5. Jumlah produk dengan stok 5 atau kurang
        $jumlahStokMenipis = Produk::where(
            'stok',
            '<=',
            5
        )->count();

        // 6. Daftar produk dengan stok menipis
        $stokMenipis = Produk::where(
            'stok',
            '<=',
            5
        )->orderBy('stok', 'asc')
            ->get();

        // 7. Lima produk terlaris
        $produkTerlaris = DetailPesanan::select(
                'id_produk',
                DB::raw('SUM(jumlah) as total_terjual')
            )
            ->whereHas('pesanan', function ($query) {
                $query->where('status_pesanan', 'dibayar');
            })
            ->groupBy('id_produk')
            ->orderByDesc('total_terjual')
            ->with('produk')
            ->take(5)
            ->get();

        // 8. Lima pesanan terbaru yang sudah dibayar
        $pesananTerbaru = Pesanan::where(
            'status_pesanan',
            'dibayar'
        )
            ->orderByDesc('tanggal_pesanan')
            ->take(5)
            ->get();

        // 9. Data penjualan selama tujuh hari terakhir
        $tanggalAwal = Carbon::today()->subDays(6);
        $tanggalAkhir = Carbon::today()->endOfDay();

        $dataPenjualan = Pesanan::where(
            'status_pesanan',
            'dibayar'
        )
            ->whereBetween('tanggal_pesanan', [
                $tanggalAwal,
                $tanggalAkhir
            ])
            ->selectRaw(
                'DATE(tanggal_pesanan) as tanggal,
                SUM(total_harga) as total'
            )
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        // Menyiapkan data grafik tujuh hari
        $grafikPenjualan = collect(range(6, 0))
            ->map(function ($hari) use ($dataPenjualan) {

                $tanggal = Carbon::today()
                    ->subDays($hari);

                $formatTanggal = $tanggal->format('Y-m-d');

                return [
                    'tanggal' => $tanggal->format('d/m'),
                    'total' => (float) (
                        $dataPenjualan[$formatTanggal] ?? 0
                    )
                ];
            });

        return view('management.dashboard', compact(
            'totalPesanan',
            'pesananDibayar',
            'totalPendapatan',
            'totalProduk',
            'jumlahStokMenipis',
            'stokMenipis',
            'produkTerlaris',
            'pesananTerbaru',
            'grafikPenjualan'
        ));
    }
}