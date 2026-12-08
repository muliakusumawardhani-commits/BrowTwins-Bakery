@extends('layouts.admin')

@section('title', 'Dashboard Admin - BrowTwins')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>



<div class="admin-pesanan-page">
    <header class="admin-pesanan-header">
        <div>
            <span class="produk-label">ADMIN PANEL</span>
            <h1>Detail Pesanan</h1>
            <p>
                {{ $pesanan->kode_pesanan ?: 'ORD-' . $pesanan->id_pesanan }}
            </p>
        </div>

        <a href="{{ route('admin.pesanan.index') }}" class="admin-pesanan-detail-btn">
            Kembali
        </a>
    </header>

    @if (session('success'))
        <div class="admin-pesanan-alert success">
            {{ session('success') }}
        </div>
    @endif

    <section class="admin-pesanan-info-grid">
        <div class="admin-pesanan-info-card">
            <h3>Informasi Pelanggan</h3>
            <p><strong>Nama:</strong> {{ $pesanan->nama_pelanggan ?: ($pesanan->user->nama ?? '-') }}</p>
            <p><strong>No. HP:</strong> {{ $pesanan->no_hp ?: '-' }}</p>
            <p><strong>Email:</strong> {{ $pesanan->user->email ?? '-' }}</p>
        </div>

        <div class="admin-pesanan-info-card">
            <h3>Informasi Pickup</h3>
            <p><strong>Tanggal:</strong> {{ $pesanan->tanggal_pickup?->format('d/m/Y') ?? '-' }}</p>
            <p><strong>Jam:</strong> {{ $pesanan->jam_pickup ?: '-' }}</p>
            <p><strong>Batch:</strong> {{ $pesanan->batch ?: '-' }}</p>
        </div>

        <div class="admin-pesanan-info-card">
            <h3>Pembayaran</h3>
            <p><strong>Metode:</strong> {{ $pesanan->metode_pembayaran ?: '-' }}</p>
            <p><strong>Tanggal Pesanan:</strong> {{ $pesanan->tanggal_pesanan?->format('d/m/Y H:i') ?? '-' }}</p>
            <p><strong>Total:</strong> Rp{{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</p>
        </div>
    </section>

    <section class="admin-pesanan-table-wrap">
        <div class="admin-pesanan-table-heading">
            <h2>Produk yang Dipesan</h2>
        </div>

        <div class="admin-pesanan-table-scroll">
            <table class="admin-pesanan-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanan->detailPesanans as $detail)
                        <tr>
                            <td>{{ $detail->produk->nama_produk ?? 'Produk tidak tersedia' }}</td>
                            <td>Rp{{ number_format((float) $detail->harga, 0, ',', '.') }}</td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>Rp{{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="admin-pesanan-empty">
                                Detail produk belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-pesanan-total">
            Total Pesanan:
            <strong>
                Rp{{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
            </strong>
        </div>
    </section>

    <section class="admin-pesanan-info-card admin-pesanan-status-form">
        <h2>Perbarui Status Pesanan</h2>
        <p>Status saat ini: <strong>{{ $pesanan->status_pesanan }}</strong></p>

        <form
            action="{{ route('admin.pesanan.updateStatus', $pesanan->id_pesanan) }}"
            method="POST"
        >
            @csrf
            @method('PATCH')

            <label for="status_pesanan">Status baru</label>
            <select name="status_pesanan" id="status_pesanan" required>
                @foreach (['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai', 'Dibatalkan'] as $status)
                    <option
                        value="{{ $status }}"
                        @selected(old('status_pesanan', $pesanan->status_pesanan) === $status)
                    >
                        {{ $status }}
                    </option>
                @endforeach
            </select>

            @error('status_pesanan')
                <p class="admin-pesanan-error">{{ $message }}</p>
            @enderror

            <button type="submit" class="admin-pesanan-detail-btn">
                Simpan Status
            </button>
        </form>
    </section>
</div>

</body>
</html>
@endsection