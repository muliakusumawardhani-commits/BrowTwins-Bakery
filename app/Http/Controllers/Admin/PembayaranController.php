<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::query()
            ->select([
                'id_pesanan',
                'kode_pesanan',
                'nama_pelanggan',
                'tanggal_pesanan',
                'total_harga',
                'metode_pembayaran',
                'status_pesanan',
                'midtrans_transaction_id',
            ]);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kode_pesanan', 'like', "%{$cari}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$cari}%");
            });
        }

        $pembayarans = $query
            ->orderByDesc('tanggal_pesanan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pembayaran.index', compact('pembayarans'));
    }
}
