
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin BrowTwins')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        /* ==========================================
           NOTIFIKASI ADMIN
        ========================================== */

        .admin-topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 20px;
            position: relative;
            z-index: 1001;
        }

        .admin-notification {
            position: relative;
        }

        .admin-notification summary {
            list-style: none;
            cursor: pointer;
            position: relative;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            border: 1px solid #e5ded9;
            border-radius: 10px;
            font-size: 22px;
        }

        .admin-notification summary::-webkit-details-marker {
            display: none;
        }

        .admin-notification-count {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #c62828;
            color: white;
            border-radius: 50%;
            min-width: 19px;
            height: 19px;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2px;
        }

        .admin-notification-panel {
            position: absolute;
            top: 52px;
            right: 0;
            width: 350px;
            max-width: calc(100vw - 30px);
            max-height: 450px;
            overflow-y: auto;
            background: #fff;
            border: 1px solid #e5ded9;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        .admin-notification-heading {
            padding: 15px;
            font-weight: bold;
            color: #4b302b;
            background: #fff;
            border-bottom: 1px solid #eee;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        .admin-notification-item {
            padding: 13px 15px;
            border-bottom: 1px solid #eee;
        }

        .admin-notification-item.unread {
            background: #fff8f2;
        }

        .admin-notification-item strong {
            display: block;
            color: #4b302b;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .admin-notification-item p {
            color: #666;
            font-size: 12px;
            line-height: 1.5;
            margin: 0 0 5px;
        }

        .admin-notification-item small {
            color: #999;
            font-size: 11px;
        }

        .admin-notification-empty {
            padding: 20px;
            text-align: center;
            color: #888;
            font-size: 13px;
        }

        .admin-notification-item.stock-empty strong {
            color: #c62828;
        }

        .admin-notification-item.stock-low strong {
            color: #96512f;
        }

        .admin-notification-link {
            display: inline-block;
            margin-top: 8px;
            color: #654031;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .admin-notification-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 500px) {
            .admin-notification-panel {
                right: -5px;
                width: 290px;
            }
        }

        /* ==========================================
           KELOLA PEMBAYARAN
           ========================================== */

        /* Batasi CSS hanya pada halaman pembayaran */
        @if(request()->routeIs('admin.pembayaran.*'))

        .admin-content nav[role="navigation"] svg,
        .admin-content nav[aria-label*="Pagination"] svg,
        .admin-content .pagination svg {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            min-width: 16px !important;
            min-height: 16px !important;
            display: inline-block !important;
            vertical-align: middle;
            flex-shrink: 0;
        }

        .admin-content nav[role="navigation"] {
            max-width: 100%;
            margin-top: 18px;
        }

        .admin-content nav[role="navigation"] a,
        .admin-content nav[role="navigation"] span,
        .admin-content nav[role="navigation"] p {
            font-size: 14px;
        }

        .admin-content nav[role="navigation"] a svg,
        .admin-content nav[role="navigation"] span svg {
            width: 16px !important;
            height: 16px !important;
        }

        @media (max-width: 600px) {
            .admin-content nav[role="navigation"] {
                overflow-x: auto;
            }
        }

        @endif

        /* ==========================================
   TAMPILAN KELOLA PEMBAYARAN
   ========================================== */

.admin-content .admin-pembayaran-table-wrap {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
}

.admin-content .admin-pembayaran-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.admin-content .admin-pembayaran-table th,
.admin-content .admin-pembayaran-table td {
    padding: 12px 10px;
    font-size: 13px;
    vertical-align: middle;
    overflow-wrap: anywhere;
}

.admin-content .admin-pembayaran-table th {
    white-space: nowrap;
}

.admin-content .admin-pembayaran-table td {
    line-height: 1.5;
}

/* Pagination lebih rapi */
.admin-content nav[role="navigation"] svg {
    width: 16px !important;
    height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;
}
    </style>
</head>

<body>

<div class="admin-layout" id="adminLayout">

    <!-- SIDEBAR ADMIN -->
    <aside class="admin-sidebar" id="adminSidebar">

        <div class="sidebar-brand-row">

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-logo">
                BrowTwins
            </a>

            <button
                type="button"
                class="sidebar-toggle"
                id="sidebarToggle"
                aria-label="Tutup sidebar"
                aria-expanded="true"
            >
                ‹
            </button>

        </div>

        <p class="sidebar-label">MENU ADMIN</p>

        <nav class="sidebar-menu">

            <!-- DASHBOARD -->
            <a
                href="{{ route('admin.dashboard') }}"
                title="Dashboard"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
            >
                <span class="sidebar-icon">⌂</span>
                <span class="sidebar-text">Dashboard</span>
            </a>

            <!-- KELOLA PRODUK -->
            <a
                href="{{ route('admin.produk.index') }}"
                title="Kelola Produk"
                class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}"
            >
                <span class="sidebar-icon">▣</span>
                <span class="sidebar-text">Kelola Produk</span>
            </a>

            <!-- KELOLA PESANAN -->
            <a
                href="{{ route('admin.pesanan.index') }}"
                title="Kelola Pesanan"
                class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}"
            >
                <span class="sidebar-icon">▤</span>
                <span class="sidebar-text">Kelola Pesanan</span>
            </a>

            <!-- KELOLA PEMBAYARAN -->
            <a
                href="{{ route('admin.pembayaran.index') }}"
                title="Kelola Pembayaran"
                class="{{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}"
            >
                <span class="sidebar-icon">▤</span>
                <span class="sidebar-text">Kelola Pembayaran</span>
            </a>

            <!-- KELOLA USER -->
            <a
                href="{{ route('admin.user.index') }}"
                title="Kelola User"
                class="{{ request()->routeIs('admin.user.*') ? 'active' : '' }}"
            >
                <span class="sidebar-icon">♙</span>
                <span class="sidebar-text">Kelola User</span>
            </a>

        </nav>

        <!-- LOGOUT -->
        <div class="sidebar-logout">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" title="Logout">
                    <span class="sidebar-icon">↪</span>
                    <span class="sidebar-text">Logout</span>
                </button>

            </form>

        </div>

    </aside>

    <!-- KONTEN ADMIN -->
    <main class="admin-content">

        <!-- NOTIFIKASI ADMIN -->
        <div class="admin-topbar">

            @auth

                @php
                    /*
                    | Stok 0-4 = menipis atau habis
                    | Stok 5 ke atas = normal
                    */

                    $batasStok = 5;

                    $stokMenipis = \App\Models\Produk::query()
                        ->where('stok', '<', $batasStok)
                        ->orderBy('stok', 'asc')
                        ->orderBy('nama_produk', 'asc')
                        ->get();

                    /*
                    | Ambil notifikasi database lainnya.
                    | Notifikasi stok lama tidak ditampilkan
                    | agar tidak terjadi duplikasi.
                    */

                    $notifikasiLain = auth()->user()
                        ->notifications()
                        ->latest()
                        ->get()
                        ->filter(function ($notification) {

                            $judul = $notification->data['judul'] ?? '';

                            return !in_array($judul, [
                                'Stok Produk Menipis',
                                'Stok Produk Habis',
                            ]);

                        });

                    $adminNotifications = $notifikasiLain->take(5);

                    $jumlahBelumDibaca = $notifikasiLain
                        ->filter(function ($notification) {
                            return is_null($notification->read_at);
                        })
                        ->count();

                    $totalNotifikasi = $stokMenipis->count()
                        + $jumlahBelumDibaca;
                @endphp

                <details class="admin-notification">

                    <summary title="Notifikasi Admin">
                        🔔

                        @if($totalNotifikasi > 0)
                            <span class="admin-notification-count">
                                {{ $totalNotifikasi > 99
                                    ? '99+'
                                    : $totalNotifikasi }}
                            </span>
                        @endif
                    </summary>

                    <div class="admin-notification-panel">

                        <div class="admin-notification-heading">
                            Notifikasi Admin
                        </div>

                        <!-- NOTIFIKASI STOK -->
                        @foreach($stokMenipis as $produk)

                            <div class="admin-notification-item unread {{ $produk->stok == 0 ? 'stock-empty' : 'stock-low' }}">

                                @if($produk->stok == 0)

                                    <strong>Stok Produk Habis</strong>

                                    <p>
                                        Stok {{ $produk->nama_produk }}
                                        sudah habis.
                                        Segera lakukan penambahan stok.
                                    </p>

                                @else

                                    <strong>Stok Produk Menipis</strong>

                                    <p>
                                        Stok {{ $produk->nama_produk }}
                                        tersisa {{ $produk->stok }} produk.
                                        Segera periksa ketersediaan stok.
                                    </p>

                                @endif

                                <small>Stok saat ini</small>

                                <div>
                                    <a
                                        href="{{ route('admin.produk.edit', $produk->id_produk) }}"
                                        class="admin-notification-link"
                                    >
                                        Perbarui Stok
                                    </a>
                                </div>

                            </div>

                        @endforeach

                        <!-- NOTIFIKASI LAINNYA -->
                        @foreach($adminNotifications as $notification)

                            <div class="admin-notification-item {{ $notification->read_at ? '' : 'unread' }}">

                                <strong>
                                    {{ $notification->data['judul'] ?? 'Notifikasi' }}
                                </strong>

                                <p>
                                    {{ $notification->data['pesan'] ?? 'Ada pemberitahuan baru.' }}
                                </p>

                                <small>
                                    {{ $notification->created_at->diffForHumans() }}
                                </small>

                            </div>

                        @endforeach

                        <!-- JIKA TIDAK ADA NOTIFIKASI -->
                        @if($stokMenipis->isEmpty() && $adminNotifications->isEmpty())

                            <div class="admin-notification-empty">
                                Belum ada notifikasi.
                            </div>

                        @endif

                    </div>

                </details>

            @endauth

        </div>

        <!-- KONTEN HALAMAN ADMIN -->
        @yield('content')

    </main>

</div>

<!-- JAVASCRIPT SIDEBAR -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const layout = document.getElementById('adminLayout');
    const toggle = document.getElementById('sidebarToggle');

    if (!layout || !toggle) {
        return;
    }

    toggle.addEventListener('click', function () {

        const collapsed = layout.classList.toggle(
            'sidebar-collapsed'
        );

        toggle.textContent = collapsed ? '›' : '‹';

        toggle.setAttribute(
            'aria-expanded',
            collapsed ? 'false' : 'true'
        );

        toggle.setAttribute(
            'aria-label',
            collapsed
                ? 'Buka sidebar'
                : 'Tutup sidebar'
        );

    });

});
</script>

</body>
</html>
