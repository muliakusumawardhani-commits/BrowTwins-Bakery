
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan - BrowTwins</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>
<nav class="navbar">
    <a href="{{ url('/') }}" class="logo">BAKERY</a>

    <div class="nav-menu">
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('produk.index') }}">Produk</a>
        <a href="{{ route('keranjang.index') }}">🛒 Keranjang</a>

        @auth
            <span class="user-name">
                {{ auth()->user()->nama }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('register') }}">Daftar</a>
            <a href="{{ route('login') }}">Admin</a>
            <a href="{{ route('login') }}">Management</a>
        @endauth
    </div>
</nav>

<main class="review-page">
    <h1>Status Pesanan</h1>
    <p class="muted">
        Terima kasih telah memesan produk BrowTwins.
        Berikut informasi pesananmu.
    </p>

    @php
        $status = strtolower($pesanan->status_pesanan ?? 'menunggu_pembayaran');

        $statusLabels = [
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'dibayar' => 'Pembayaran Berhasil',
            'gagal' => 'Pembayaran Gagal',
            'dibatalkan' => 'Pesanan Dibatalkan',
            'kedaluwarsa' => 'Pembayaran Kedaluwarsa',
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Pembayaran Berhasil',
            'settlement' => 'Pembayaran Berhasil',
            'cancel' => 'Pesanan Dibatalkan',
            'expire' => 'Pembayaran Kedaluwarsa',
            'deny' => 'Pembayaran Gagal',
        ];

        $statusLabel = $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status));

        $statusClass = match ($status) {
            'dibayar', 'paid', 'settlement' => 'status-paid',
            'gagal', 'failed', 'deny' => 'status-failed',
            'dibatalkan', 'cancel', 'kedaluwarsa', 'expire' => 'status-cancelled',
            default => '',
        };
    @endphp

    <section class="card">
        <h2>Informasi Pembayaran</h2>

        <p>
            <span class="status {{ $statusClass }}">
                {{ $statusLabel }}
            </span>
        </p>

        @if (in_array($status, ['menunggu_pembayaran', 'pending']))
            <p class="muted">
                Pesananmu sedang menunggu konfirmasi pembayaran.
                Jika kamu sudah membayar, tunggu notifikasi dari Midtrans.
            </p>
        @elseif (in_array($status, ['dibayar', 'paid', 'settlement']))
            <p class="muted">
                Pembayaran telah dikonfirmasi. Simpan kode pesanan ini
                untuk referensi saat mengambil pesanan.
            </p>
        @elseif (in_array($status, ['gagal', 'failed', 'deny', 'dibatalkan', 'cancel', 'kedaluwarsa', 'expire']))
            <p class="muted">
                Pembayaran belum selesai. Silakan hubungi admin BrowTwins
                jika kamu memerlukan bantuan.
            </p>
        @else
            <p class="muted">
                Simpan kode pesanan ini untuk referensi.
                Jika status belum jelas, hubungi admin BrowTwins.
            </p>
        @endif

        <div class="row">
            <span>Kode pesanan</span>
            <strong class="row-value">{{ $pesanan->kode_pesanan }}</strong>
        </div>

        <div class="row">
            <span>Tanggal pesanan</span>
            <span class="row-value">
                {{ $pesanan->tanggal_pesanan
                    ? $pesanan->tanggal_pesanan->format('d-m-Y H:i')
                    : '-' }}
            </span>
        </div>

        <div class="row">
            <span>Metode pembayaran</span>
            <span class="row-value">
                {{ ucfirst($pesanan->metode_pembayaran ?? 'Midtrans') }}
            </span>
        </div>

        <div class="row">
            <span>Total pembayaran</span>
            <strong class="row-value">
                Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
            </strong>
        </div>
    </section>

    <section class="card">
        <h2>Data Pelanggan</h2>

        <div class="row">
            <span>Nama</span>
            <span class="row-value">{{ $pesanan->nama_pelanggan ?? '-' }}</span>
        </div>

        <div class="row">
            <span>Nomor telepon</span>
            <span class="row-value">{{ $pesanan->no_hp ?? '-' }}</span>
        </div>
    </section>

    <section class="card">
        <h2>Jadwal Pickup</h2>

        <div class="row">
            <span>Tanggal</span>
            <strong class="row-value">
                {{ $pesanan->tanggal_pickup
                    ? \Illuminate\Support\Carbon::parse($pesanan->tanggal_pickup)->format('d-m-Y')
                    : '-' }}
            </strong>
        </div>

        <div class="row">
            <span>Batch</span>
            <span class="row-value">{{ $pesanan->batch ?? '-' }}</span>
        </div>

        <div class="row">
            <span>Jam</span>
            <span class="row-value">{{ $pesanan->jam_pickup ?? '-' }}</span>
        </div>
    </section>

    <section class="card">
        <h2>Detail Produk</h2>

        @forelse ($pesanan->detailPesanans as $detail)
            <div class="row">
                <div>
                    <div class="product-name">
                        {{ $detail->produk->nama_produk ?? 'Produk' }}
                    </div>
                    <div class="muted">
                        {{ $detail->jumlah }} × Rp
                        {{ number_format((float) $detail->harga, 0, ',', '.') }}
                    </div>
                </div>

                <strong class="row-value">
                    Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                </strong>
            </div>
        @empty
            <p class="muted">Detail produk belum tersedia.</p>
        @endforelse

        <div class="row total">
            <span>Total</span>
            <span>
                Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
            </span>
        </div>
    </section>

    <div class="actions">
        <a href="{{ route('produk.index') }}" class="button primary">
            KEMBALI KE PRODUK
        </a>

        <a href="{{ route('checkout.status', ['kode' => $pesanan->kode_pesanan]) }}"
           class="button secondary">
            MUAT ULANG STATUS
        </a>
    </div>
</main>
</body>
</html>
