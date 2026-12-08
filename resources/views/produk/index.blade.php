<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Produk - BrowTwins Bakery</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>


<body>


<!-- =====================================================
     NAVBAR
===================================================== -->

<nav class="navbar">

    <a href="{{ url('/') }}" class="logo">
        BAKERY
    </a>


    <div class="nav-menu">

        <a href="{{ url('/') }}">
            Home
        </a>


        <a href="{{ route('produk.index') }}">
            Produk
        </a>


        <a href="{{ route('keranjang.index') }}">
            🛒 Keranjang
        </a>


        @guest

            <a href="{{ route('register') }}">
                Daftar
            </a>

            <a href="{{ route('login') }}">
                Login
            </a>

        @else

            <a href="{{ route('profile') }}">
                Profil
            </a>


            <form
                method="POST"
                action="{{ route('logout') }}"
                style="display: inline;"
            >

                @csrf

                <button type="submit">
                    Logout
                </button>

            </form>

        @endguest

    </div>

</nav>



<!-- =====================================================
     HALAMAN PRODUK
===================================================== -->

<div class="produk-page">


    <!-- =================================================
         HERO
    ================================================== -->

    <section class="produk-hero">

        <span class="produk-label">
            FRESHLY BAKED • MADE WITH LOVE
        </span>


        <h1>
            Our Menu
        </h1>


        <p>
            Temukan pilihan homemade treats BrowTwins,
            mulai dari brownies yang fudgy, burnt cheesecake
            yang lembut, hingga cookies yang renyah di luar
            dan chewy di dalam.
        </p>

    </section>



    <!-- =================================================
         CATEGORY BUTTON
    ================================================== -->

    <div class="produk-category">

        <button
            type="button"
            class="category-btn active"
            data-category="all"
        >
            ALL PRODUCTS
        </button>


        <button
            type="button"
            class="category-btn"
            data-category="brownies"
        >
            BROWNIES
        </button>


        <button
            type="button"
            class="category-btn"
            data-category="cheesecake"
        >
            BURNT CHEESECAKE
        </button>


        <button
            type="button"
            class="category-btn"
            data-category="cookies"
        >
            COOKIES
        </button>

    </div>



    <!-- =================================================
         DAFTAR PRODUK
    ================================================== -->

    <main class="produk-container">

        <div class="produk-section-title">

            <span>
                BROWTWINS BAKERY
            </span>

            <h2>
                Menu Favorit
            </h2>

        </div>


        @php

            $kategoriProduk = [

                'brownies' => 'Brownies',

                'cheesecake' => 'Burnt Cheesecake',

                'cookies' => 'Cookies',

            ];

        @endphp



        @foreach ($kategoriProduk as $kategori => $judulKategori)


            @php

                $daftarProduk = $produks->filter(

                    function ($produk) use ($kategori) {

                        $nama = strtolower(
                            $produk->nama_produk
                        );


                        if ($kategori === 'brownies') {

                            return str_contains(
                                $nama,
                                'brownies'
                            )

                            || str_contains(
                                $nama,
                                'bites'
                            )

                            || str_contains(
                                $nama,
                                'choco'
                            )

                            || str_contains(
                                $nama,
                                'matcha'
                            );

                        }


                        if ($kategori === 'cheesecake') {

                            return str_contains(
                                $nama,
                                'cheesecake'
                            );

                        }


                        if ($kategori === 'cookies') {

                            return str_contains(
                                $nama,
                                'cookies'
                            )

                            || str_contains(
                                $nama,
                                'cookie'
                            );

                        }


                        return false;

                    }

                );

            @endphp



            <section
                class="menu-category-section"
                data-section="{{ $kategori }}"
            >


                <!-- JUDUL KATEGORI -->

                <div class="category-heading">

                    <h3>
                        {{ $judulKategori }}
                    </h3>

                    <div class="category-heading-line"></div>

                </div>



                <!-- GRID PRODUK -->

                <div class="produk-grid">


                    @forelse ($daftarProduk as $produk)


                        <article class="produk-card">


                            <!-- FOTO PRODUK -->

                            <div class="produk-photo">


                                <span class="produk-number">

                                    {{ str_pad(
                                        $loop->iteration,
                                        2,
                                        '0',
                                        STR_PAD_LEFT
                                    ) }}

                                </span>



                                @php

                                    $gambar =
                                        $produk->gambar;

                                    $urlGambar = null;


                                    if ($gambar) {

                                        if (
                                            \Illuminate\Support\Facades\Storage::disk('public')->exists($gambar)
                                        ) {

                                            $urlGambar =
                                                asset(
                                                    'storage/' .
                                                    $gambar
                                                );

                                        }

                                        elseif (
                                            file_exists(
                                                public_path(
                                                    $gambar
                                                )
                                            )
                                        ) {

                                            $urlGambar =
                                                asset(
                                                    $gambar
                                                );

                                        }

                                        elseif (
                                            file_exists(
                                                public_path(
                                                    'foto/' .
                                                    basename($gambar)
                                                )
                                            )
                                        ) {

                                            $urlGambar =
                                                asset(
                                                    'foto/' .
                                                    basename($gambar)
                                                );

                                        }

                                    }

                                @endphp



                                @if ($urlGambar)

                                    <img
                                        src="{{ $urlGambar }}"
                                        alt="{{ $produk->nama_produk }}"
                                    >

                                @else

                                    <div
                                        class="admin-produk-no-image"
                                    >
                                        Belum ada gambar
                                    </div>

                                @endif


                            </div>



                            <!-- NAMA PRODUK -->

                            <h4>
                                {{ $produk->nama_produk }}
                            </h4>



                            <!-- DESKRIPSI -->

                            <div class="produk-description">

                                {{ $produk->deskripsi ?: 'Homemade treats dari BrowTwins Bakery.' }}

                            </div>



                            <!-- HARGA -->

                            <div class="produk-price">

                                Rp{{ number_format(
                                    $produk->harga,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>



                            <!-- =================================================
                                 STOK PRODUK
                            ================================================== -->

                            <div
                                class="produk-stock"
                                style="margin: 12px 0;"
                            >


                                @if ($produk->stok > 0)

                                    <span
                                        style="
                                            color: #268343;
                                            font-size: 13px;
                                            font-weight: 600;
                                        "
                                    >

                                        ● Stok tersedia:
                                        {{ $produk->stok }}

                                    </span>

                                @else

                                    <span
                                        style="
                                            color: #c62828;
                                            font-size: 13px;
                                            font-weight: 600;
                                        "
                                    >

                                        ● Stok Habis

                                    </span>

                                @endif


                            </div>



                            <!-- =================================================
                                 TOMBOL PRODUK
                            ================================================== -->

                            @if ($produk->stok > 0)

                                <a
                                    href="{{ route(
                                        'produk.show',
                                        $produk->id_produk
                                    ) }}"
                                    class="produk-button"
                                    style="
                                        display: block;
                                        text-align: center;
                                        text-decoration: none;
                                    "
                                >

                                    LIHAT DETAIL & BELI

                                </a>

                            @else

                                <button
                                    type="button"
                                    class="produk-button"
                                    disabled
                                >

                                    STOK HABIS

                                </button>

                            @endif


                        </article>


                    @empty


                        <p>
                            Belum ada produk di kategori ini.
                        </p>


                    @endforelse


                </div>


            </section>


        @endforeach


    </main>


</div>



<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        /* =================================================
           FILTER CATEGORY
        ================================================= */


        const categoryButtons =
            document.querySelectorAll(
                '.category-btn'
            );


        const categorySections =
            document.querySelectorAll(
                '.menu-category-section'
            );



        categoryButtons.forEach(
            function (button) {


                button.addEventListener(
                    'click',
                    function () {


                        const category =
                            this.dataset.category;



                        /* Hapus active dari semua tombol */

                        categoryButtons.forEach(
                            function (btn) {

                                btn.classList.remove(
                                    'active'
                                );

                            }
                        );



                        /* Tambahkan active ke tombol yang dipilih */

                        this.classList.add(
                            'active'
                        );



                        /* Tampilkan kategori */

                        categorySections.forEach(
                            function (section) {


                                if (
                                    category === 'all'
                                ) {

                                    section.style.display =
                                        'block';

                                }


                                else if (
                                    section.dataset.section ===
                                    category
                                ) {

                                    section.style.display =
                                        'block';

                                }


                                else {

                                    section.style.display =
                                        'none';

                                }


                            }
                        );


                    }
                );


            }
        );


    }
);

</script>


</body>

</html>