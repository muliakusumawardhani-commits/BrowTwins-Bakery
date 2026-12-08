<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Saya - BrowTwins</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<style>
   
   /* =========================================================
   NAVBAR
   JANGAN DIUBAH
   ========================================================= */

.navbar {
    height: 82px;
    padding: 0 7%;

    display: flex;
    align-items: center;
    justify-content: space-between;

    background: #5b3526;

    position: sticky;
    top: 0;
    z-index: 1000;
}

.logo {
    font-family: Georgia, serif;
    font-size: 27px;
    font-weight: bold;
    letter-spacing: 1px;
    color: #ffffff;
    text-decoration: none;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 28px;
}

.nav-menu a {
    color: #ffffff;
    font-size: 14px;
    text-decoration: none;
}

.nav-menu a:hover {
    color: #eaded5;
}

.nav-menu form {
    margin: 0;
}

.nav-menu button {
    border: 1px solid rgba(255, 255, 255, 0.5);
    background: transparent;
    color: #ffffff;

    padding: 9px 18px;
    border-radius: 8px;

    cursor: pointer;
    font-size: 13px;
}

.nav-menu button:hover {
    background: #ffffff;
    color: #5b3526;
}


/* =========================================================
   PROFILE
   ========================================================= */

.profile-container {
    min-height: calc(100vh - 82px);

    background: #f8f6f3;

    padding: 58px 20px 80px;

    box-sizing: border-box;
}


/* =========================================================
   CARD PROFILE
   ========================================================= */

.profile-card {
    width: 100%;
    max-width: 790px;

    margin: 0 auto;

    background: #ffffff;

    border-radius: 18px;

    overflow: hidden;

    box-shadow:
        0 8px 25px rgba(91, 53, 38, 0.12);
}


/* =========================================================
   HEADER PROFILE
   ========================================================= */

.profile-header {
    background: #946653;

    color: #ffffff;

    text-align: center;

    padding: 46px 30px 44px;
}


/* Foto / Avatar */

.profile-photo {
    width: 128px;
    height: 128px;

    margin: 0 auto 20px;

    border-radius: 50%;

    background: #f8eee8;

    border: 5px solid #ffffff;

    color: #946653;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 46px;
    font-weight: 600;

    box-sizing: border-box;
}


/* Judul */

.profile-header h1 {
    margin: 0;

    color: #ffffff;

    font-size: 32px;

    line-height: 1.2;

    font-weight: 700;
}


/* Subjudul */

.profile-header p {
    margin: 7px 0 0;

    color: #ffffff;

    font-size: 16px;

    line-height: 1.4;
}


/* =========================================================
   ISI PROFILE
   ========================================================= */

.profile-content {
    padding: 40px 40px 44px;

    background: #ffffff;
}


/* Pesan berhasil */

.success-message {
    margin-bottom: 24px;

    padding: 13px 16px;

    border-radius: 9px;

    background: #edf7ef;

    color: #35633d;

    font-size: 14px;
}


/* Pesan error */

.error-message {
    margin-bottom: 24px;

    padding: 13px 16px;

    border-radius: 9px;

    background: #fceeee;

    color: #8a3d3d;

    font-size: 14px;
}


/* =========================================================
   FIELD
   ========================================================= */

.profile-field {
    margin-bottom: 27px;
}


/* Label */

.profile-field label {
    display: block;

    margin-bottom: 10px;

    color: #4d3024;

    font-size: 18px;

    font-weight: 700;
}


/* Baris input */

.profile-input-row {
    width: 100%;

    display: flex;

    align-items: center;

    gap: 12px;
}


/* =========================================================
   INPUT
   ========================================================= */

.profile-input-row input,
.profile-field input {
    width: 100%;
    height: 58px;

    padding: 0 17px;

    box-sizing: border-box;

    border: 1px solid #dfd2cb;

    border-radius: 10px;

    background: #f5f2f0;

    color: #6f7b85;

    font-size: 16px;

    font-family: inherit;

    outline: none;
}


/* Saat input aktif */

.profile-field input:focus {
    border-color: #946653;

    background: #ffffff;

    box-shadow: 0 0 0 3px rgba(148, 102, 83, 0.08);
}


/* Input disabled */

.profile-field input:disabled {
    opacity: 1;

    cursor: default;

    background: #f5f2f0;

    color: #718096;
}


/* =========================================================
   TOMBOL EDIT
   ========================================================= */

.edit-button {
    flex: 0 0 50px;

    width: 50px;
    height: 56px;

    padding: 0;

    border: none;

    border-radius: 10px;

    background: #f1e5de;

    color: #76503e;

    cursor: pointer;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 20px;

    transition: 0.2s ease;
}

.edit-button:hover {
    background: #e6d5cc;

    transform: translateY(-1px);
}


/* =========================================================
   INFO EMAIL
   ========================================================= */

.email-info {
    margin: 8px 0 0;

    color: #8a776e;

    font-size: 14px;

    line-height: 1.5;
}


/* =========================================================
   TOMBOL SIMPAN
   ========================================================= */

.profile-save-all {
    width: 100%;

    height: 54px;

    margin-top: 10px;

    border: none;

    border-radius: 10px;

    background: #654031;

    color: #ffffff;

    font-size: 15px;

    font-weight: 600;

    letter-spacing: 0.3px;

    cursor: pointer;

    transition: 0.2s ease;
}

.profile-save-all:hover {
    background: #4f3024;

    transform: translateY(-1px);
}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 600px) {

    .profile-container {
        padding: 32px 14px 50px;
    }

    .profile-card {
        border-radius: 15px;
    }

    .profile-header {
        padding: 35px 20px 34px;
    }

    .profile-photo {
        width: 105px;
        height: 105px;

        font-size: 38px;

        margin-bottom: 17px;
    }

    .profile-header h1 {
        font-size: 27px;
    }

    .profile-header p {
        font-size: 14px;
    }

    .profile-content {
        padding: 30px 22px 35px;
    }

    .profile-field label {
        font-size: 16px;
    }

    .profile-field input,
    .profile-input-row input {
        height: 52px;

        font-size: 15px;
    }

    .edit-button {
        flex-basis: 46px;

        width: 46px;
        height: 50px;
    }

    .profile-save-all {
        height: 51px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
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


<!-- PROFILE -->
<div class="profile-container">

    <div class="profile-card">

        <div class="profile-header">

            <div class="profile-photo">
                {{ strtoupper(substr($user->nama ?: 'U', 0, 1)) }}
            </div>

            <h1>Profil Saya</h1>

            <p>Informasi akun BrowTwins kamu</p>

        </div>


        <div class="profile-content">

            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif


            <form
                action="{{ route('profile.update') }}"
                method="POST"
                id="profileForm"
            >

                @csrf


                <!-- NAMA -->
                <div class="profile-field">

                    <label for="nama">Nama</label>

                    <div class="profile-input-row">

                        <input
                            type="text"
                            name="nama"
                            id="nama"
                            value="{{ old('nama', $user->nama) }}"
                            placeholder="Masukkan nama"
                            disabled
                            required
                        >

                        <button
                            type="button"
                            class="edit-button"
                            onclick="editField('nama')"
                        >
                            ✎
                        </button>

                    </div>

                </div>


                <!-- NOMOR TELEPON -->
                <div class="profile-field">

                    <label for="no_hp">No. Telepon</label>

                    <div class="profile-input-row">

                        <input
                            type="tel"
                            name="no_hp"
                            id="no_hp"
                            value="{{ old('no_hp', $user->no_hp) }}"
                            placeholder="Masukkan nomor telepon"
                            disabled
                        >

                        <button
                            type="button"
                            class="edit-button"
                            onclick="editField('no_hp')"
                        >
                            ✎
                        </button>

                    </div>

                </div>


                <!-- EMAIL -->
                <div class="profile-field">

                    <label for="email">Email</label>

                    <div class="profile-input-row">

                        <input
                            type="email"
                            id="email"
                            value="{{ $user->email }}"
                            disabled
                        >

                    </div>

                    <p class="email-info">
                        Email otomatis mengikuti akun kamu dan tidak dapat diubah.
                    </p>

                </div>


                <button
                    type="submit"
                    class="profile-save-all"
                    id="saveButton"
                    style="display:none"
                >
                    SIMPAN PERUBAHAN
                </button>

            </form>

        </div>

    </div>

</div>


<script>
    function editField(id) {
        const input = document.getElementById(id);

        input.disabled = false;
        input.focus();

        document.getElementById('saveButton').style.display = 'block';
    }
</script>

</body>
</html>
