<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Carbon\Carbon;

class LaporanPenjualanController extends Controller
{
    public function index()
    {
        // Total transaksi yang sudah dibayar
        $totalTransaksi = Pesanan::where(
            'status_pesanan',
            'dibayar'
        )->count();

        // Total pendapatan dari transaksi yang sudah dibayar
        $totalPendapatan = Pesanan::where(
            'status_pesanan',
            'dibayar'
        )->sum('total_harga');

        // Rata-rata penjualan
        $rataRataPenjualan = $totalTransaksi > 0
            ? $totalPendapatan / $totalTransaksi
            : 0;

        // Riwayat penjualan
        $riwayatPenjualan = Pesanan::where(
            'status_pesanan',
            'dibayar'
        )
            ->orderByDesc('tanggal_pesanan')
            ->get();

        // Periode grafik 7 hari terakhir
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
                'DATE(tanggal_pesanan) as tanggal, SUM(total_harga) as total'
            )
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        // Menyiapkan data grafik
        $grafikPenjualan = collect(range(6, 0))
            ->map(function ($hari) use ($dataPenjualan) {
                $tanggal = Carbon::today()->subDays($hari);
                $formatTanggal = $tanggal->format('Y-m-d');

                return [
                    'tanggal' => $tanggal->format('d/m'),
                    'total' => (float) ($dataPenjualan[$formatTanggal] ?? 0)
                ];
            });

        return view('management.laporan-penjualan', compact(
            'totalTransaksi',
            'totalPendapatan',
            'rataRataPenjualan',
            'riwayatPenjualan',
            'grafikPenjualan'
        ));
    }
}