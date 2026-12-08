<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::orderBy('nama_produk')->get();

        return view('admin.produk.index', compact('produks'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAH PRODUK
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Simpan foto langsung ke public/foto.
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');

            $namaFile = Str::uuid() . '.' . $file->extension();

            $file->move(
                public_path('foto'),
                $namaFile
            );

            // Path ini otomatis disimpan ke database.
            $validated['gambar'] = 'foto/' . $namaFile;
        }

        try {
            Produk::create($validated);
        } catch (\Throwable $e) {
            // Jika penyimpanan database gagal,
            // hapus foto baru yang telanjur di-upload.
            if (
                !empty($validated['gambar']) &&
                str_starts_with($validated['gambar'], 'foto/')
            ) {
                $path = public_path($validated['gambar']);

                if (is_file($path)) {
                    unlink($path);
                }
            }

            throw $e;
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT PRODUK
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $produk = Produk::findOrFail($id);

        return view('admin.produk.edit', compact('produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PRODUK
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $pathGambarLama = $produk->gambar;
        $pathGambarBaru = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');

            $namaFile = Str::uuid() . '.' . $file->extension();

            $file->move(
                public_path('foto'),
                $namaFile
            );

            $pathGambarBaru = 'foto/' . $namaFile;
            $validated['gambar'] = $pathGambarBaru;
        } else {
            // Jangan mengubah gambar jika tidak ada upload baru.
            unset($validated['gambar']);
        }

        try {
            $produk->update($validated);
        } catch (\Throwable $e) {
            if ($pathGambarBaru) {
                $path = public_path($pathGambarBaru);

                if (is_file($path)) {
                    unlink($path);
                }
            }

            throw $e;
        }

        // Demi keamanan, tidak menghapus gambar lama otomatis.
        // Ini menjaga foto lama yang mungkin digunakan produk lain.

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS PRODUK
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->detailPesanans()->exists()) {
            return redirect()
                ->route('admin.produk.index')
                ->with(
                    'error',
                    'Produk memiliki riwayat pesanan sehingga tidak dapat dihapus.'
                );
        }

        $pathGambar = $produk->gambar;

        $produk->delete();

        // Hanya hapus file lama dari storage publik Laravel.
        // File pada public/foto tidak dihapus agar foto produk
        // lain tidak ikut hilang secara tidak sengaja.
        if (
            $pathGambar &&
            !str_starts_with(str_replace('\\', '/', $pathGambar), 'foto/') &&
            Storage::disk('public')->exists($pathGambar)
        ) {
            Storage::disk('public')->delete($pathGambar);
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
