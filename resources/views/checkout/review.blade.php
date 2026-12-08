
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Order - BrowTwins</title>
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
    <h1>Review Order</h1>
    <p class="muted">
        Periksa kembali jadwal dan pesananmu sebelum melanjutkan.
    </p>

    {{-- Pesan dari Laravel --}}
    @if (session('error'))
        <div class="notice notice-error" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="notice notice-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="notice notice-error" role="alert">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Jadwal pickup --}}
    <section class="section">
        <h2>Pickup Schedule</h2>

        <div class="schedule-row">
            <div>
                <strong>
                    {{ $jadwal['tanggal'] ?? '-' }}
                </strong>

                <div class="muted">
                    {{ $jadwal['batch'] ?? '-' }}
                    ·
                    {{ $jadwal['jam'] ?? '-' }} WIB
                </div>
            </div>

            <a class="change" href="{{ route('checkout.pickup') }}">
                Change
            </a>
        </div>
    </section>

    {{-- Detail produk --}}
    <section class="section">
        <h2>Order Details</h2>

        @php
            $subtotal = 0;
        @endphp

        @forelse ($keranjang as $item)
            @php
                $jumlah = (int) ($item['jumlah'] ?? 0);
                $harga = (float) ($item['harga'] ?? 0);
                $totalItem = $jumlah * $harga;
                $subtotal += $totalItem;
            @endphp

            <div class="product-row">
                <div>
                    <strong>
                        {{ $item['nama_produk'] ?? 'Produk' }}
                    </strong>

                    <div class="muted">
                        {{ $jumlah }} × Rp
                        {{ number_format($harga, 0, ',', '.') }}
                    </div>
                </div>

                <div class="product-price">
                    Rp {{ number_format($totalItem, 0, ',', '.') }}
                </div>
            </div>
        @empty
            <p class="muted">
                Keranjang masih kosong.
                <a href="{{ route('produk.index') }}">Pilih produk</a>
            </p>
        @endforelse

        <div class="summary-row">
            <span>Total</span>
            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
        </div>

        <p class="muted">
            Total akhir akan dihitung kembali oleh server sebelum pembayaran dibuat.
        </p>
    </section>

    {{-- Data pelanggan dan form pembayaran --}}
    @if (!empty($keranjang) && !empty($jadwal) && !(isset($snapToken) && $snapToken))
        <form
            id="reviewForm"
            action="{{ route('checkout.payment') }}"
            method="POST"
        >
            @csrf

            <section class="section">
                <h2>Customer Details</h2>

                <div class="field">
                    <label for="nama">Nama lengkap</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        minlength="2"
                        maxlength="100"
                        autocomplete="name"
                    >
                </div>

                <div class="field">
                    <label for="telepon">Nomor telepon</label>

                    <input
                        type="tel"
                        id="telepon"
                        name="telepon"
                        value="{{ old('telepon') }}"
                        placeholder="Contoh: 081234567890"
                        required
                        maxlength="25"
                        autocomplete="tel"
                        inputmode="tel"
                        aria-describedby="phoneError phoneHelp"
                    >

                    <div
                        id="phoneError"
                        class="error"
                        role="status"
                        aria-live="polite"
                    ></div>

                    <p id="phoneHelp" class="muted">
                        Gunakan nomor telepon aktif agar pesanan dapat dikonfirmasi.
                    </p>
                </div>
            </section>

            <div class="actions">
                <a
                    href="{{ route('checkout.pickup') }}"
                    class="button secondary"
                >
                    ← KEMBALI
                </a>

                <button
                    id="orderButton"
                    type="submit"
                    class="button primary"
                    disabled
                >
                    ORDER NOW
                </button>
            </div>
        </form>
    @endif

    {{-- Informasi setelah token pembayaran berhasil dibuat --}}
    @if (isset($snapToken) && $snapToken)
        <section class="section">
            <h2>Lanjutkan Pembayaran</h2>

            <p class="muted">
                Pesanan {{ $pesanan->kode_pesanan }} sudah dibuat.
                Selesaikan pembayaran melalui jendela Midtrans.
            </p>

            <button
                type="button"
                id="payButton"
                class="button primary"
            >
                BAYAR SEKARANG
            </button>

            <p class="payment-info">
                Jika jendela pembayaran tertutup, kamu dapat menekan
                tombol BAYAR SEKARANG untuk membukanya kembali.
                Status pembayaran akan diperbarui setelah dikonfirmasi Midtrans.
            </p>
        </section>
    @endif
</main>

{{-- Validasi form --}}
<script>
    const nama = document.getElementById('nama');
    const telepon = document.getElementById('telepon');
    const phoneError = document.getElementById('phoneError');
    const orderButton = document.getElementById('orderButton');
    const reviewForm = document.getElementById('reviewForm');

    function validPhone(value) {
        const normalized = value.replace(/[\s-]/g, '');
        return /^(\+62|62|0)8[0-9]{7,12}$/.test(normalized);
    }

    function validateForm() {
        // Jika form tidak ditampilkan, tidak ada validasi yang diperlukan.
        if (!nama || !telepon || !phoneError || !orderButton) {
            return;
        }

        const nameValid = nama.value.trim().length >= 2;
        const phoneValid = validPhone(telepon.value.trim());

        phoneError.textContent = phoneValid
            ? ''
            : 'Masukkan nomor telepon yang valid, misalnya 081234567890.';

        orderButton.disabled = !(nameValid && phoneValid);
    }

    if (nama && telepon && orderButton && reviewForm) {
        nama.addEventListener('input', validateForm);
        telepon.addEventListener('input', validateForm);

        reviewForm.addEventListener('submit', function () {
            orderButton.disabled = true;
            orderButton.textContent = 'MEMPROSES...';
        });

        validateForm();
    }
</script>

{{-- Midtrans Snap --}}
@if (isset($snapToken) && $snapToken && isset($clientKey) && isset($pesanan))
    <script
        src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ $clientKey }}">
    </script>

    <script>
        const snapToken = @json($snapToken);
        const statusUrl = @json(
            route('checkout.status', ['kode' => $pesanan->kode_pesanan])
        );

        function openMidtransPayment() {
            if (!window.snap) {
                alert(
                    'Jendela pembayaran belum dapat dibuka. ' +
                    'Periksa koneksi internet lalu muat ulang halaman.'
                );
                return;
            }

            window.snap.pay(snapToken, {
                onSuccess: function () {
                    window.location.href = statusUrl;
                },

                onPending: function () {
                    window.location.href = statusUrl;
                },

                onError: function () {
                    alert(
                        'Pembayaran belum berhasil. ' +
                        'Silakan coba kembali.'
                    );
                },

                onClose: function () {
                    // Pesanan tetap menunggu pembayaran.
                    // Pelanggan bisa membuka pembayaran lagi.
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            const payButton = document.getElementById('payButton');

            if (payButton) {
                payButton.addEventListener('click', openMidtransPayment);
            }

            // Buka jendela pembayaran saat halaman pertama kali tampil.
            openMidtransPayment();
        });
    </script>
@endif

</body>
</html>
