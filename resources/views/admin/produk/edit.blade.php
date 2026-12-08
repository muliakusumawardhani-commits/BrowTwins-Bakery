
@extends('layouts.admin')

@section('title', 'Dashboard Admin - BrowTwins')

@section('content')
<body>

<nav class="navbar">
    <a href="{{ route('admin.dashboard') }}" class="logo">
        BrowTwins Admin
    </a>

    <div class="nav-menu">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</nav>

<main class="admin-form-page">

    <section class="admin-form-heading">
        <a href="{{ route('admin.produk.index') }}" class="admin-form-back">
            &larr; Kembali ke Kelola Produk
        </a>

        <p class="admin-form-eyebrow">PENGELOLAAN TOKO</p>
        <h1>Edit Produk</h1>
        <p class="admin-form-description">
            Perbarui informasi produk BrowTwins agar katalog tetap akurat.
        </p>
    </section>

    @if (session('success'))
        <div class="admin-produk-alert admin-produk-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="admin-produk-alert admin-produk-alert-error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="admin-form-card">

        <div class="admin-form-card-heading">
            <div class="admin-form-icon">✎</div>
            <div>
                <h2>Informasi Produk</h2>
                <p>Ubah detail produk pada formulir di bawah ini.</p>
            </div>
        </div>

        <form
            action="{{ route('admin.produk.update', $produk->id_produk) }}"
            method="POST"
            enctype="multipart/form-data"
            class="admin-product-form"
        >
            @csrf
            @method('PUT')

            <!-- NAMA PRODUK -->
            <div class="admin-form-field">
                <label for="nama_produk">
                    Nama Produk <span>*</span>
                </label>

                <input
                    type="text"
                    id="nama_produk"
                    name="nama_produk"
                    value="{{ old('nama_produk', $produk->nama_produk) }}"
                    placeholder="Contoh: Brownies Cokelat"
                    maxlength="255"
                    required
                >

                @error('nama_produk')
                    <small class="admin-form-error">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <!-- DESKRIPSI PRODUK -->
            <div class="admin-form-field">
                <label for="deskripsi">
                    Deskripsi Produk
                </label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="5"
                    placeholder="Tuliskan deskripsi produk..."
                >{{ old('deskripsi', $produk->deskripsi) }}</textarea>

                @error('deskripsi')
                    <small class="admin-form-error">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <!-- HARGA DAN STOK -->
            <div class="admin-form-grid">

                <div class="admin-form-field">
                    <label for="harga">
                        Harga (Rp) <span>*</span>
                    </label>

                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        value="{{ old('harga', $produk->harga) }}"
                        placeholder="Contoh: 25000"
                        min="0"
                        step="1"
                        required
                    >

                    <small class="admin-form-hint">
                        Masukkan angka tanpa titik atau Rp.
                    </small>

                    @error('harga')
                        <small class="admin-form-error">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="admin-form-field">
                    <label for="stok">
                        Stok Produk <span>*</span>
                    </label>

                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        value="{{ old('stok', $produk->stok) }}"
                        placeholder="Contoh: 20"
                        min="0"
                        step="1"
                        required
                    >

                    <small class="admin-form-hint">
                        Jumlah stok yang tersedia.
                    </small>

                    @error('stok')
                        <small class="admin-form-error">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

            </div>

            <!-- FOTO PRODUK -->
            <div class="admin-form-field">

                <label for="gambar">
                    Foto Produk
                </label>

                @php
                    $gambarLama = $produk->gambar;
                    $urlGambar = null;

                    if ($gambarLama) {
                        $pathGambar = str_replace('\\', '/', $gambarLama);

                        if (
                            \Illuminate\Support\Facades\Storage::disk('public')
                                ->exists($pathGambar)
                        ) {
                            $urlGambar = asset('storage/' . $pathGambar);

                        } elseif (file_exists(public_path($pathGambar))) {
                            $urlGambar = asset($pathGambar);

                        } elseif (
                            file_exists(
                                public_path('foto/' . basename($pathGambar))
                            )
                        ) {
                            $urlGambar = asset(
                                'foto/' . basename($pathGambar)
                            );
                        }
                    }
                @endphp

                <!-- FOTO LAMA -->
                @if ($urlGambar)

                    <div style="margin: 15px 0;">

                        <p style="
                            margin-bottom: 10px;
                            font-weight: 600;
                            color: #654031;
                        ">
                            Foto Produk Saat Ini:
                        </p>

                        <img
                            src="{{ $urlGambar }}"
                            alt="{{ $produk->nama_produk }}"
                            style="
                                width: 180px;
                                height: 180px;
                                object-fit: cover;
                                border-radius: 12px;
                                border: 1px solid #e5d5cc;
                            "
                        >

                    </div>

                @endif

                <!-- PILIH FOTO BARU -->
                <input
                    type="file"
                    id="gambar"
                    name="gambar"
                    accept=".jpg,.jpeg,.png,.webp"
                    style="
                        width: 100%;
                        padding: 14px;
                        border: 1px solid #e5d5cc;
                        border-radius: 10px;
                        background: #fffaf7;
                        box-sizing: border-box;
                    "
                >

                <small class="admin-form-hint">
                    Pilih gambar JPG, JPEG, PNG, atau WEBP.
                    Maksimal 2 MB.
                    Kosongkan jika tidak ingin mengganti foto produk.
                </small>

                @error('gambar')
                    <small class="admin-form-error">
                        {{ $message }}
                    </small>
                @enderror

                <!-- PREVIEW FOTO BARU -->
                <div
                    id="previewContainer"
                    style="display:none; margin-top:15px;"
                >
                    <p style="
                        margin-bottom:10px;
                        font-weight:600;
                        color:#654031;
                    ">
                        Preview Foto Baru:
                    </p>

                    <img
                        id="previewGambar"
                        alt="Preview gambar baru"
                        style="
                            width:180px;
                            height:180px;
                            object-fit:cover;
                            border-radius:12px;
                            border:1px solid #e5d5cc;
                        "
                    >
                </div>

            </div>

            <!-- CATATAN -->
            <div class="admin-form-note">
                <strong>Catatan:</strong>
                Kolom bertanda <span>*</span> wajib diisi.
                Pastikan harga dan stok sudah benar sebelum menyimpan.
            </div>

            <!-- TOMBOL -->
            <div class="admin-form-actions">

                <a
                    href="{{ route('admin.produk.index') }}"
                    class="admin-produk-btn admin-form-cancel"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="admin-produk-btn admin-produk-btn-primary"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputGambar = document.getElementById('gambar');
    const previewContainer = document.getElementById('previewContainer');
    const previewGambar = document.getElementById('previewGambar');

    let previewUrl = null;

    inputGambar.addEventListener('change', function () {

        const file = this.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (file && file.type.startsWith('image/')) {

            previewUrl = URL.createObjectURL(file);

            previewGambar.src = previewUrl;
            previewContainer.style.display = 'block';

        } else {

            previewGambar.removeAttribute('src');
            previewContainer.style.display = 'none';

        }

    });

});
</script>

</body>
</html>
@endsection
