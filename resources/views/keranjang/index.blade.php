
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - BrowTwins</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
        }

        .item-name {
            font-weight: bold;
            font-size: 17px;
        }

        .item-detail {
            color: #666;
            margin: 8px 0;
        }

        .item-price {
            font-weight: bold;
            white-space: nowrap;
        }

        .quantity-form {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .quantity-form button {
            padding: 7px 12px;
            border: 1px solid #ccc;
            background: white;
            border-radius: 5px;
            cursor: pointer;
        }

        .quantity-form input {
            width: 55px;
            height: 32px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .update-button {
            background: #333 !important;
            color: white;
        }

        .delete-form {
            margin-top: 10px;
        }

        .delete-button {
            border: none;
            background: none;
            color: #d33;
            cursor: pointer;
            padding: 5px 0;
        }

        .error-message {
            background: #fff0ed;
            color: #9c3020;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        @media (max-width: 600px) {
            .cart-item {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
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
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </div>
</nav>

<div class="cart-container">

    <div class="cart-heading">
        <h1>Keranjang Belanja</h1>
        <p>Periksa pesananmu sebelum melanjutkan checkout.</p>
    </div>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error-message">
            {{ $errors->first() }}
        </div>
    @endif

    @if (count($keranjang) > 0)

        @php
            $total = 0;

            foreach ($keranjang as $item) {
                $total += $item['harga'] * $item['jumlah'];
            }
        @endphp

        <div class="cart-card">
            <h2>Pesanan Kamu</h2>

            @foreach ($keranjang as $id => $item)

                <div class="cart-item">

                    <div style="flex:1;">

                        <div class="item-name">
                            {{ $item['nama_produk'] }}
                        </div>

                        <p class="item-detail">
                            Harga satuan:
                            Rp {{ number_format($item['harga'], 0, ',', '.') }}
                        </p>

                        <form
                            action="{{ route('keranjang.update', $id) }}"
                            method="POST"
                            class="quantity-form"
                        >
                            @csrf

                            <button
                                type="button"
                                onclick="ubahJumlah({{ $id }}, -1)"
                            >
                                −
                            </button>

                            <input
                                type="number"
                                id="jumlah-{{ $id }}"
                                name="jumlah"
                                value="{{ $item['jumlah'] }}"
                                min="1"
                                max="{{ \App\Models\Produk::find($id)?->stok ?? $item['jumlah'] }}"
                                readonly
                            >

                            <button
                                type="button"
                                onclick="ubahJumlah({{ $id }}, 1)"
                            >
                                +
                            </button>

                            <button
                                type="submit"
                                class="update-button"
                            >
                                Update
                            </button>
                        </form>

                        
                        <form
                            action="{{ route('keranjang.hapus', $id) }}"
                            method="POST"
                            class="delete-form"
>
                            @csrf

                            <button
                            type="submit"
                            class="delete-button"
    >
                            Hapus Produk
                            </button>
                        </form>


                    </div>

                    <div class="item-price">
                        Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                    </div>

                </div>

            @endforeach
        </div>

        <div class="summary-card">

            <h2>Ringkasan Pesanan</h2>

            <div class="summary-row">
                <span>Subtotal</span>
                <span>
                    Rp {{ number_format($total, 0, ',', '.') }}
                </span>
            </div>

            <div class="summary-row summary-total">
                <span>Total</span>
                <span>
                    Rp {{ number_format($total, 0, ',', '.') }}
                </span>
            </div>

            <p class="item-detail">
                Jadwal pickup dan detail pelanggan akan diisi pada langkah berikutnya.
            </p>

            <div class="cart-actions">

                <a
                    href="{{ route('produk.index') }}"
                    class="cart-button continue-button"
                >
                    ← LANJUT BELANJA
                </a>

                <a
                    href="{{ route('checkout.pickup') }}"
                    class="cart-button order-button"
                >
                    ORDER SEKARANG →
                </a>

            </div>

        </div>

    @else

        <div class="cart-card empty-cart">

            <h2>Keranjangmu masih kosong</h2>

            <p>Yuk, pilih brownies dan cookies favoritmu!</p>

            <a
                href="{{ route('produk.index') }}"
                class="cart-button order-button"
                style="max-width:250px;margin:20px auto 0"
            >
                LIHAT PRODUK
            </a>

        </div>

    @endif

</div>

<script>
    function ubahJumlah(id, perubahan) {
        const input = document.getElementById('jumlah-' + id);

        const minimum = parseInt(input.min);
        const maksimum = parseInt(input.max);

        let jumlah = parseInt(input.value);

        jumlah += perubahan;

        if (jumlah < minimum) {
            jumlah = minimum;
        }

        if (jumlah > maksimum) {
            jumlah = maksimum;
        }

        input.value = jumlah;
    }
</script>

</body>
</html>
