<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;

class PesananTerbaruController extends Controller
{
    public function index()
    {
        $pesananTerbaru = Pesanan::with('user')
            ->orderBy('tanggal_pesanan', 'desc')
            ->paginate(10);

        $totalPesanan = Pesanan::count();

        $pesananMenunggu = Pesanan::where(
            'status_pesanan',
            'menunggu_pembayaran'
        )->count();

        $pesananDibayar = Pesanan::where(
            'status_pesanan',
            'dibayar'
        )->count();

        return view('management.pesanan-terbaru', compact(
            'pesananTerbaru',
            'totalPesanan',
            'pesananMenunggu',
            'pesananDibayar'
        ));
    }
}