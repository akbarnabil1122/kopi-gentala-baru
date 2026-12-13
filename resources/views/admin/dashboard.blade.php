<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Gentala Coffee</title>

    <style>
        :root {
            --brown: #503e36;
            --brown-dark: #40302a;
            --text: #211b18;
            --muted: #a6a09d;
            --surface: #ffffff;
            --soft: #f8f5f4;
            --border: #ded9d6;
            --shadow: 0 5px 24px rgba(48, 36, 30, .10);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #fff;
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
        }

        button, a {
            -webkit-tap-highlight-color: transparent;
        }

        .dashboard-layout {
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 20;
            display: flex;
            flex-direction: column;
            width: 300px;
            min-height: 100vh;
            padding: 30px 28px 24px;
            background: var(--surface);
            box-shadow: 5px 0 25px rgba(0, 0, 0, .06);
            transition: width .25s ease, transform .25s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 52px;
            margin-bottom: 56px;
            white-space: nowrap;
            overflow: hidden;
        }

        .brand-logo {
            display: grid;
            flex: 0 0 52px;
            width: 52px;
            height: 52px;
            place-items: center;
            border: 4px double #c4a77d;
            border-radius: 50%;
            background: #24170f;
            color: #fff;
            font: bold 21px Georgia, serif;
        }

        .brand-name {
            color: var(--brown);
            font: bold 25px Georgia, serif;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 54px;
            padding: 13px 18px;
            border-radius: 10px;
            color: var(--brown);
            font: bold 18px Georgia, serif;
            text-align: center;
            text-decoration: none;
            transition: background .2s ease, color .2s ease, box-shadow .2s ease;
        }

        .menu-link:hover,
        .menu-link.active {
            background: var(--brown);
            color: #fff;
            box-shadow: 0 5px 18px rgba(80, 62, 54, .25);
        }

        .sidebar-logout {
            display: flex;
            justify-content: center;
            margin-top: auto;
        }

        .logout-button {
            display: grid;
            width: 48px;
            height: 48px;
            place-items: center;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: var(--brown);
            cursor: pointer;
            transition: background .2s ease;
        }

        .logout-button:hover {
            background: var(--soft);
        }

        .logout-button svg {
            width: 30px;
            height: 30px;
        }

        /* KONTEN UTAMA DAN HEADER */
        .main-content {
            width: calc(100% - 300px);
            min-height: 100vh;
            margin-left: 300px;
            padding: 30px 38px 48px;
            transition: width .25s ease, margin-left .25s ease;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 42px;
            margin-bottom: 38px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .menu-toggle {
            display: grid;
            width: 32px;
            height: 32px;
            place-items: center;
            border: 0;
            background: transparent;
            color: #222;
            cursor: pointer;
        }

        .menu-toggle svg {
            width: 30px;
            height: 30px;
        }

        .page-title {
            color: #000;
            font: 30px Georgia, serif;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .profile-avatar {
            display: grid;
            flex: 0 0 48px;
            width: 48px;
            height: 48px;
            place-items: center;
            overflow: hidden;
            border-radius: 50%;
            background: #e9e3df;
            color: var(--brown);
        }

        .profile-avatar svg {
            width: 27px;
            height: 27px;
        }

        .profile-information {
            display: flex;
            flex-direction: column;
            gap: 5px;
            color: #111;
        }

        .profile-name {
            font-size: 14px;
            font-weight: 700;
        }

        .profile-role {
            font-size: 12px;
        }

        /* NOTIFIKASI PESANAN */
        .notification-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 48px;
            padding: 24px 30px;
            border-radius: 20px;
            background: #fff;
            box-shadow: var(--shadow);
        }

        .notification-content {
            min-width: 0;
        }

        .notification-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
            color: #000;
            font: bold 25px Georgia, serif;
        }

        .notification-title svg {
            flex: 0 0 32px;
            width: 32px;
            height: 32px;
            color: var(--brown);
        }

        .notification-description {
            color: var(--muted);
            font: 20px/1.45 Georgia, serif;
        }

        .notification-button {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 11px 19px;
            border-radius: 30px;
            background: var(--brown);
            box-shadow: 0 3px 8px rgba(0, 0, 0, .2);
            color: #fff;
            font-size: 16px;
            text-decoration: none;
            white-space: nowrap;
            transition: background .2s ease, transform .2s ease;
        }

        .notification-button:hover {
            transform: translateY(-1px);
            background: #604b41;
        }

        /* KARTU STATISTIK */
        .statistics {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 40px;
            margin-bottom: 48px;
        }

        .stat-card {
            display: flex;
            min-width: 0;
            min-height: 205px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px 10px;
            border: 1px solid #e9e2df;
            border-radius: 20px;
            background: var(--soft);
            box-shadow: 0 4px 7px rgba(0, 0, 0, .30);
            text-align: center;
        }

        .stat-icon {
            width: 36px;
            height: 36px;
            margin-bottom: 8px;
            color: var(--brown);
        }

        .stat-title {
            margin-bottom: 5px;
            color: var(--brown);
            font: bold 22px Georgia, serif;
        }

        .stat-value {
            color: var(--brown);
            font-size: 26px;
            font-weight: 700;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .stat-unit {
            font-size: 15px;
            font-weight: 400;
        }

        /* TABEL PESANAN */
        .orders-card {
            overflow-x: auto;
            padding: 38px 44px 50px;
            border-radius: 28px;
            background: #fff;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .13);
        }

        .orders-table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
            color: #111;
        }

        .orders-table th,
        .orders-table td {
            padding: 12px 12px;
            border: 1px solid #c8c8c8;
            font-size: 14px;
            text-align: center;
            vertical-align: middle;
        }

        .orders-table th {
            height: 52px;
            background: #fff;
            font-weight: 700;
        }

        .orders-table td {
            height: 52px;
        }

        .orders-table tbody tr:hover td {
            background: #faf8f7;
        }

        .status {
            display: inline-block;
            min-width: 175px;
            padding: 7px 14px;
            border-radius: 30px;
            font-weight: 700;
        }

        .status-masuk { background: #dbeafe; color: #1d4ed8; }
        .status-diproses { background: #fef3c7; color: #b45309; }
        .status-dikemas { background: #f3e8ff; color: #9333ea; }
        .status-dikirim { background: #e0e7ff; color: #4338ca; }
        .status-diantar { background: #cffafe; color: #0e7490; }
        .status-selesai { background: #dcfce7; color: #15803d; }
        .status-dibatalkan { background: #fee2e2; color: #b91c1c; }

        .empty-data {
            padding: 35px !important;
            color: #888;
            text-align: center;
        }

        /* SIDEBAR DALAM MODE RINGKAS */
        .dashboard-layout.sidebar-collapsed .sidebar {
            width: 92px;
            padding-right: 14px;
            padding-left: 14px;
        }

        .dashboard-layout.sidebar-collapsed .brand {
            justify-content: center;
        }

        .dashboard-layout.sidebar-collapsed .brand-name,
        .dashboard-layout.sidebar-collapsed .menu-link span {
            display: none;
        }

        .dashboard-layout.sidebar-collapsed .menu-link {
            padding-right: 5px;
            padding-left: 5px;
        }

        .dashboard-layout.sidebar-collapsed .main-content {
            width: calc(100% - 92px);
            margin-left: 92px;
        }

        /* RESPONSIVE */
        @media (max-width: 1350px) {
            .statistics {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 25px;
            }

            .notification-description {
                font-size: 17px;
            }
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 245px;
                padding-right: 20px;
                padding-left: 20px;
            }

            .main-content {
                width: calc(100% - 245px);
                margin-left: 245px;
                padding-right: 24px;
                padding-left: 24px;
            }

            .brand-name {
                font-size: 21px;
            }

            .notification-card {
                align-items: flex-start;
                flex-direction: column;
            }

            .orders-card {
                padding: 30px 24px;
            }

            .dashboard-layout.sidebar-collapsed .main-content {
                width: calc(100% - 92px);
                margin-left: 92px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 78px;
                padding: 20px 9px;
            }

            .brand {
                justify-content: center;
                margin-bottom: 42px;
            }

            .brand-name {
                display: none;
            }

            .brand-logo {
                flex-basis: 46px;
                width: 46px;
                height: 46px;
            }

            .menu-link {
                padding: 12px 5px;
                font-size: 14px;
            }

            .menu-link span {
                display: none;
            }

            .main-content {
                width: calc(100% - 78px);
                margin-left: 78px;
                padding: 20px 14px 32px;
            }

            .topbar {
                gap: 12px;
                margin-bottom: 25px;
            }

            .topbar-left {
                gap: 12px;
            }

            .page-title {
                font-size: 23px;
            }

            .profile-avatar {
                flex-basis: 38px;
                width: 38px;
                height: 38px;
            }

            .profile-information {
                display: none;
            }

            .notification-card {
                gap: 16px;
                margin-bottom: 28px;
                padding: 20px;
            }

            .notification-title {
                font-size: 20px;
            }

            .notification-title svg {
                flex-basis: 27px;
                width: 27px;
                height: 27px;
            }

            .notification-description {
                font-size: 14px;
            }

            .notification-button {
                padding: 10px 15px;
                font-size: 14px;
            }

            .statistics {
                grid-template-columns: 1fr;
                gap: 18px;
                margin-bottom: 28px;
            }

            .stat-card {
                min-height: 160px;
            }

            .stat-title {
                font-size: 20px;
            }

            .stat-value {
                font-size: 24px;
            }

            .orders-card {
                padding: 22px 14px;
                border-radius: 20px;
            }
        }
    </style>
</head>

<body>
<div class="dashboard-layout" id="dashboardLayout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo">G</div>
            <div class="brand-name">Gentala Coffe</div>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" class="menu-link active">
                <span>Beranda</span>
            </a>

            <a href="{{ route('admin.produk.index') }}" class="menu-link">
                <span>Produk</span>
            </a>

            <a href="{{ route('admin.pesanan.index') }}" class="menu-link">
                <span>Pesanan</span>
            </a>
        </nav>

        <div class="sidebar-logout">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button" title="Logout" aria-label="Logout">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v10"/>
                        <path d="M5.5 5.5a9 9 0 1 0 13 0"/>
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" id="menuToggle" type="button"
                        aria-label="Tampilkan atau sembunyikan sidebar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round">
                        <path d="M3 6h18"/>
                        <path d="M3 12h18"/>
                        <path d="M3 18h18"/>
                    </svg>
                </button>

                <h1 class="page-title">Beranda</h1>
            </div>

            <div class="admin-profile" title="Administrator">
                <div class="profile-avatar">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 4a3.2 3.2 0 1 1 0 6.4A3.2 3.2 0 0 1 12 6zm0 12.5a7.4 7.4 0 0 1-5.8-2.8c.1-1.9 3.9-2.9 5.8-2.9s5.7 1 5.8 2.9a7.4 7.4 0 0 1-5.8 2.8z"/>
                    </svg>
                </div>

                <div class="profile-information">
                    <span class="profile-name">
                        {{ Auth::guard('admin')->user()->nama_admin ?? 'Nama Admin' }}
                    </span>
                    <span class="profile-role">Admin Kopi Gentala</span>
                </div>
            </div>
        </header>

        <!-- NOTIFIKASI PESANAN -->
        <section class="notification-card">
            <div class="notification-content">
                <h2 class="notification-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                        <path d="M10 21h4"/>
                    </svg>
                    Notifikasi Pesanan Masuk
                </h2>

                <p class="notification-description">
                    Terdapat {{ $jumlahPesananMasuk }} pesanan baru yang telah masuk.
                    Periksa pesanan untuk melanjutkan proses penanganan.
                </p>
            </div>

            <a href="{{ route('admin.pesanan.index', ['status' => 'Pesanan Masuk']) }}"
               class="notification-button">
                Lihat Pesanan Masuk <span aria-hidden="true">→</span>
            </a>
        </section>

        <!-- KARTU STATISTIK -->
        <section class="statistics">

            <div class="stat-card">
                <svg class="stat-icon" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="11" width="6" height="10"/>
                    <rect x="9" y="4" width="6" height="17"/>
                    <rect x="15" y="8" width="6" height="13"/>
                </svg>
                <h3 class="stat-title">Penjualan Bulan Ini</h3>
                <p class="stat-value">
                    Rp{{ number_format($penjualanBulanIni, 0, ',', '.') }}
                </p>
            </div>

            <div class="stat-card">
                <svg class="stat-icon" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 2v10l7 4"/>
                </svg>
                <h3 class="stat-title">Produk Terjual</h3>
                <p class="stat-value">
                    {{ number_format($produkTerjual, 0, ',', '.') }}<span class="stat-unit"> pcs</span>
                </p>
            </div>

            <div class="stat-card">
                <svg class="stat-icon" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3v18h18"/>
                    <path d="m6 14 4-4 3 3 6-7"/>
                    <path d="M15 6h4v4"/>
                </svg>
                <h3 class="stat-title">Profit Bulanan</h3>
                <p class="stat-value">
                    Rp{{ number_format($profitBulanan, 0, ',', '.') }}
                </p>
            </div>

            <div class="stat-card">
                <svg class="stat-icon" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <path d="M3 3v18h18"/>
                    <circle cx="9" cy="9" r="1"/>
                    <circle cx="16" cy="7" r="1"/>
                    <circle cx="14" cy="15" r="1"/>
                    <circle cx="19" cy="12" r="1"/>
                </svg>
                <h3 class="stat-title">Data Pelanggan</h3>
                <p class="stat-value">
                    {{ number_format($jumlahPelanggan, 0, ',', '.') }}
                    <span class="stat-unit"> org</span>
                </p>
            </div>

        </section>

        <!-- TABEL PESANAN TERBARU -->
        <section class="orders-card" id="tabel-pesanan">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Produk/Item</th>
                        <th>Total Tagihan</th>
                        <th>Status Pesanan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesananTerbaru as $pesanan)
                        @php
                            $daftarProduk = $pesanan->detail
                                ->map(function ($detail) {
                                    return $detail->produk
                                        ? $detail->produk->nama_produk
                                        : null;
                                })
                                ->filter()
                                ->unique()
                                ->implode(', ');

                            $statusClass = match($pesanan->status_pesanan) {
                                'Pesanan Masuk' => 'status-masuk',
                                'Diproses' => 'status-diproses',
                                'Dikemas' => 'status-dikemas',
                                'Dikirim' => 'status-dikirim',
                                'Diantar' => 'status-diantar',
                                'Selesai' => 'status-selesai',
                                'Dibatalkan' => 'status-dibatalkan',
                                default => ''
                            };
                        @endphp

                        <tr>
                            <td>
                                PSN-{{ str_pad($pesanan->id_pesanan, 3, '0', STR_PAD_LEFT) }}
                            </td>

                            <td>
                                {{ $pesanan->pelanggan->nama_pelanggan ?? 'Pelanggan tidak ditemukan' }}
                            </td>

                            <td>{{ $daftarProduk ?: '-' }}</td>

                            <td>
                                Rp{{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $pesanan->status_pesanan }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-data">
                                Belum ada pesanan yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

    </main>
</div>

<script>
    // Tombol hamburger untuk mengecilkan atau memperlebar sidebar.
    const dashboardLayout = document.getElementById('dashboardLayout');
    const menuToggle = document.getElementById('menuToggle');

    menuToggle.addEventListener('click', function () {
        dashboardLayout.classList.toggle('sidebar-collapsed');
    });
</script>
</body>
</html>
