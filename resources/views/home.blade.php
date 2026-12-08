<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BrowTwins Bakery</title>

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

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

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    Logout
                </button>
            </form>

        @endguest

    </div>

</nav>


<!-- =====================================================
     HERO
===================================================== -->

<section class="hero">

    <div class="hero-content">

        <span class="hero-small">
            FRESHLY BAKED • MADE WITH LOVE
        </span>

        <h1>
            Sweet moments,<br>
            freshly baked.
        </h1>

        <p>
            Temukan pilihan bakery favoritmu dan pesan dengan
            mudah melalui BrowTwins.
        </p>

        <div class="hero-buttons">

            <a href="{{ route('produk.index') }}"
               class="button-primary">

                Jelajahi Produk

            </a>

            <a href="{{ route('register') }}"
               class="button-secondary">

                Daftar Sekarang

            </a>

        </div>

    </div>


    <!-- FOTO BERGERAK -->

    <div class="hero-gallery">

        <div class="hero-track">

            <div class="hero-image">
                <img src="{{ asset('foto/burncheesecakemini.jpeg') }}"
                     alt="Burnt Cheese Cake Mini">
            </div>

            <div class="hero-image">
                <img src="{{ asset('foto/birthdaybrownies.jpeg') }}"
                     alt="BirthDay Brownies">
            </div>

            <div class="hero-image">
                <img src="{{ asset('foto/cookiesmoster.jpeg') }}"
                     alt="Cookies Monster">
            </div>

            <div class="hero-image">
                <img src="{{ asset('foto/burntcheesecake.jpeg') }}"
                     alt="Burnt Cheese Cake">
            </div>

            <!-- DUPLIKASI UNTUK LOOP -->

            <div class="hero-image">
                <img src="{{ asset('foto/biteschoco.jpeg') }}"
                     alt="Bites Choco">
            </div>

            <div class="hero-image">
                <img src="{{ asset('foto/cookiesredvelvet.jpeg') }}"
                     alt="Cookies Redvelvet">
            </div>

            <div class="hero-image">
                <img src="{{ asset('foto/bitesmatcha.jpeg') }}"
                     alt="Bites Matcha">
            </div>

            <div class="hero-image">
                <img src="{{ asset('foto/cookiesclassic.jpeg') }}"
                     alt="Cookies Classic">
            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     OWNER
===================================================== -->

<section class="owner-section">

    <div class="owner-container">

        <div class="owner-photo">

            <img src="{{ asset('foto/owner.jpeg') }}"
                 alt="Owner BrowTwins">

        </div>


        <div class="owner-content">

            <span class="section-label">
                OUR STORY
            </span>

            <h2>
                Made from passion,
                served with love.
            </h2>

            <p>
                BrowTwins lahir dari kecintaan terhadap dunia bakery
                dan keinginan untuk menghadirkan makanan manis
                yang dapat menemani berbagai momen spesial.
            </p>

            <p>
                Setiap produk dibuat dengan perhatian terhadap
                kualitas bahan, rasa, dan tampilan sehingga setiap
                gigitan memberikan pengalaman yang menyenangkan.
            </p>

            <div class="owner-signature">
                BrowTwins Bakery
            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     MENU & INGREDIENTS
===================================================== -->

<section class="menu-section">

    <div class="section-heading">

        <span class="section-label">
            OUR MENU
        </span>

        <h2>
            Baked with the best ingredients.
        </h2>

        <p>
            Kami memilih bahan berkualitas untuk menghasilkan
            bakery dengan rasa dan tekstur terbaik.
        </p>

    </div>


    <div class="ingredient-grid">


        <!-- BROWNIES -->

        <div class="ingredient-card">

            <div class="ingredient-image">

                <img
                    src="{{ asset('foto/browniesbox.jpeg') }}"
                    alt="Brownies"
                >

            </div>

            <div class="ingredient-content">

                <h3>
                    Brownies Birthday
                </h3>

                <p>
                    Cokelat berkualitas dengan tekstur lembut,
                    rich dan aroma cokelat yang menggoda.
                </p>

            </div>

        </div>


        <!-- COOKIES -->

        <div class="ingredient-card">

            <div class="ingredient-image">

                <img
                    src="{{ asset('foto/cookiesduo.jpeg') }}"
                    alt="Cookies"
                >

            </div>

            <div class="ingredient-content">

                <h3>
                    Cookies
                </h3>

                <p>
                    Perpaduan butter dan chocolate chips
                    menghasilkan cookies yang renyah dan lezat.
                </p>

            </div>

        </div>


        <!-- CHEESE CAKE -->

        <div class="ingredient-card">

            <div class="ingredient-image">

                <img
                    src="{{ asset('foto/bruntcheescakemini2.jpeg') }}"
                    alt="Cheese Cake"
                >

            </div>

            <div class="ingredient-content">

                <h3>
                    Cheese Cake
                </h3>

                <p>
                    Cream cheese lembut dengan rasa creamy
                    dan keseimbangan rasa yang sempurna.
                </p>

            </div>

        </div>


    </div>


    <div class="product-button-wrapper">

        <a
            href="{{ route('produk.index') }}"
            class="button-primary"
        >
            Lihat Semua Produk
        </a>

    </div>

</section>

<!-- =====================================================
     TESTIMONIAL
===================================================== -->

<section class="testimonial-section">

    <div class="section-heading">

        <span class="section-label">
            TESTIMONIAL
        </span>

        <h2>
            Sweet words from our customers.
        </h2>

    </div>


    <div class="testimonial-grid">


        <div class="testimonial-card">

            <div class="quote">
                “
            </div>

            <p>
                Browniesnya enak banget, teksturnya lembut
                dan rasa cokelatnya pas.
            </p>

            <div class="testimonial-name">
                Customer BrowTwins
            </div>

            <div class="stars">
                ★★★★★
            </div>

        </div>


        <div class="testimonial-card">

            <div class="quote">
                “
            </div>

            <p>
                Packaging-nya cantik dan rasanya juga enak.
                Cocok banget buat hadiah.
            </p>

            <div class="testimonial-name">
                Customer BrowTwins
            </div>

            <div class="stars">
                ★★★★★
            </div>

        </div>


        <div class="testimonial-card">

            <div class="quote">
                “
            </div>

            <p>
                Pesannya mudah dan produk sampai dengan
                kondisi yang sangat baik.
            </p>

            <div class="testimonial-name">
                Customer BrowTwins
            </div>

            <div class="stars">
                ★★★★★
            </div>

        </div>


    </div>

</section>



<!-- =====================================================
     LOCATION
===================================================== -->

<section class="location-section">

    <div class="location-container">


        <div class="location-text">

            <span class="section-label">
                VISIT US
            </span>

            <h2>
                Find us & enjoy
                something sweet.
            </h2>

            <p>
                Kunjungi BrowTwins dan nikmati berbagai pilihan
                bakery yang dibuat fresh dengan bahan berkualitas.
            </p>


            <div class="location-info">


                <div class="location-item">

                    <div class="location-icon">

                        <svg viewBox="0 0 24 24">

                            <path d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/>

                            <circle cx="12"
                                    cy="9"
                                    r="2.5"/>

                        </svg>

                    </div>


                    <div>

                        <h4>
                            Location
                        </h4>

                        <p>
                            Villa Bintaro Indah
                        </p>

                    </div>

                </div>



                <div class="location-item">

                    <div class="location-icon">

                        <svg viewBox="0 0 24 24">

                            <circle cx="12"
                                    cy="12"
                                    r="9"/>

                            <path d="M12 7v5l3 2"/>

                        </svg>

                    </div>


                    <div>

                        <h4>
                            Opening Hours
                        </h4>

                        <p>
                            Senin - Minggu<br>
                            09.00 - 20.00
                        </p>

                    </div>

                </div>


            </div>


            <a href="https://www.google.com/maps/search/?api=1&query=Villa Bintaro indah"
            target="_blank"
            rel="noopener noreferrer"
            class="location-button">
            Get Direction
            </a>

        </div>



      <div class="location-map">

    <!-- GOOGLE MAPS EMBED -->
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.7758804398627!2d106.70441497402618!3d-6.293158461592523!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69fb004743dff3%3A0x885589dc70b24798!2sVilla%20Bintaro%20indah!5e0!3m2!1sid!2sid!4v1791444154678!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></src=>
        width="100%"
        height="500"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>

</div>
        </div>


    </div>

</section>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="footer">

    <div class="footer-container">


        <!-- BRAND -->

        <div class="footer-brand">

            <a href="{{ url('/') }}"
               class="footer-logo">

                BAKERY

            </a>

            <p class="footer-slogan">

                Freshly baked,
                made with love.

            </p>

            <p class="footer-description">

                BrowTwins menghadirkan bakery pilihan
                dengan rasa yang dibuat untuk menemani
                setiap momen manis.

            </p>

        </div>



        <!-- EXPLORE -->

        <div class="footer-links">

            <h4>
                Explore
            </h4>

            <a href="{{ url('/') }}">
                Home
            </a>

            <a href="{{ route('produk.index') }}">
                Produk
            </a>

            <a href="{{ route('keranjang.index') }}">
                Keranjang
            </a>

            <a href="{{ route('register') }}">
                Daftar
            </a>

        </div>



        <!-- CONTACT -->

        <div class="footer-contact">

            <h4>
                Contact Us
            </h4>

            <p>
                BrowTwins Bakery
            </p>

            <p>
                Villa Bintaro Indah
            </p>

            <p>
                WhatsApp: 081292141925
            </p>

        </div>



        <!-- SOCIAL -->

        <div class="footer-social">

            <h4>
                Follow Us
            </h4>


            <div class="social-icons">


                <!-- INSTAGRAM -->

                <a href="https://www.instagram.com/browtwinss?stkn=MWp1NHVoOXIycGE5MA=="
                   target="_blank"
                   rel="noopener noreferrer"
                   class="social-icon"
                   aria-label="Instagram">

                    <svg viewBox="0 0 24 24">

                        <rect x="3"
                              y="3"
                              width="18"
                              height="18"
                              rx="5"/>

                        <circle cx="12"
                                cy="12"
                                r="4"/>

                        <circle cx="17.5"
                                cy="6.5"
                                r="1"/>

                    </svg>

                </a>



                <!-- TIKTOK -->

                <a href="https://www.tiktok.com/@browtwinss?_r=1&_t=ZS-9ANUkBda0pt"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="social-icon"
                   aria-label="TikTok">

                    <svg viewBox="0 0 24 24">

                        <path d="M15 4c.5 2.4 2 3.8 4 4v3
                                 c-1.5 0-2.9-.4-4-1.2V16
                                 a5 5 0 1 1-5-5v3
                                 a2 2 0 1 0 2 2V4h3z"/>

                    </svg>

                </a>



                <!-- WHATSAPP -->

                <a href="https://wa.me/6281292141925"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="social-icon"
                   aria-label="WhatsApp">

                    <svg viewBox="0 0 24 24">

                        <path d="M20 11.5a8 8 0 0 1-11.8 7L4 20l1.5-4.1
                                 A8 8 0 1 1 20 11.5z"/>

                        <path d="M9 8.5c.2-.4.4-.4.7-.4h.5
                                 c.2 0 .4.1.5.4l.6 1.4
                                 c.1.2 0 .4-.1.6-.6
                                 l.5-.6c.2-.2.4-.2.6-.1
                                 1 .5 1.7 1.3 2.2 2.2
                                 .1.2.1.4-.1.6l-.7.7
                                 c-.2.2-.2.4-.1.6
                                 .4.8 1 1.4 1.8 1.8
                                 .2.1.4.1.6-.1l.6-.7
                                 c.2-.2.4-.2.6-.1l1.4.6
                                 c.2.1.4.3.4.5.2"/>

                    </svg>

                </a>


            </div>

        </div>


    </div>


    <!-- FOOTER BOTTOM -->

    <div class="footer-bottom">

        <p>
            © {{ date('Y') }} BrowTwins Bakery.
            All Rights Reserved.
        </p>

        <p>
            Made with love for every sweet moment.
        </p>

    </div>

</footer>



</body>

</html>