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
        <h1>Tambah Produk</h1>
        <p class="admin-form-description">
            Tambahkan produk baru ke dalam katalog BrowTwins.
        </p>
    </section>

    @if (session('success'))
        <div class="admin-produk-alert admin-produk-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="admin-produk-alert admin-produk-alert-error">
            <strong>Produk belum dapat disimpan. Periksa data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="admin-form-card">

        <div class="admin-form-card-heading">
            <div class="admin-form-icon">+</div>
            <div>
                <h2>Informasi Produk Baru</h2>
                <p>Lengkapi informasi produk sebelum menyimpannya.</p>
            </div>
        </div>

        <form
        action="{{ route('admin.produk.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="admin-product-form"
        >
            @csrf

            <div class="admin-form-field">
                <label for="nama_produk">Nama Produk <span>*</span></label>
                <input
                    type="text"
                    id="nama_produk"
                    name="nama_produk"
                    value="{{ old('nama_produk') }}"
                    placeholder="Contoh: Brownies Cokelat"
                    maxlength="255"
                    required
                >
                @error('nama_produk')
                    <small class="admin-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-field">
                <label for="deskripsi">Deskripsi Produk</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="5"
                    placeholder="Jelaskan rasa, ukuran, bahan, atau keunggulan produk..."
                >{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small class="admin-form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="admin-form-grid">
                <div class="admin-form-field">
                    <label for="harga">Harga (Rp) <span>*</span></label>
                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        value="{{ old('harga') }}"
                        placeholder="Contoh: 25000"
                        min="0"
                        step="1"
                        required
                    >
                    <small class="admin-form-hint">
                        Masukkan angka tanpa titik atau Rp.
                    </small>
                    @error('harga')
                        <small class="admin-form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="admin-form-field">
                    <label for="stok">Stok Produk <span>*</span></label>
                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        value="{{ old('stok') }}"
                        placeholder="Contoh: 20"
                        min="0"
                        step="1"
                        required
                    >
                    <small class="admin-form-hint">
                        Masukkan jumlah stok yang tersedia.
                    </small>
                    @error('stok')
                        <small class="admin-form-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>

           
                <div class="admin-form-field">
                    <label for="gambar">Gambar Produk</label>
                    
                    <div class="admin-upload-box">
                        <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >
                    
                    <label for="gambar" class="admin-upload-label">
                        <span class="admin-upload-icon">↑</span>
                        <span class="admin-upload-title">Pilih gambar produk</span>
                        <span class="admin-upload-description">
                            Format JPG, PNG, atau WEBP · Maksimal 2 MB
                        </span>
                    </label>
                
                </div>
                
                @error('gambar')
                <small class="admin-form-error">{{ $message }}</small>
                @enderror
            </div>


            <div class="admin-form-note">
                <strong>Catatan:</strong>
                Kolom bertanda <span>*</span> wajib diisi. Pastikan harga dan stok sudah benar sebelum menyimpan produk.
            </div>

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
                    + Simpan Produk
                </button>
            </div>

        </form>
    </section>

</main>

</body>
</html>
@endsection