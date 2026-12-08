
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>{{ $produk->nama_produk }} - BrowTwins</title>

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

    <style>
        body {
            background: #f8f5f2;
            color: #333;
        }

        .detail-container {
            max-width: 1100px;
            margin: 45px auto;
            padding: 35px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }

        .detail-produk {
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            gap: 45px;
            align-items: start;
        }

        .detail-gambar {
            width: 100%;
            overflow: hidden;
            border-radius: 12px;
            background: #f5f0eb;
        }

        .detail-gambar img {
            display: block;
            width: 100%;
            height: 420px;
            object-fit: cover;
        }

        .detail-info h1 {
            font-size: 30px;
            color: #4b302b;
            margin-bottom: 15px;
        }

        .detail-deskripsi {
            color: #777;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .detail-harga {
            font-size: 29px;
            font-weight: bold;
            color: #795548;
            background: #f8f3ef;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 22px;
        }

        .detail-stok {
            margin-bottom: 25px;
            font-size: 14px;
        }

        .stok-tersedia {
            color: #268343;
            font-weight: bold;
        }

        .stok-habis {
            color: #c62828;
            font-weight: bold;
        }

        .quantity-label {
            font-weight: bold;
            color: #4b302b;
        }

        .kuantitas {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 15px 0 25px;
        }

        .kuantitas button {
            width: 42px;
            height: 42px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 22px;
            cursor: pointer;
        }

        .kuantitas button:hover {
            background: #f5ece7;
        }

        .kuantitas button:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .kuantitas input {
            width: 65px;
            height: 42px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 17px;
        }

        .info-stok {
            font-size: 13px;
            color: #777;
        }

        .subtotal-box {
            margin-bottom: 25px;
            padding: 15px;
            background: #faf7f5;
            border-radius: 8px;
        }

        .subtotal-box p {
            font-size: 13px;
            color: #777;
            margin-bottom: 6px;
        }

        .subtotal-box strong {
            font-size: 22px;
            color: #4b302b;
        }

        .tombol-beli {
            display: flex;
            gap: 12px;
        }

        .tombol-beli button {
            flex: 1;
            padding: 15px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-keranjang {
            color: #795548;
            background: #f9f1ec;
            border: 1px solid #795548;
        }

        .btn-keranjang:hover {
            background: #ecded6;
        }

        .btn-beli {
            color: white;
            background: #795548;
            border: 1px solid #795548;
        }

        .btn-beli:hover {
            background: #4b302b;
        }

        .tombol-beli button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .kembali {
            display: inline-block;
            margin-top: 28px;
            text-decoration: none;
            color: #795548;
            font-size: 14px;
        }

        .alert-success {
            padding: 14px;
            background: #e7f5e9;
            color: #267341;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            padding: 14px;
            background: #fff0ed;
            color: #a94442;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .detail-container {
                margin: 20px 15px;
                padding: 20px;
            }

            .detail-produk {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .detail-gambar img {
                height: 300px;
            }

            .detail-info h1 {
                font-size: 24px;
            }

            .tombol-beli {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="detail-container">

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="detail-produk">

        <!-- FOTO PRODUK -->
        <div class="detail-gambar">

            
@php
    $gambar = $produk->gambar;
    $urlGambar = null;

    if ($gambar) {
        // Samakan format garis miring
        $gambar = str_replace('\\', '/', $gambar);

        // Cek folder storage/public
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($gambar)) {
            $urlGambar = asset('storage/' . $gambar);
        }

        // Cek folder public
        elseif (file_exists(public_path($gambar))) {
            $urlGambar = asset($gambar);
        }

        // Cek folder public/foto
        elseif (file_exists(public_path('foto/' . basename($gambar)))) {
            $urlGambar = asset('foto/' . basename($gambar));
        }
    }
@endphp

<div class="detail-gambar">

    @if ($urlGambar)
        <img
            src="{{ $urlGambar }}"
            alt="{{ $produk->nama_produk }}"
        >
    @else
        <p>Foto produk belum tersedia.</p>
    @endif

</div>


        </div>

        <!-- INFORMASI PRODUK -->
        <div class="detail-info">

            <h1>{{ $produk->nama_produk }}</h1>

            <p class="detail-deskripsi">
                {{ $produk->deskripsi }}
            </p>

            <!-- HARGA -->
            <div class="detail-harga">
                Rp {{ number_format($produk->harga, 0, ',', '.') }}
            </div>

            <!-- STOK -->
            <div class="detail-stok">

                @if($produk->stok > 0)

                    <span class="stok-tersedia">
                        ● Stok tersedia: {{ $produk->stok }}
                    </span>

                @else

                    <span class="stok-habis">
                        ● Stok Habis
                    </span>

                @endif

            </div>

            <!-- FORM PEMBELIAN -->
            <form
                action="{{ route('keranjang.tambah', $produk->id_produk) }}"
                method="POST"
            >
                @csrf

                <label class="quantity-label">
                    Kuantitas
                </label>

                <div class="kuantitas">

                    <button
                        type="button"
                        id="btnMinus"
                        onclick="ubahJumlah(-1)"
                    >
                        −
                    </button>

                    <input
                        type="number"
                        id="jumlah"
                        name="jumlah"
                        value="{{ $produk->stok > 0 ? 1 : 0 }}"
                        min="1"
                        max="{{ $produk->stok }}"
                        readonly
                    >

                    <button
                        type="button"
                        id="btnPlus"
                        onclick="ubahJumlah(1)"
                    >
                        +
                    </button>

                    <span class="info-stok">
                        {{ $produk->stok }} tersedia
                    </span>

                </div>

                <!-- SUBTOTAL -->
                <div class="subtotal-box">

                    <p>Subtotal</p>

                    <strong id="subtotal">
                        Rp {{ number_format($produk->stok > 0 ? $produk->harga : 0, 0, ',', '.') }}
                    </strong>

                </div>

                <!-- TOMBOL -->
                <div class="tombol-beli">

                    <button
                        type="submit"
                        name="aksi"
                        value="keranjang"
                        class="btn-keranjang"
                        {{ $produk->stok < 1 ? 'disabled' : '' }}
                    >
                        🛒 Masukkan Keranjang
                    </button>

                    <button
                        type="submit"
                        name="aksi"
                        value="beli"
                        class="btn-beli"
                        {{ $produk->stok < 1 ? 'disabled' : '' }}
                    >
                        Beli Sekarang
                    </button>

                </div>

            </form>

            <a
                href="{{ route('produk.index') }}"
                class="kembali"
            >
                ← Kembali ke Produk
            </a>

        </div>

    </div>

</div>

<script>
    const hargaProduk = @json((float) $produk->harga);

    const inputJumlah = document.getElementById('jumlah');
    const subtotal = document.getElementById('subtotal');

    const btnMinus = document.getElementById('btnMinus');
    const btnPlus = document.getElementById('btnPlus');

    function ubahJumlah(perubahan) {

        const minimum = 1;
        const maksimum = parseInt(inputJumlah.max);

        if (maksimum < 1) return;

        let jumlah = parseInt(inputJumlah.value) || 1;

        jumlah = jumlah + perubahan;

        if (jumlah < minimum) jumlah = minimum;
        if (jumlah > maksimum) jumlah = maksimum;

        inputJumlah.value = jumlah;

        updateSubtotal();
    }

    function updateSubtotal() {

        const jumlah = parseInt(inputJumlah.value) || 0;

        const total = hargaProduk * jumlah;

        subtotal.textContent = 'Rp ' +
            new Intl.NumberFormat('id-ID').format(total);

        const maksimum = parseInt(inputJumlah.max);

        btnMinus.disabled = jumlah <= 1 || maksimum < 1;
        btnPlus.disabled = jumlah >= maksimum || maksimum < 1;
    }

    updateSubtotal();
</script>

</body>
</html>
