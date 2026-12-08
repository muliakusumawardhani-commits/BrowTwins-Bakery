
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pickup Schedule - BrowTwins</title>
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

<main class="schedule-page">

    <div class="heading">
        <h1>Order Now</h1>
        <p>
            <strong>Pickup Schedule</strong><br>
            Select a pickup schedule to load currently available items.
        </p>
    </div>

    <div class="notice">
        <strong>Perhatian:</strong>
        Pemesanan khusus untuk daerah Jabodetabek saja.
    </div>

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data jadwal:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- STEP 1: PILIH JADWAL -->
    <form action="{{ route('keranjang.jadwal') }}" method="POST">
        @csrf

        <section class="section">
            <h2>Step 1 — Choose Pickup Schedule</h2>

            <p class="timezone">
                <strong>Time zone:</strong> WIB (GMT+7)
            </p>

            <div class="field">
                <label for="tanggal">Pickup Date</label>
                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    min="{{ now('Asia/Makassar')->toDateString() }}"
                    value="{{ old('tanggal', $jadwal['tanggal'] ?? '') }}"
                    required
                >
            </div>

            <div class="field">
                <label for="batch">Pickup Batch</label>
                <select id="batch" name="batch" required>
                    <option value="">Pilih batch pickup</option>

                    <option value="Morning"
                        @selected(old('batch', $jadwal['batch'] ?? '') === 'Morning')>
                        Morning — 08:45–12:00
                    </option>

                    <option value="Afternoon"
                        @selected(old('batch', $jadwal['batch'] ?? '') === 'Afternoon')>
                        Afternoon — 14:00–20:00
                    </option>
                </select>
            </div>

            <div class="field">
                <label for="jam">Time Slot</label>
                <select id="jam" name="jam" required>
                    <option value="">Pilih jam pickup</option>

                    @foreach ([
                        '08:45',
                        '10:00',
                        '11:00',
                        '12:00',
                        '14:00',
                        '15:00',
                        '16:00',
                        '17:00',
                        '18:00',
                        '19:00',
                        '20:00'
                    ] as $jam)
                        <option value="{{ $jam }}"
                            @selected(old('jam', $jadwal['jam'] ?? '') === $jam)>
                            {{ $jam }}
                        </option>
                    @endforeach
                </select>

                <p class="help">
                    Pilihan jam ini masih berupa daftar awal.
                    Ketersediaan slot dan kapasitas pickup belum
                    terhubung ke sistem stok jadwal otomatis.
                </p>
            </div>

            <button type="submit" class="button primary">
                SIMPAN JADWAL
            </button>
        </section>
    </form>

    <!-- STEP 2: PRODUK DARI KERANJANG -->
    <section class="section">
        <h2>Step 2 — Select Products</h2>

        <p class="help">
            Produk yang kamu pilih sebelumnya akan ditampilkan di sini.
            Kamu tidak perlu menambahkannya lagi.
        </p>

        @php
            $subtotal = 0;
        @endphp

        @foreach ($keranjang as $item)
            @php
                $jumlah = (int) $item['jumlah'];
                $harga = (float) $item['harga'];
                $totalItem = $harga * $jumlah;
                $subtotal += $totalItem;
            @endphp

            <div class="product">
                <div>
                    <div class="product-name">
                        {{ $item['nama_produk'] }}
                    </div>

                    <div class="product-detail">
                        Jumlah: {{ $jumlah }}<br>
                        Harga satuan:
                        Rp {{ number_format($harga, 0, ',', '.') }}
                    </div>
                </div>

                <div class="product-price">
                    Rp {{ number_format($totalItem, 0, ',', '.') }}
                </div>
            </div>
        @endforeach

        <div class="total">
            <span>Subtotal</span>
            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
        </div>
    </section>

<div class="actions">
    <a href="{{ route('keranjang.index') }}"
       class="button secondary">
        ← KEMBALI KE KERANJANG
    </a>

    <a href="{{ route('checkout.review') }}"
       class="button primary">
        LANJUTKAN →
    </a>
</div>
</main>

<script>
    function lanjutReview() {
        const tanggal = document.getElementById('tanggal').value;
        const batch = document.getElementById('batch').value;
        const jam = document.getElementById('jam').value;

        if (!tanggal || !batch || !jam) {
            alert('Silakan pilih tanggal, batch, dan jam pickup terlebih dahulu.');
            document.getElementById('tanggal').focus();
            return;
        }

        alert('Jadwal sudah dipilih. Klik SIMPAN JADWAL terlebih dahulu sebelum melanjutkan.');
    }
</script>

</body>
</html>
