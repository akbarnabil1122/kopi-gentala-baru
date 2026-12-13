<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan - Gentala Coffe</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #fff;
            color: #111;
            font-family: Arial, sans-serif;
        }

        .layout {
            display: flex;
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
            background: #fff;
            box-shadow: 5px 0 25px rgba(0,0,0,.06);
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
            color: #503e36;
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
            color: #503e36;
            font: bold 18px Georgia, serif;
            text-align: center;
            text-decoration: none;
            transition: background .2s ease, color .2s ease, box-shadow .2s ease;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #503e36;
            color: #fff;
            box-shadow: 0 5px 18px rgba(80,62,54,.22);
        }

        .sidebar-logout {
            margin-top: auto;
            display: flex;
            justify-content: center;
        }

        .logout-button {
            background: none;
            border: none;
            color: #503e36;
            cursor: pointer;
        }

        .logout-button svg {
            width: 29px;
            height: 29px;
        }

        /* KONTEN UTAMA */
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
            font-weight: normal;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .admin-avatar {
            display: grid;
            flex: 0 0 48px;
            width: 48px;
            height: 48px;
            place-items: center;
            overflow: hidden;
            border-radius: 50%;
            background: #e9e4df;
            color: #503e36;
            font-weight: bold;
        }

        .admin-info strong {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .admin-info span {
            font-size: 12px;
            color: #333;
        }

        /* BANNER PESANAN */
        .page-banner {
            min-height: 128px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,.17);
            margin-bottom: 18px;
        }

        .banner-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: Georgia, serif;
            font-size: 25px;
            color: #111;
            margin-bottom: 10px;
        }

        .banner-title svg {
            width: 40px;
            height: 40px;
            color: #503e36;
            flex-shrink: 0;
        }

        .banner-description {
            font-family: Georgia, serif;
            color: #aaa;
            font-size: 20px;
            line-height: 1.4;
        }

        .new-order-badge {
            background: #fce5dc;
            color: #b94e20;
            padding: 8px 30px;
            border-radius: 30px;
            font-size: 16px;
            white-space: nowrap;
        }

        /* INFORMASI PEMBAYARAN */
        .payment-info {
            min-height: 129px;
            border: 1px solid #b9b5b3;
            border-radius: 9px;
            background: #f8f5f4;
            padding: 10px 18px;
            margin-bottom: 21px;
        }

        .payment-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: Georgia, serif;
            font-size: 25px;
            margin-bottom: 10px;
        }

        .payment-title svg {
            width: 39px;
            height: 39px;
            color: #398b42;
            flex-shrink: 0;
        }

        .payment-description {
            font-family: Georgia, serif;
            font-size: 20px;
            line-height: 1.4;
            color: #aaa;
        }

        /* TABEL PESANAN */
        .table-card {
            min-height: 575px;
            padding: 30px 35px 42px;
            background: #fff;
            border-radius: 25px;
            box-shadow: 0 5px 25px rgba(0,0,0,.09);
        }

        .table-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 87px;
        }

        .search-box {
            width: 400px;
            height: 40px;
            background: #f3f1f1;
            border-radius: 9px;
            display: flex;
            align-items: center;
            padding: 0 16px;
            gap: 10px;
        }

        .search-box svg {
            width: 17px;
            height: 17px;
            color: #aaa;
            flex-shrink: 0;
        }

        .search-box input {
            border: none;
            outline: none;
            background: transparent;
            width: 100%;
            font-size: 11px;
        }

        .filter-form {
            width: 178px;
            position: relative;
        }

        .filter-select {
            width: 100%;
            height: 40px;
            padding: 0 13px 0 40px;
            border: none;
            border-radius: 9px;
            color: #999;
            background: #f3f1f1;
            outline: none;
            font-size: 11px;
            cursor: pointer;
        }

        .filter-icon {
            position: absolute;
            left: 13px;
            top: 11px;
            width: 17px;
            height: 17px;
            color: #999;
            pointer-events: none;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
            color: #111;
        }

        th, td {
            border: 1px solid #c8c8c8;
            height: 52px;
            padding: 8px 10px;
            text-align: center;
            font-size: 14px;
            vertical-align: middle;
        }

        th {
            height: 52px;
            font-weight: bold;
            background: #fff;
        }

        tbody tr:hover {
            background: #faf9f8;
        }

        .product-name {
            font-size: 14px;
        }

        /* DROPDOWN STATUS */
        .status-form {
            width: 100%;
        }

        .status-wrapper {
            position: relative;
            width: 100%;
        }

        .status-icon {
            position: absolute;
            left: 10px;
            top: 8px;
            width: 16px;
            height: 16px;
            color: #aaa;
            pointer-events: none;
        }

        .status-select {
            width: 100%;
            height: 32px;
            border: none;
            outline: none;
            border-radius: 9px;
            background: #f2f0f0;
            color: #888;
            font-size: 11px;
            padding: 0 8px 0 30px;
            cursor: pointer;
        }

        /* TOMBOL WHATSAPP */
        .wa-button {
            width: 100%;
            min-width: 125px;
            height: 33px;
            border: 1px solid #999;
            border-radius: 7px;
            background: #fff;
            color: #111;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 1px;
            transition: .2s;
        }

        .wa-button:hover {
            background: #f2faf3;
            border-color: #35a853;
        }

        .wa-button-top {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            font-size: 10px;
        }

        .wa-button svg {
            width: 12px;
            height: 12px;
            color: #25a45a;
        }

        .wa-number {
            font-size: 7px;
            color: #999;
        }

        .wa-disabled {
            color: #aaa;
            font-size: 11px;
        }

        /* NOMOR RESI */
        .resi-input {
            width: 100%;
            height: 32px;
            border: 1px solid #555;
            border-radius: 4px;
            outline: none;
            padding: 0 7px;
            font-size: 11px;
        }

        .resi-input:focus {
            border-color: #503e36;
        }

        .empty-data {
            padding: 35px;
            color: #999;
        }

        /* PAGINATION CUSTOM */
        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px 20px;
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #eee;
            font-family: Arial, sans-serif;
        }

        .pagination-info {
            color: #777;
            font-size: 13px;
            line-height: 1.5;
        }

        .pagination-nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 6px;
        }

        .pagination-link,
        .pagination-current,
        .pagination-disabled {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 11px;
            border: 1px solid #e3dfdc;
            border-radius: 8px;
            background: #fff;
            color: #503e36;
            font-size: 13px;
            line-height: 1;
            text-decoration: none;
            transition: background .2s ease, color .2s ease, border-color .2s ease;
        }

        .pagination-link:hover {
            border-color: #503e36;
            background: #f7f3f1;
            color: #503e36;
        }

        .pagination-current {
            border-color: #503e36;
            background: #503e36;
            color: #fff;
            font-weight: bold;
        }

        .pagination-disabled {
            background: #f8f7f6;
            color: #b8b1ad;
            cursor: not-allowed;
        }

        .pagination-ellipsis {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 26px;
            color: #999;
            font-size: 13px;
        }

        .pagination-link svg,
        .pagination-disabled svg {
            width: 14px;
            height: 14px;
        }

        @media (max-width: 600px) {
            .pagination {
                justify-content: center;
                flex-direction: column;
                align-items: stretch;
            }

            .pagination-info {
                text-align: center;
            }

            .pagination-nav {
                justify-content: center;
            }

            .pagination-link,
            .pagination-current,
            .pagination-disabled {
                min-width: 34px;
                height: 34px;
                padding: 0 9px;
            }
        }

        /* NOTIFIKASI */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        /* SIDEBAR MODE RINGKAS - sama dengan Beranda dan Produk */
        .layout.sidebar-collapsed .sidebar {
            width: 92px;
            padding-right: 14px;
            padding-left: 14px;
        }

        .layout.sidebar-collapsed .brand {
            justify-content: center;
        }

        .layout.sidebar-collapsed .brand-name,
        .layout.sidebar-collapsed .menu-link span {
            display: none;
        }

        .layout.sidebar-collapsed .menu-link {
            padding-right: 5px;
            padding-left: 5px;
        }

        .layout.sidebar-collapsed .main-content {
            width: calc(100% - 92px);
            margin-left: 92px;
        }

        /* RESPONSIVE - kerangka sama dengan Beranda dan Produk */
        @media (max-width: 1350px) {
            .banner-description,
            .payment-description {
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

            .page-banner {
                align-items: flex-start;
            }

            .banner-description,
            .payment-description {
                font-size: 17px;
            }

            .table-card {
                padding: 28px 24px;
            }

            .layout.sidebar-collapsed .main-content {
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

            .brand-name,
            .menu-link span {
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

            .admin-info {
                display: none;
            }

            .admin-avatar {
                flex-basis: 38px;
                width: 38px;
                height: 38px;
            }

            .page-banner {
                flex-direction: column;
                gap: 16px;
                margin-bottom: 18px;
                padding: 20px;
            }

            .new-order-badge {
                align-self: flex-end;
            }

            .banner-title,
            .payment-title {
                font-size: 20px;
            }

            .banner-description,
            .payment-description {
                font-size: 15px;
            }

            .payment-info {
                padding: 16px;
            }

            .table-card {
                padding: 22px 14px;
                border-radius: 20px;
            }

            .table-toolbar {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
                margin-bottom: 35px;
            }

            .search-box,
            .filter-form {
                width: 100%;
            }

            .layout.sidebar-collapsed .main-content {
                width: calc(100% - 78px);
                margin-left: 78px;
            }
        }

    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-logo">G</div>
            <div class="brand-name">Gentala Coffe</div>
        </div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <span>Beranda</span>
            </a>

            <a href="{{ route('admin.produk.index') }}" class="menu-link">
                <span>Produk</span>
            </a>

            <a href="{{ route('admin.pesanan.index') }}" class="menu-link active">
                <span>Pesanan</span>
            </a>

        </nav>

        <div class="sidebar-logout">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button" title="Logout">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5"
                         stroke-linecap="round">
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

                <button class="menu-toggle" id="menuToggle" type="button" aria-label="Tampilkan atau sembunyikan sidebar">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round">
                        <path d="M3 6h18"/>
                        <path d="M3 12h18"/>
                        <path d="M3 18h18"/>
                    </svg>
                </button>

                <h1 class="page-title">Pesanan</h1>

            </div>

            <div class="admin-profile">

                <div class="admin-avatar">
                    {{ strtoupper(substr(Auth::guard('admin')->user()->nama_admin ?? 'A', 0, 1)) }}
                </div>

                <div class="admin-info">
                    <strong>
                        {{ Auth::guard('admin')->user()->nama_admin ?? 'Nama Admin' }}
                    </strong>

                    <span>Admin Kopi Gentala</span>
                </div>

            </div>

        </header>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- BANNER DAFTAR PESANAN -->
        <section class="page-banner">

            <div>
                <h2 class="banner-title">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.3"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5z"/>
                        <path d="m8 12 2.5 2.5L16 9"/>
                    </svg>

                    Daftar Pesanan Masuk
                </h2>

                <p class="banner-description">
                    Kelola pesanan pelanggan Kopi Gentala.
                </p>
            </div>

            <div class="new-order-badge">
                {{ $jumlahPesananMasuk }} Pesanan Baru
            </div>

        </section>

        <!-- INFORMASI PEMBAYARAN -->
        <section class="payment-info">

            <h2 class="payment-title">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2 20 5v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5l8-3z"/>
                    <path d="m8.5 12 2.3 2.3 4.7-5"/>
                </svg>

                Status Pembayaran Terverifikasi
            </h2>

            <p class="payment-description">
                Admin melakukan verifikasi pembayaran pelanggan melalui QRIS
                atau transfer bank sebelum pesanan diproses.
            </p>

        </section>

        <!-- TABEL PESANAN -->
        <section class="table-card">

            <div class="table-toolbar">

                <!-- PENCARIAN -->
                <form action="{{ route('admin.pesanan.index') }}"
                      method="GET"
                      class="search-box">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 5 5"/>
                    </svg>

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari Nama"
                        value="{{ request('search') }}"
                    >

                    @if(request('status'))
                        <input type="hidden" name="status"
                               value="{{ request('status') }}">
                    @endif

                </form>

                <!-- FILTER STATUS -->
                <form action="{{ route('admin.pesanan.index') }}"
                      method="GET"
                      class="filter-form">

                    @if(request('search'))
                        <input type="hidden" name="search"
                               value="{{ request('search') }}">
                    @endif

                    <svg class="filter-icon" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M4 4h16l-6.5 7.5v6l-3 2v-8L4 4z"/>
                    </svg>

                    <select name="status"
                            class="filter-select"
                            onchange="this.form.submit()">

                        <option value="">Status Pemesanan</option>

                        @foreach([
                            'Pesanan Masuk',
                            'Diproses',
                            'Dikemas',
                            'Dikirim',
                            'Diantar',
                            'Selesai',
                            'Dibatalkan'
                        ] as $status)
                            <option value="{{ $status }}"
                                {{ request('status') === $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach

                    </select>

                </form>

            </div>

            <!-- ISI TABEL -->
            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>ID Pelanggan</th>
                            <th>Produk yang Dipesan</th>
                            <th>Total Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                            <th>No. Resi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pesanan as $item)

                            @php
                                $nomorWa = preg_replace(
                                    '/\D+/',
                                    '',
                                    $item->pelanggan->no_telepon ?? ''
                                );

                                if (str_starts_with($nomorWa, '0')) {
                                    $nomorWa = '62' . substr($nomorWa, 1);
                                } elseif (str_starts_with($nomorWa, '8')) {
                                    $nomorWa = '62' . $nomorWa;
                                }
                            @endphp

                            <tr>

                                <!-- ID PESANAN -->
                                <td>
                                    PSN-{{ str_pad($item->id_pesanan, 3, '0', STR_PAD_LEFT) }}
                                </td>

                                <!-- ID PELANGGAN -->
                                <td>
                                    PLG-{{ str_pad($item->id_pelanggan, 3, '0', STR_PAD_LEFT) }}
                                </td>

                                <!-- PRODUK -->
                                <td>
                                    <div class="product-name">
                                        @foreach($item->detail as $detail)
                                            <div>
                                                {{ $detail->produk->nama_produk ?? 'Produk tidak tersedia' }}
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                <!-- TOTAL PEMBAYARAN -->
                                <td>
                                    Rp{{ number_format($item->pembayaran->jumlah_bayar ?? $item->total_harga, 0, ',', '.') }}

                @if($item->pembayaran?->status_pembayaran === 'Sudah Dibayar')
                    <div><small>Sudah Dibayar</small></div>
                @elseif($item->pembayaran?->status_pembayaran === 'Menunggu Pembayaran' && $item->status_pesanan !== 'Dibatalkan')
                    <form action="{{ route('admin.pesanan.verifikasi', $item->id_pesanan) }}" method="POST"
                          onsubmit="return confirm('Dana sudah masuk sesuai nominal?')">
                        @csrf
                        @method('PUT')
                        <button type="submit">Verifikasi Bayar</button>
                    </form>
                @else
                    <div><small>{{ $item->pembayaran->status_pembayaran ?? '-' }}</small></div>
                @endif
                                </td>

                                <!-- STATUS -->
                                <td>

                                    <form
                                        action="{{ route('admin.pesanan.update-status', $item->id_pesanan) }}"
                                        method="POST"
                                        class="status-form"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <input type="hidden"
                                               name="nama_ekspedisi"
                                               value="{{ $item->pengiriman->nama_ekspedisi ?? '' }}">

                                        <input type="hidden"
                                               name="no_resi"
                                               value="{{ $item->pengiriman->no_resi ?? '' }}">

                                        <div class="status-wrapper">

                                            <svg class="status-icon"
                                                 viewBox="0 0 24 24"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="1.8"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round">
                                                <path d="M4 4h16l-6.5 7.5v6l-3 2v-8L4 4z"/>
                                            </svg>

                                            <select
                                                name="status_pesanan"
                                                class="status-select"
                                                onchange="this.form.submit()"
                                            >

                                                @foreach([
                                                    'Pesanan Masuk',
                                                    'Diproses',
                                                    'Dikemas',
                                                    'Dikirim',
                                                    'Diantar',
                                                    'Selesai',
                                                    'Dibatalkan'
                                                ] as $status)
                                                    <option value="{{ $status }}"
                                                        {{ $item->status_pesanan === $status ? 'selected' : '' }}>
                                                        {{ $status }}
                                                    </option>
                                                @endforeach

                                            </select>

                                        </div>

                                    </form>

                                </td>

                                <!-- AKSI WHATSAPP -->
                                <td>

                                    @if($nomorWa)
                                        <a
                                            href="https://wa.me/{{ $nomorWa }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="wa-button"
                                            title="Hubungi pelanggan melalui WhatsApp"
                                        >
                                            <span class="wa-button-top">
                                                <svg viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.8"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round">
                                                    <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5z"/>
                                                </svg>

                                                Hubungi WA
                                            </span>

                                            <span class="wa-number">
                                                {{ $item->pelanggan->no_telepon }}
                                            </span>
                                        </a>
                                    @else
                                        <span class="wa-disabled">
                                            Nomor tidak tersedia
                                        </span>
                                    @endif

                                </td>

                                <!-- NOMOR RESI -->
                                <td>

                                    <form
                                        action="{{ route('admin.pesanan.update-status', $item->id_pesanan) }}"
                                        method="POST"
                                        class="status-form"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <input type="hidden"
                                               name="status_pesanan"
                                               value="{{ $item->status_pesanan }}">

                                        <input type="hidden"
                                               name="nama_ekspedisi"
                                               value="{{ $item->pengiriman->nama_ekspedisi ?? '' }}">

                                        <input
                                            type="text"
                                            name="no_resi"
                                            class="resi-input"
                                            placeholder="No. resi"
                                            value="{{ $item->pengiriman->no_resi ?? '' }}"
                                            onchange="this.form.submit()"
                                        >

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty-data">
                                    Belum ada pesanan yang ditemukan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            @if ($pesanan->hasPages())
                <div class="pagination">
                    <div class="pagination-info">
                        Menampilkan
                        <strong>{{ $pesanan->firstItem() ?? 0 }}</strong>
                        sampai
                        <strong>{{ $pesanan->lastItem() ?? 0 }}</strong>
                        dari
                        <strong>{{ $pesanan->total() }}</strong>
                        pesanan
                    </div>

                    <nav class="pagination-nav" aria-label="Navigasi halaman pesanan">
                        {{-- Tombol halaman sebelumnya --}}
                        @if ($pesanan->onFirstPage())
                            <span class="pagination-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                                &lsaquo;
                            </span>
                        @else
                            <a class="pagination-link"
                               href="{{ $pesanan->previousPageUrl() }}"
                               rel="prev"
                               aria-label="Halaman sebelumnya">
                                &lsaquo;
                            </a>
                        @endif

                        {{-- Nomor halaman --}}
                        @foreach ($pesanan->getUrlRange(1, $pesanan->lastPage()) as $page => $url)
                            @if ($page == $pesanan->currentPage())
                                <span class="pagination-current" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="pagination-link" href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        {{-- Tombol halaman berikutnya --}}
                        @if ($pesanan->hasMorePages())
                            <a class="pagination-link"
                               href="{{ $pesanan->nextPageUrl() }}"
                               rel="next"
                               aria-label="Halaman berikutnya">
                                &rsaquo;
                            </a>
                        @else
                            <span class="pagination-disabled" aria-disabled="true" aria-label="Halaman berikutnya">
                                &rsaquo;
                            </span>
                        @endif
                    </nav>
                </div>
            @endif

        </section>

    </main>

</div>

<script>
    // Tombol hamburger untuk mengecilkan atau memperlebar sidebar.
    const pesananLayout = document.querySelector('.layout');
    const pesananMenuToggle = document.getElementById('menuToggle');

    pesananMenuToggle.addEventListener('click', function () {
        pesananLayout.classList.toggle('sidebar-collapsed');
    });
</script>

</body>
</html>