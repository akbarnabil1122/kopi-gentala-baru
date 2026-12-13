@extends('layouts.app')

@section('title', 'Kopi Gentala - Beranda')
@section('kelas_body', 'beranda')

@section('content')
<section class="br-hero">
    <div class="br-hero-isi">
        <img src="{{ asset('images/logo-tengah.png') }}" alt="Kopi Jambi Gentala" class="emblem">
        <h1>KOPI GENTALA</h1>
        <img src="{{ asset('images/garis-terang.png') }}" alt="" class="br-garis">
        <p>Lahir dari tanah Jambi, dirawat oleh tradisi. Kopi Gentala menghadirkan simfoni rasa yang pekat dan aroma memikat, mengalirkan kemewahan cita rasa autentik di setiap sesapan.</p>
    </div>
</section>

<div class="br-judul-bagian">
    <h2>PROFIL KAMI</h2>
    <img src="{{ asset('images/garis-gelap.png') }}" alt="">
</div>

<section class="br-profil" id="profil">
    <div class="br-profil-grid">
        <div class="br-profil-foto">
            <img src="{{ asset('images/profil-kami.webp') }}" alt="Produk Kopi Gentala pada rak">
        </div>
        <div class="br-profil-teks">
            <h2>SEJARAH KOPI GENTALA</h2>
            <p>Kopi Gentala lahir pada tahun 2019 di halaman Kantor Pos KO Telanai Pura sebagai simbol kebanggaan dan semangat lokal Jambi. Mengambil nama &quot;Gentala&quot;, kami berkomitmen membawa cita rasa kopi khas Jambi melintasi batas kota dan provinsi.</p>
            <p>Keautentikan rasa kami berakar langsung dari kekayaan bumi Jambi, menghadirkan varian biji kopi pilihan terbaik seperti Robusta Jangkat yang berkarakter kuat, Robusta Kerinci yang unik, hingga kelembutan aroma Arabika Kerinci yang legendaris.</p>
        </div>
        <div class="br-statistik">
            <span>2019</span><span>100%</span><span>2</span><span>100%</span>
        </div>
    </div>
</section>

<div class="br-judul-bagian">
    <h2>MENGAPA MEMILIH KAMI</h2>
    <img src="{{ asset('images/garis-gelap.png') }}" alt="">
</div>

<section class="br-mengapa">
    <div class="br-mengapa-grid">
        <div class="br-kartu-krem">
            <img src="{{ asset('images/icon-bahan.png') }}" alt="">
            <h3>Bahan Baku</h3>
            <p>Dipilih secara cermat dan diproses dengan standar ketat untuk menjaga konsistensi aroma, body, serta karakter terbaik kopi di setiap batch.</p>
        </div>
        <div class="br-kartu-krem">
            <img src="{{ asset('images/icon-rasa.png') }}" alt="">
            <h3>Rasa Autentik</h3>
            <p>Menghadirkan keunikan rasa yang berakar dari kekayaan bumi Jambi. Setiap cangkir menawarkan sensasi yang khas, hangat, dan mendalam.</p>
        </div>
        <div class="br-kartu-krem">
            <img src="{{ asset('images/icon-mutu.png') }}" alt="">
            <h3>Mutu Terjaga</h3>
            <p>Kami mengunci kesegaran produk sejak selesai diproses, memastikan aroma kuat yang menggugah selera langsung tercium begitu kemasan dibuka.</p>
        </div>
    </div>
</section>

<section class="br-banner">
    <span>GENTALA</span>
</section>

<div class="br-judul-bagian">
    <h2>MANFAAT DAN KEUNIKAN</h2>
    <img src="{{ asset('images/garis-gelap.png') }}" alt="">
</div>

<section class="br-manfaat-band">
    <div class="br-manfaat-grid">
        <div class="br-kartu-gelap">
            <img src="{{ asset('images/manfaat1.png') }}" alt="">
            <h3>Bahan Premium</h3>
            <p>Menggunakan fine robusta dan biji kopi pilihan berkualitas terbaik di kelasnya.</p>
        </div>
        <div class="br-kartu-gelap">
            <img src="{{ asset('images/manfaat2.png') }}" alt="">
            <h3>Rasa Otentik</h3>
            <p>Memberikan pengalaman menikmati karakter rasa kopi terbaik di setiap seduhan.</p>
        </div>
        <div class="br-kartu-gelap">
            <img src="{{ asset('images/manfaat3.png') }}" alt="">
            <h3>Tubuh Bugar</h3>
            <p>Membantu mengontrol nafsu makan dan mengoptimalkan proses pembakaran lemak.</p>
        </div>
        <div class="br-kartu-gelap">
            <img src="{{ asset('images/manfaat4.png') }}" alt="">
            <h3>Kaya Antioksidan</h3>
            <p>Mengandung antioksidan tinggi yang baik untuk menjaga kesehatan tubuh Anda.</p>
        </div>
    </div>
</section>

<div class="br-judul-bagian" id="produk">
    <h2>PRODUK KAMI</h2>
    <img src="{{ asset('images/garis-gelap.png') }}" alt="">
</div>

<section class="br-produk-grid">
    @forelse ($produk as $p)
        @php
            /*
             * Produk lama: produk1.png atau produk2.png
             * Lokasi: public/images/produk/
             *
             * Produk hasil upload admin: produk/nama-file.jpg
             * Lokasi: storage/app/public/produk/
             */
            $pathGambar = ltrim((string) $p->gambar, '/');

            if ($pathGambar === '') {
                $foto = null;
            } elseif (str_starts_with($pathGambar, 'produk/')) {
                $foto = asset('storage/' . $pathGambar);
            } else {
                $foto = asset('images/produk/' . $pathGambar);
            }
        @endphp

        <article class="br-produk">
            <a href="{{ route('produk.detail', $p) }}" class="br-produk-foto">
                @if ($foto)
                    <img src="{{ $foto }}" alt="{{ $p->nama_produk }}" loading="lazy">
                @endif
            </a>
            <h3>{{ $p->nama_produk }}</h3>
            <p>{{ $p->deskripsi }}</p>
            <p class="br-meta">Berat: {{ $p->ukuran_kemasan }} gr<br>Harga: Rp{{ number_format($p->harga, 0, ',', '.') }}</p>
            <a href="{{ route('produk.detail', $p) }}" class="br-beli">Beli</a>
        </article>
    @empty
        <p class="br-kosong">Produk belum tersedia.</p>
    @endforelse
</section>

<div class="br-judul-bagian br-judul-alamat">
    <h2>ALAMAT</h2>
    <img src="{{ asset('images/garis-gelap.png') }}" alt="">
</div>

<section class="br-alamat-band">
    <div class="br-peta-kotak">
        <iframe src="{{ config('kopigentala.peta_embed') }}" title="Lokasi Kopi Gentala di Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        <a href="{{ config('kopigentala.peta_url') }}" target="_blank" rel="noopener" class="br-peta-buka">Buka di Google Maps</a>
        @if (config('kopigentala.alamat'))
            <p>{{ config('kopigentala.alamat') }}</p>
        @endif
    </div>
</section>
@endsection
