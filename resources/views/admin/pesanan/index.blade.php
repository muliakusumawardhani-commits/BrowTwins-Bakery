@extends('layouts.admin')

@section('title', 'Dashboard Admin - BrowTwins')

@section('content')
<body>
<div class="admin-pesanan-page">
    <header class="admin-pesanan-header">
        <div>
            <span class="produk-label">ADMIN PANEL</span>
            <h1>Kelola Pesanan</h1>
            <p>Pantau dan kelola pesanan pelanggan BrowTwins.</p>
        </div>
    </header>

    @if (session('success'))
        <div class="admin-pesanan-alert success">
            {{ session('success') }}
        </div>
    @endif

    <section class="admin-pesanan-table-wrap">
        <div class="admin-pesanan-table-heading">
            <div>
                <h2>Daftar Pesanan</h2>
                <p>Pesanan terbaru ditampilkan terlebih dahulu.</p>
            </div>
        </div>

        <div class="admin-pesanan-table-scroll">
            <table class="admin-pesanan-table">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Jadwal Pickup</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanans as $pesanan)
                        <tr>
                            <td>
                                <strong>
                                    {{ $pesanan->kode_pesanan ?: 'ORD-' . $pesanan->id_pesanan }}
                                </strong>
                            </td>
                            <td>
                                {{ $pesanan->nama_pelanggan ?: ($pesanan->user->nama ?? 'Pelanggan') }}
                                <small class="admin-pesanan-phone">
                                    {{ $pesanan->no_hp ?: '-' }}
                                </small>
                            </td>
                            <td>
                                {{ $pesanan->tanggal_pesanan?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td>
                                {{ $pesanan->tanggal_pickup?->format('d/m/Y') ?? '-' }}
                                <small class="admin-pesanan-phone">
                                    {{ $pesanan->jam_pickup ?: '-' }}
                                </small>
                            </td>
                            <td>
                                Rp{{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="admin-pesanan-status">
                                    {{ $pesanan->status_pesanan }}
                                </span>
                            </td>
                            <td>
                                <a
                                    href="{{ route('admin.pesanan.show', $pesanan->id_pesanan) }}"
                                    class="admin-pesanan-detail-btn"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-pesanan-empty">
                                Belum ada pesanan yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-pesanan-pagination">
            {{ $pesanans->links() }}
        </div>
    </section>
</div>

</body>
@endsection
