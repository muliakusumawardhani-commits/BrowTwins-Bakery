
@extends('layouts.admin')

@section('title', 'Dashboard Admin - BrowTwins')

@section('content')

<main class="admin-produk-page">

    <section class="admin-produk-heading">
        <div>
            <p class="eyebrow">PENGELOLAAN TOKO</p>
            <h1>Kelola Produk</h1>
            <p class="description">
                Kelola katalog produk BrowTwins di sini.
            </p>
        </div>

        <a href="{{ route('admin.produk.create') }}"
           class="admin-produk-btn admin-produk-btn-primary">
            + Tambah Produk
        </a>
    </section>

    @if (session('success'))
        <div class="admin-produk-alert admin-produk-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="admin-produk-alert admin-produk-alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="admin-produk-alert admin-produk-alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-produk-toolbar">
        <span class="admin-produk-count">
            Total {{ $produks->count() }} produk
        </span>
    </div>

    <div class="admin-produk-table-card">
        <div class="admin-produk-table-wrap">

            <table class="admin-produk-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($produks as $produk)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <!-- GAMBAR PRODUK -->
                            <td>

                                @php
                                    $gambarProduk = $produk->gambar;
                                    $lokasiGambar = null;

                                    if ($gambarProduk) {

                                        // Samakan format path Windows dan Laravel.
                                        $pathGambar = str_replace(
                                            '\\',
                                            '/',
                                            $gambarProduk
                                        );

                                        $pathGambar = ltrim($pathGambar, '/');

                                        // Gambar hasil upload Laravel.
                                        if (
                                            \Illuminate\Support\Facades\Storage::disk('public')
                                                ->exists($pathGambar)
                                        ) {
                                            $lokasiGambar = asset(
                                                'storage/' . $pathGambar
                                            );

                                        // Gambar lama di folder public.
                                        } elseif (
                                            file_exists(public_path($pathGambar))
                                        ) {
                                            $lokasiGambar = asset($pathGambar);

                                        // Gambar lama di public/foto.
                                        } elseif (
                                            file_exists(
                                                public_path(
                                                    'foto/' . basename($pathGambar)
                                                )
                                            )
                                        ) {
                                            $lokasiGambar = asset(
                                                'foto/' . basename($pathGambar)
                                            );
                                        }
                                    }
                                @endphp

                                @if ($lokasiGambar)

                                    <img
                                        src="{{ $lokasiGambar }}"
                                        alt="Gambar {{ $produk->nama_produk }}"
                                        class="admin-produk-thumbnail"
                                        loading="lazy"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                                    >

                                    <div
                                        class="admin-produk-no-image"
                                        style="display:none;"
                                    >
                                        Gambar tidak dapat dimuat
                                    </div>

                                @else

                                    <div class="admin-produk-no-image">
                                        Belum ada gambar
                                    </div>

                                @endif

                            </td>

                            <!-- NAMA PRODUK -->
                            <td>
                                <span class="admin-produk-name">
                                    {{ $produk->nama_produk }}
                                </span>
                            </td>

                            <!-- DESKRIPSI -->
                            <td>
                                <div class="admin-produk-description">
                                    {{ $produk->deskripsi ?: '-' }}
                                </div>
                            </td>

                            <!-- HARGA -->
                            <td class="admin-produk-price">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </td>

                            <!-- STOK -->
                            <td>
                                <span class="admin-produk-stock {{ $produk->stok < 1 ? 'admin-produk-stock-empty' : '' }}">
                                    {{ $produk->stok }}
                                </span>
                            </td>

                            <!-- AKSI -->
                            <td>

                                <div class="admin-produk-actions">

                                    <a
                                        href="{{ route('admin.produk.edit', $produk->id_produk) }}"
                                        class="admin-produk-btn admin-produk-btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.produk.destroy', $produk->id_produk) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="admin-produk-btn admin-produk-btn-delete"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">

                                <div class="admin-produk-empty">

                                    <h3>Belum ada produk</h3>

                                    <p>
                                        Tambahkan produk pertama BrowTwins
                                        untuk memulai.
                                    </p>

                                    <a
                                        href="{{ route('admin.produk.create') }}"
                                        class="admin-produk-btn admin-produk-btn-primary"
                                    >
                                        + Tambah Produk
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</main>

@endsection
