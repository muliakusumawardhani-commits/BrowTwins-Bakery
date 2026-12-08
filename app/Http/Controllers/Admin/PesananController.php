<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with('user')
            ->orderByDesc('tanggal_pesanan')
            ->paginate(10);

        return view('admin.pesanan.index', compact('pesanans'));
    }

    public function show(string $id)
    {
        $pesanan = Pesanan::with([
            'user',
            'detailPesanans.produk',
        ])->findOrFail($id);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status_pesanan' => [
                'required',
                Rule::in([
                    'Menunggu',
                    'Diproses',
                    'Siap Diambil',
                    'Selesai',
                    'Dibatalkan',
                ]),
            ],
        ]);

        $pesanan = Pesanan::findOrFail($id);

        $pesanan->status_pesanan = $validated['status_pesanan'];
        $pesanan->save();

        return redirect()
            ->route('admin.pesanan.show', $pesanan->id_pesanan)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
