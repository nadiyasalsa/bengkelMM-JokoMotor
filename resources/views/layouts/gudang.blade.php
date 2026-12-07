<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Gudang - MM Joko Motor')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
            background: #f4f7fb;
        }

        a {
            text-decoration: none;
        }

        /* APP LAYOUT */

        .app-shell {
            display: grid;
            grid-template-columns: 238px minmax(0, 1fr);
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            background: #162d49;
            color: #fff;
            min-height: 100vh;
            padding: 20px 16px;
        }

        .brand {
            padding: 3px 10px 21px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            margin-bottom: 24px;
        }

        .brand h2 {
            font-size: 16px;
            margin: 0 0 6px;
            font-weight: 700;
        }

        .brand p {
            font-size: 11px;
            color: #a9bbd0;
            margin: 0;
        }

        .nav-heading {
            font-size: 10px;
            color: #8da4bf;
            letter-spacing: 1.2px;
            margin: 25px 12px 10px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            border-radius: 9px;
            color: #e1eaf5;
            font-size: 13px;
            margin-bottom: 3px;
            transition: .2s;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.09);
        }

        .nav-link.active {
            background: #304a6b;
            color: white;
            font-weight: 600;
        }

        .nav-link.disabled {
            opacity: .75;
            cursor: not-allowed;
        }

        .nav-icon {
            width: 17px;
            text-align: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        /* MAIN */

        .main-area {
            min-width: 0;
        }

        .topbar {
            height: 70px;
            background: #fff;
            border-bottom: 1px solid #e5eaf0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .breadcrumb {
            color: #8793a3;
            font-size: 13px;
        }

        .breadcrumb strong {
            color: #334155;
            font-weight: 500;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 10px;
            border: 1px solid #e5eaf0;
            border-radius: 11px;
        }

        .avatar {
            width: 33px;
            height: 33px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #e3edff;
            color: #315caa;
            font-size: 11px;
            font-weight: 700;
        }

        .user-info strong {
            display: block;
            font-size: 12px;
            color: #263449;
        }

        .user-info small {
            display: block;
            font-size: 9px;
            color: #8994a4;
            margin-top: 3px;
        }

        .logout-btn {
            background: white;
            border: 1px solid #e1e6ed;
            border-radius: 9px;
            padding: 10px 16px;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #f1f5f9;
        }

        /* CONTENT */

        .content {
            padding: 28px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 24px;
            font-weight: 750;
            margin: 0 0 8px;
            color: #1e293b;
        }

        .page-heading p {
            color: #8793a3;
            font-size: 13px;
            margin: 0;
            line-height: 1.6;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #3269d6;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 12px 17px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
        }

        .primary-btn:hover {
            background: #2456bb;
        }

        /* STAT CARDS */

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e8edf3;
            border-radius: 14px;
            padding: 19px 18px;
            min-height: 151px;
        }

        .stat-label {
            color: #8490a0;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .stat-value {
            color: #1e293b;
            font-size: 26px;
            font-weight: 750;
            margin-bottom: 8px;
        }

        .stat-description {
            color: #8994a3;
            font-size: 11px;
            margin-bottom: 11px;
        }

        .stat-detail {
            color: #3269d6;
            font-size: 11px;
            font-weight: 500;
        }

        /* TABLE PANELS */

        .panel-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 16px;
        }

        .panel {
            background: white;
            border: 1px solid #e8edf3;
            border-radius: 14px;
            overflow: hidden;
            min-width: 0;
        }

        .panel-header {
            min-height: 54px;
            padding: 15px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e8edf3;
        }

        .panel-header h3 {
            font-size: 13px;
            font-weight: 700;
            margin: 0;
        }

        .panel-link {
            border: 1px solid #e5eaf0;
            border-radius: 8px;
            padding: 9px 12px;
            color: #334155;
            font-size: 11px;
            font-weight: 600;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            white-space: nowrap;
        }

        .data-table th {
            background: #f8fafc;
            color: #8793a3;
            font-size: 10px;
            font-weight: 600;
            padding: 13px 14px;
            border-bottom: 1px solid #edf0f4;
        }

        .data-table td {
            padding: 14px;
            font-size: 11px;
            border-bottom: 1px solid #edf0f4;
            color: #344054;
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .data-table td:first-child {
            font-weight: 500;
        }

        .part-code {
            display: block;
            color: #94a0af;
            font-size: 10px;
            margin-top: 5px;
            font-weight: 400;
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 600;
        }

        .status-empty {
            background: #eaf1ff;
            color: #4167a9;
        }

        .status-process {
            background: #fff3d5;
            color: #a47719;
        }

        .status-submitted {
            background: #eaf1ff;
            color: #4167a9;
        }

        .status-done {
            background: #e1f6ec;
            color: #28845b;
        }

        /* RESPONSIVE */

        @media(max-width: 1100px) {
            .stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .panel-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 750px) {
            .app-shell {
                grid-template-columns: 1fr;
            }

            .sidebar {
                min-height: auto;
                padding: 15px;
            }

            .sidebar nav {
                display: none;
            }

            .brand {
                margin: 0;
                padding-bottom: 10px;
                border: none;
            }

            .topbar {
                padding: 0 15px;
            }

            .content {
                padding: 18px 14px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .stat-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
            }

            .user-info {
                display: none;
            }
        }

        @media(max-width: 420px) {
            .stat-grid {
                grid-template-columns: 1fr;
            }

            .breadcrumb {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

<div class="app-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <h2>MM Joko Motor</h2>
            <p>Inventory System</p>
        </div>

        <nav>

            <div class="nav-heading">MENU UTAMA</div>

            <a href="{{ route('gudang.dashboard') }}"
               class="nav-link {{ request()->routeIs('gudang.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">▦</span>
                Dashboard
            </a>

            <a href="{{ route('gudang.barang.index') }}"
               class="nav-link {{ request()->routeIs('gudang.barang.*') ? 'active' : '' }}">
                <span class="nav-icon">▣</span>
                Master Data Barang
            </a>


            <a href="{{ route('gudang.rak.index') }}"
               class="nav-link {{ request()->routeIs('gudang.rak.*') ? 'active' : '' }}">
                <span class="nav-icon">▦</span>
                Master Rak
            </a>

            
            <a href="{{ route('gudang.stok.index') }}"
                class="nav-link {{ request()->routeIs('gudang.stok.*') ? 'active' : '' }}">
                <span class="nav-icon">▤</span>
                Stok per Lokasi
                </a>


            <div class="nav-heading">TRANSAKSI</div>

            <a href="#" class="nav-link disabled"
               aria-disabled="true"
               title="Modul belum dibuat">
                <span class="nav-icon">↘</span>
                Barang Masuk
            </a>

            <a href="#" class="nav-link disabled"
               aria-disabled="true"
               title="Modul belum dibuat">
                <span class="nav-icon">⇄</span>
                Permintaan Stok
            </a>

            <a href="#" class="nav-link disabled"
               aria-disabled="true"
               title="Modul belum dibuat">
                <span class="nav-icon">→</span>
                Transfer Stok
            </a>


            <div class="nav-heading">PEMANTAUAN</div>

            <a href="#" class="nav-link disabled"
               aria-disabled="true"
               title="Modul belum dibuat">
                <span class="nav-icon">◷</span>
                Riwayat Stok
            </a>

            <a href="#" class="nav-link disabled"
               aria-disabled="true"
               title="Modul belum dibuat">
                <span class="nav-icon">▥</span>
                Laporan & Monitoring
            </a>

            <a href="#" class="nav-link disabled"
               aria-disabled="true"
               title="Modul belum dibuat">
                <span class="nav-icon">🛒</span>
                Usulan Pembelian
            </a>

        </nav>

    </aside>


    <!-- MAIN AREA -->
    <div class="main-area">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="breadcrumb">
                MM Joko Motor <span>/</span>
                <strong>@yield('breadcrumb', 'Dashboard')</strong>
            </div>

            <div class="topbar-right">

                <div class="user-chip">

                    <div class="avatar">AG</div>

                    <div class="user-info">

                        <strong>
                            {{ auth()->user()->name ?? 'Admin Gudang' }}
                        </strong>

                        <small>ADMIN GUDANG</small>

                    </div>

                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="logout-btn">
                        Keluar
                    </button>
                </form>

            </div>

        </header>


        <!-- PAGE CONTENT -->
        <main class="content">

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>
