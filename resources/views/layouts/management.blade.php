
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Management BrowTwins')</title>

    @yield('styles')

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #f5f3f1;
            color: #333;
            min-height: 100vh;
        }

        /* LAYOUT UTAMA */
        .management-layout {
            min-height: 100vh;
        }

        /* SIDEBAR */
        .management-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            padding: 25px 18px;
            background: #4b302b;
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
            transition: width 0.3s ease, padding 0.3s ease;
        }

        /* BRAND */
        .sidebar-brand-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .sidebar-logo {
            color: #fff;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
            white-space: nowrap;
        }

        .sidebar-toggle {
            width: 32px;
            height: 32px;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 6px;
            background: transparent;
            color: #fff;
            font-size: 23px;
            line-height: 1;
            cursor: pointer;
            flex-shrink: 0;
            transition: 0.2s;
        }

        .sidebar-toggle:hover {
            background: #795548;
        }

        /* LABEL SIDEBAR */
        .sidebar-label {
            color: #cbb8b1;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.3px;
            margin: 12px 0 18px;
            white-space: nowrap;
        }

        /* MENU */
        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 46px;
            padding: 12px 13px;
            border-radius: 8px;
            color: #f5eeee;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }

        .sidebar-menu a.active {
            background: #795548;
            color: #fff;
            font-weight: bold;
        }

        .sidebar-icon {
            width: 23px;
            min-width: 23px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .sidebar-text {
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* LOGOUT */
        .sidebar-logout {
            margin-top: auto;
            padding-top: 20px;
        }

        .sidebar-logout form {
            width: 100%;
        }

        .sidebar-logout button {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            min-height: 46px;
            padding: 12px 13px;
            border: none;
            border-radius: 8px;
            background: #a94442;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            text-align: left;
            cursor: pointer;
            transition: 0.2s;
        }

        .sidebar-logout button:hover {
            background: #873633;
        }

        /* AREA KONTEN */
        .management-content {
            min-height: 100vh;
            width: calc(100% - 250px);
            margin-left: 250px;
            padding: 35px;
            transition: margin-left 0.3s ease, width 0.3s ease;
            overflow-x: hidden;
        }

        /* SIDEBAR DIPERKECIL */
        .management-layout.sidebar-collapsed .management-sidebar {
            width: 78px;
            padding: 25px 12px;
        }

        .management-layout.sidebar-collapsed .sidebar-logo,
        .management-layout.sidebar-collapsed .sidebar-label,
        .management-layout.sidebar-collapsed .sidebar-text {
            display: none;
        }

        .management-layout.sidebar-collapsed .sidebar-brand-row {
            justify-content: center;
        }

        .management-layout.sidebar-collapsed .sidebar-menu a,
        .management-layout.sidebar-collapsed .sidebar-logout button {
            justify-content: center;
            padding-left: 8px;
            padding-right: 8px;
        }

        .management-layout.sidebar-collapsed .management-content {
            width: calc(100% - 78px);
            margin-left: 78px;
        }

        /* RESPONSIVE TABLET */
        @media (max-width: 900px) {
            .management-sidebar {
                width: 220px;
            }

            .management-content {
                width: calc(100% - 220px);
                margin-left: 220px;
                padding: 25px;
            }

            .management-layout.sidebar-collapsed .management-content {
                width: calc(100% - 78px);
                margin-left: 78px;
            }
        }

        /* RESPONSIVE HP */
        @media (max-width: 600px) {
            .management-sidebar {
                width: 190px;
                padding: 20px 12px;
            }

            .management-content {
                width: calc(100% - 190px);
                margin-left: 190px;
                padding: 18px;
            }

            .management-layout.sidebar-collapsed .management-content {
                width: calc(100% - 78px);
                margin-left: 78px;
            }
        }
    </style>
</head>

<body>

<div class="management-layout" id="managementLayout">

    <!-- SIDEBAR -->
    <aside class="management-sidebar" id="managementSidebar">

        <div class="sidebar-brand-row">

            <a href="{{ route('management.dashboard') }}"
               class="sidebar-logo">
                BrowTwins
            </a>

            <button
                type="button"
                class="sidebar-toggle"
                id="sidebarToggle"
                aria-label="Tutup sidebar"
                aria-expanded="true">
                ‹
            </button>

        </div>

        <p class="sidebar-label">MENU MANAGEMENT</p>

        <!-- NAVIGASI -->
        <nav class="sidebar-menu">

            <a
                href="{{ route('management.dashboard') }}"
                title="Dashboard"
                class="{{ request()->routeIs('management.dashboard') ? 'active' : '' }}">
                <span class="sidebar-icon">⌂</span>
                <span class="sidebar-text">Dashboard</span>
            </a>

            <a
                href="{{ route('management.laporan-penjualan') }}"
                title="Laporan Penjualan"
                class="{{ request()->routeIs('management.laporan-penjualan') ? 'active' : '' }}">
                <span class="sidebar-icon">▤</span>
                <span class="sidebar-text">Laporan Penjualan</span>
            </a>

            <a
                href="{{ route('management.produk-terlaris') }}"
                title="Produk Terlaris"
                class="{{ request()->routeIs('management.produk-terlaris') ? 'active' : '' }}">
                <span class="sidebar-icon">★</span>
                <span class="sidebar-text">Produk Terlaris</span>
            </a>

            <a
                href="{{ route('management.monitoring-stok') }}"
                title="Monitoring Stok"
                class="{{ request()->routeIs('management.monitoring-stok') ? 'active' : '' }}">
                <span class="sidebar-icon">▣</span>
                <span class="sidebar-text">Monitoring Stok</span>
            </a>

            <a
                href="{{ route('management.pesanan-terbaru') }}"
                title="Pesanan Terbaru"
                class="{{ request()->routeIs('management.pesanan-terbaru') ? 'active' : '' }}">
                <span class="sidebar-icon">▧</span>
                <span class="sidebar-text">Pesanan Terbaru</span>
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

    <!-- KONTEN HALAMAN -->
    <main class="management-content">
        @yield('content')
    </main>

</div>

<!-- JAVASCRIPT SIDEBAR -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const layout = document.getElementById('managementLayout');
    const toggle = document.getElementById('sidebarToggle');

    if (!layout || !toggle) {
        return;
    }

    toggle.addEventListener('click', function () {

        const collapsed = layout.classList.toggle('sidebar-collapsed');

        toggle.textContent = collapsed ? '›' : '‹';

        toggle.setAttribute(
            'aria-expanded',
            collapsed ? 'false' : 'true'
        );

        toggle.setAttribute(
            'aria-label',
            collapsed ? 'Buka sidebar' : 'Tutup sidebar'
        );

    });

});
</script>

@yield('scripts')

</body>
</html>
