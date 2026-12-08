<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class KeranjangController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN KERANJANG
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $keranjang = session()->get('keranjang', []);

        $jadwal = session()->get('jadwal_pickup', null);

        return view('keranjang.index', compact(
            'keranjang',
            'jadwal'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | TAMBAH PRODUK
    |--------------------------------------------------------------------------
    */

    
public function tambah(Request $request, $id)
{
    $produk = Produk::findOrFail($id);

    $request->validate([
        'jumlah' => 'nullable|integer|min:1',
        'aksi' => 'nullable|in:keranjang,beli',
    ]);

    $jumlah = $request->filled('jumlah')
        ? (int) $request->jumlah
        : 1;

    if ($produk->stok < 1) {
        return back()->with(
            'error',
            'Stok produk sedang habis.'
        );
    }

    $keranjang = session()->get('keranjang', []);

    $jumlahSebelumnya = isset($keranjang[$id])
        ? (int) $keranjang[$id]['jumlah']
        : 0;

    $totalJumlah = $jumlahSebelumnya + $jumlah;

    if ($totalJumlah > $produk->stok) {
        return back()->with(
            'error',
            'Jumlah melebihi stok tersedia. Stok saat ini: ' .
            $produk->stok
        );
    }

    if (isset($keranjang[$id])) {

        $keranjang[$id]['jumlah'] = $totalJumlah;

    } else {

        $keranjang[$id] = [
            'id_produk' => $produk->id_produk,
            'nama_produk' => $produk->nama_produk,
            'harga' => $produk->harga,
            'gambar' => $produk->gambar,
            'deskripsi' => $produk->deskripsi,
            'jumlah' => $jumlah,
        ];

    }

    session()->put('keranjang', $keranjang);

    // BELI SEKARANG:
    // Langsung buka halaman keranjang.
    if ($request->input('aksi') === 'beli') {

        return redirect()
            ->route('keranjang.index');

    }

    // MASUKKAN KERANJANG:
    // Tetap di halaman detail produk.
    return redirect()
        ->route('produk.show', $id)
        ->with(
            'success',
            $produk->nama_produk .
            ' berhasil dimasukkan ke keranjang.'
        );
}



    /*
    |--------------------------------------------------------------------------
    | UPDATE JUMLAH
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        // Validasi jumlah yang dikirim dari halaman keranjang.
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $keranjang = session()->get('keranjang', []);

        // Periksa apakah produk tersedia di keranjang.
        if (!isset($keranjang[$id])) {
            return redirect()
                ->route('keranjang.index')
                ->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        // Ambil data produk dari database.
        $produk = Produk::findOrFail($id);

        $jumlah = (int) $request->jumlah;

        // Periksa stok produk.
        if ($produk->stok < 1) {
            return back()->with(
                'error',
                'Stok ' . $produk->nama_produk . ' sudah habis.'
            );
        }

        // Pastikan jumlah tidak melebihi stok.
        if ($jumlah > $produk->stok) {
            return back()->with(
                'error',
                'Jumlah melebihi stok tersedia. Stok saat ini: ' . $produk->stok
            );
        }

        // Simpan jumlah terbaru ke keranjang.
        $keranjang[$id]['jumlah'] = $jumlah;

        session()->put('keranjang', $keranjang);

        return redirect()
            ->route('keranjang.index')
            ->with('success', 'Jumlah produk berhasil diperbarui.');
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS PRODUK
    |--------------------------------------------------------------------------
    */

    public function hapus($id)
    {
        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$id])) {

            unset($keranjang[$id]);

            session()->put('keranjang', $keranjang);

            return redirect()
                ->route('keranjang.index')
                ->with('success', 'Produk berhasil dihapus dari keranjang.');
        }

        return redirect()
            ->route('keranjang.index')
            ->with('error', 'Produk tidak ditemukan di keranjang.');
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN JADWAL PICKUP
    |--------------------------------------------------------------------------
    */

    public function jadwal(Request $request)
    {
        $request->validate([

            'tanggal' => [
                'required',
                'date'
            ],

            'batch' => [
                'required',
                'string'
            ],

            'jam' => [
                'required',
                'string'
            ],

        ]);


        session()->put(
            'jadwal_pickup',
            [

                'tanggal' =>
                    $request->tanggal,

                'batch' =>
                    $request->batch,

                'jam' =>
                    $request->jam,

            ]
        );


        return back()->with(
            'success',
            'Jadwal pickup berhasil dipilih.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN PICKUP
    |--------------------------------------------------------------------------
    */

    public function pickup()
    {
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()
                ->route('keranjang.index')
                ->with('error', 'Keranjang masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $jadwal = session()->get('jadwal_pickup');

        return view('checkout.pickup', compact('keranjang', 'jadwal'));
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN REVIEW
    |--------------------------------------------------------------------------
    */

    public function review()
    {
        $keranjang = session()->get('keranjang', []);
        $jadwal = session()->get('jadwal_pickup');

        if (empty($keranjang)) {
            return redirect()
                ->route('keranjang.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        if (empty($jadwal)) {
            return redirect()
                ->route('checkout.pickup')
                ->with('error', 'Silakan pilih jadwal pickup terlebih dahulu.');
        }

        return view('checkout.review', compact('keranjang', 'jadwal'));
    }


    /*
    |--------------------------------------------------------------------------
    | BUAT PEMBAYARAN MIDTRANS
    |--------------------------------------------------------------------------
    */

    public function buatPembayaran(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login sebelum melakukan checkout.');
        }

        $data = $request->validate([
            'nama' => ['required', 'string', 'min:2', 'max:100'],
            'telepon' => ['required', 'string', 'max:25'],
        ]);

        $keranjang = session()->get('keranjang', []);
        $jadwal = session()->get('jadwal_pickup');

        if (empty($keranjang) || empty($jadwal)) {
            return redirect()->route('checkout.review')
                ->with('error', 'Keranjang atau jadwal pickup belum lengkap.');
        }

        $serverKey = config('services.midtrans.server_key');
        $clientKey = config('services.midtrans.client_key');

        if (!$serverKey || !$clientKey) {
            return back()->with('error', 'Konfigurasi Midtrans belum lengkap.');
        }

        try {
            Config::$serverKey = $serverKey;
            Config::$isProduction = (bool) config('services.midtrans.is_production', false);
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $items = [];
            $total = 0;

            foreach ($keranjang as $item) {
                $produk = Produk::findOrFail($item['id_produk']);
                $jumlah = (int) ($item['jumlah'] ?? 0);

                if ($jumlah < 1) {
                    return back()->with('error', 'Jumlah produk tidak valid.');
                }

                if ($jumlah > $produk->stok) {
                    return back()->with(
                        'error',
                        'Stok ' . $produk->nama_produk . ' tidak mencukupi.'
                    );
                }

                $harga = (int) round((float) $produk->harga);
                $subtotal = $harga * $jumlah;
                $total += $subtotal;

                $items[] = [
                    'produk' => $produk,
                    'jumlah' => $jumlah,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ];
            }

            if ($total < 1) {
                return back()->with('error', 'Total pembayaran tidak valid.');
            }

            $kode = 'BT-' . strtoupper(Str::random(12));

            $pesanan = DB::transaction(function () use (
                $data, $jadwal, $items, $total, $kode
            ) {
                $pesanan = Pesanan::create([
                    'kode_pesanan' => $kode,
                    'id_user' => Auth::user()->id_user,
                    'nama_pelanggan' => $data['nama'],
                    'no_hp' => $data['telepon'],
                    'tanggal_pesanan' => now(),
                    'tanggal_pickup' => $jadwal['tanggal'],
                    'batch' => $jadwal['batch'],
                    'jam_pickup' => $jadwal['jam'],
                    'total_harga' => $total,
                    'status_pesanan' => 'menunggu_pembayaran',
                    'metode_pembayaran' => 'midtrans',
                ]);

                foreach ($items as $item) {
                    DetailPesanan::create([
                        'id_pesanan' => $pesanan->id_pesanan,
                        'id_produk' => $item['produk']->id_produk,
                        'jumlah' => $item['jumlah'],
                        'harga' => $item['harga'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                return $pesanan;
            });

            $midtransItems = [];

            foreach ($items as $item) {
                $midtransItems[] = [
                    'id' => (string) $item['produk']->id_produk,
                    'price' => $item['harga'],
                    'quantity' => $item['jumlah'],
                    'name' => substr($item['produk']->nama_produk, 0, 50),
                ];
            }

            $snapToken = Snap::getSnapToken([
                'transaction_details' => [
                    'order_id' => $pesanan->kode_pesanan,
                    'gross_amount' => $total,
                ],
                'customer_details' => [
                    'first_name' => $data['nama'],
                    'phone' => $data['telepon'],
                ],
                'item_details' => $midtransItems,
            ]);

            $pesanan->update(['snap_token' => $snapToken]);

            return view('checkout.review', [
                'keranjang' => $keranjang,
                'jadwal' => $jadwal,
                'snapToken' => $snapToken,
                'clientKey' => $clientKey,
                'pesanan' => $pesanan,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('checkout.review')
                ->with('error', 'Pembayaran belum berhasil disiapkan. Silakan coba lagi.');
        }
    }


    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI MIDTRANS
    |--------------------------------------------------------------------------
    */

    public function notifikasiMidtrans(Request $request)
    {
        try {
            Config::$serverKey = config('services.midtrans.server_key');
            Config::$isProduction = (bool) config('services.midtrans.is_production', false);

            $notification = new Notification();

            $pesanan = Pesanan::where(
                'kode_pesanan',
                $notification->order_id
            )->firstOrFail();

            $status = $notification->transaction_status;
            $jenis = $notification->fraud_status ?? null;

            if (
                $status === 'settlement' ||
                ($status === 'capture' && $jenis === 'accept')
            ) {
                $pesanan->status_pesanan = 'dibayar';

            } elseif ($status === 'pending') {

                $pesanan->status_pesanan = 'menunggu_pembayaran';

            } elseif ($status === 'deny') {

                $pesanan->status_pesanan = 'gagal';

            } elseif ($status === 'cancel') {

                $pesanan->status_pesanan = 'dibatalkan';

            } elseif ($status === 'expire') {

                $pesanan->status_pesanan = 'kedaluwarsa';
            }

            $pesanan->midtrans_transaction_id =
                $notification->transaction_id ?? $pesanan->midtrans_transaction_id;

            $pesanan->save();

            return response()->json(['message' => 'Notifikasi diproses']);

        } catch (\Throwable $e) {

            report($e);

            return response()->json(['message' => 'Notifikasi gagal diproses'], 500);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    public function statusPembayaran($kode)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode)
            ->where('id_user', Auth::user()->id_user)
            ->with('detailPesanans.produk')
            ->firstOrFail();

        return view('checkout.status', compact('pesanan'));
    }

}
