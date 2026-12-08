@extends('layouts.admin')

@section('title', 'Dashboard Admin - BrowTwins')

@section('content')
<body>

<div class="admin-layout">

    <main class="admin-content">

        <section class="admin-heading">
            <p>PANEL ADMIN</p>
            <h1>Kelola Pembayaran</h1>
            <p>Lihat informasi transaksi pelanggan BrowTwins.</p>
        </section>

        @if (session('success'))
            <p>{{ session('success') }}</p>
        @endif

        <form method="GET"
              action="{{ route('admin.pembayaran.index') }}"
              class="user-toolbar">

            <input
                type="text"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari kode pesanan atau nama pelanggan"
                class="user-search"
            >

            <button type="submit">Cari</button>

            @if (request('cari'))
                <a href="{{ route('admin.pembayaran.index') }}">Reset</a>
            @endif
        </form>

        <div class="user-table-card">
            <div style="overflow-x: auto;">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Status Pesanan</th>
                            <th>ID Transaksi</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pembayarans as $pembayaran)
                            <tr>
                                <td>
                                    {{ $pembayaran->kode_pesanan
                                        ?: 'ORD-' . $pembayaran->id_pesanan }}
                                </td>

                                <td>
                                    {{ $pembayaran->nama_pelanggan ?: '—' }}
                                </td>

                                <td>
                                    {{ $pembayaran->tanggal_pesanan
                                        ? \Carbon\Carbon::parse($pembayaran->tanggal_pesanan)->format('d-m-Y H:i')
                                        : '—' }}
                                </td>

                                <td>
                                    Rp {{ number_format((float) $pembayaran->total_harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $pembayaran->metode_pembayaran ?: 'Belum dipilih' }}
                                </td>

                                <td>
                                    {{ $pembayaran->status_pesanan ?: 'Belum tersedia' }}
                                </td>

                                <td>
                                    {{ $pembayaran->midtrans_transaction_id ?: 'Belum tersedia' }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.pesanan.show', $pembayaran->id_pesanan) }}">
                                        Lihat Pesanan
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">Belum ada data transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="padding: 20px;">
                {{ $pembayarans->links() }}
            </div>
        </div>

    </main>
</div>

</body>
@endsection
        