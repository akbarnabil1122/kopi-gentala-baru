<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kopi Gentala')</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="@yield('kelas_body')">
    <header class="navbar">
        <div class="nav-isi">
            <a href="{{ route('beranda') }}" class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Gentala" class="brand-logo">
                <span>Gentala Coffe</span>
            </a>

            <nav class="nav-menu">
                <a href="{{ route('beranda') }}">Beranda</a>
                <a href="{{ route('beranda') }}#profil">Profil</a>
                <a href="{{ route('produk.index') }}">Produk</a>
                <a href="#kontak">Kontak</a>
            </nav>

            <div class="nav-aksi">
                @auth('pelanggan')
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-keluar">Keluar</button>
                    </form>
                @endauth
                <a href="{{ route('keranjang.index') }}" aria-label="Keranjang">
                    <svg viewBox="0 0 24 24"><path d="M3 4h2l2.4 11h9.2L19 7H6.2"/><circle cx="9" cy="19" r="1.4"/><circle cx="17" cy="19" r="1.4"/></svg>
                </a>
                <a href="{{ route('akun') }}" aria-label="Akun">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="10" r="3"/><path d="M6.5 18c1.2-2.4 3-3.5 5.5-3.5s4.3 1.1 5.5 3.5"/></svg>
                </a>
            </div>
        </div>
    </header>

    <main>
        @if (session('status'))
            <div class="notif">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <div class="ig-strip">
        <div class="foot-lebar">
            <a href="https://instagram.com/{{ config('kopigentala.instagram') }}" target="_blank" rel="noopener" class="ig-isi">
                <img src="{{ asset('images/ikon-instagram.png') }}" alt="Instagram">
                <span>
                    <strong>#kopigentala</strong>
                    <small>&#64;{{ config('kopigentala.instagram') }}</small>
                </span>
            </a>
        </div>
    </div>

    <footer class="foot" id="kontak">
        <div class="foot-lebar">
            <div class="foot-judul-kotak">
                <span>KOPI GENTALA</span>
                <img src="{{ asset('images/logo.png') }}" alt="">
            </div>

            <div class="foot-kolom">
                <div>
                    <h3 class="foot-h">Tentang Kami</h3>
                    <p class="foot-tentang">Menghadirkan kehangatan sejati dari tanah Jambi langsung ke cangkir Anda. Komitmen kami adalah menjaga keautentikan rasa di setiap seduhan</p>
                </div>

                <div>
                    <h3 class="foot-h">Menu</h3>
                    <ul class="foot-menu">
                        <li><a href="{{ route('beranda') }}">Beranda</a></li>
                        <li><a href="{{ route('beranda') }}#profil">Profil</a></li>
                        <li><a href="{{ route('produk.index') }}">Produk</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                        <li><a href="#">Artikel</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="foot-h">Hubungi Kami</h3>

                    <a href="https://wa.me/{{ config('kopigentala.whatsapp') }}" target="_blank" rel="noopener" class="kartu-kontak">
                        <span class="kk-ikon"><img src="{{ asset('images/ikon-telepon.png') }}" alt=""></span>
                        <span class="kk-teks"><strong>+{{ config('kopigentala.whatsapp') }}</strong><small>Nomor WhatsApp</small></span>
                    </a>

                    <a href="mailto:{{ config('kopigentala.email') }}" class="kartu-kontak">
                        <span class="kk-ikon"><img src="{{ asset('images/ikon-email.png') }}" alt=""></span>
                        <span class="kk-teks"><strong>{{ config('kopigentala.email') }}</strong><small>Email</small></span>
                    </a>

                    <a href="https://instagram.com/{{ config('kopigentala.instagram') }}" target="_blank" rel="noopener" class="kartu-kontak">
                        <span class="kk-ikon"><img src="{{ asset('images/ikon-instagram-putih.png') }}" alt=""></span>
                        <span class="kk-teks"><strong>{{ config('kopigentala.instagram') }}</strong><small>Follow Instagram</small></span>
                    </a>

                    <a href="{{ config('kopigentala.shopee_url') ?: '#' }}" @if (config('kopigentala.shopee_url')) target="_blank" rel="noopener" @endif class="kartu-kontak">
                        <span class="kk-ikon"><img src="{{ asset('images/ikon-shopee.png') }}" alt=""></span>
                        <span class="kk-teks"><strong>{{ config('kopigentala.shopee_nama') }}</strong><small>SHOPEE</small></span>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>