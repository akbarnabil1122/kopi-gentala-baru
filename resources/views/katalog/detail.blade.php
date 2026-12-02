@extends('layouts.app')

@section('title', $produk->nama_produk.' - Kopi Gentala')

@section('content')
@php
    $foto = $produk->url_gambar ?? ($produk->gambar ? asset('images/produk/'.$produk->gambar) : null);
    $fotoLandscape = $produk->gambar ? 'detail-'.basename($produk->gambar) : null;
    if ($fotoLandscape && file_exists(public_path('images/produk/'.$fotoLandscape))) {
        $foto = asset('images/produk/'.$fotoLandscape);
    }
@endphp

<section class="dt-wrap">
    <div class="dt-atas">
        <div class="dt-foto">
            @if ($foto)
                <img src="{{ $foto }}" alt="{{ $produk->nama_produk }}">
            @endif
        </div>

        <div class="dt-info">
            <div>
                <h1>{{ $produk->nama_produk }}</h1>
                <p class="dt-harga">Rp. {{ number_format($produk->harga, 0, ',', '.') }}</p>
                <div class="dt-spek">
                    <p>Ketersediaan : {{ $produk->stok > 0 ? 'Ada' : 'Habis' }}</p>
                    <p>Jumlah Stok : {{ $produk->stok }}</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="galat">{{ $errors->first() }}</div>
            @endif

            @if ($produk->stok > 0)
                <form method="POST" action="{{ route('keranjang.tambah') }}" class="dt-aksi">
                    @csrf
                    <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">

                    <div class="dt-stepper">
                        <button type="button" id="kurang" aria-label="Kurangi">&minus;</button>
                        <input type="number" name="jumlah" id="jumlah" value="1" min="1" max="{{ $produk->stok }}">
                        <button type="button" id="tambah" aria-label="Tambah">+</button>
                    </div>

                    <button type="submit" name="langsung" value="1" class="dt-tombol dt-pesan">Pesan Sekarang</button>
                    <button type="submit" class="dt-tombol dt-keranjang">Keranjang</button>
                </form>
            @else
                <p class="galat">Stok produk ini sedang habis.</p>
            @endif
        </div>
    </div>

    <div class="dt-deskripsi">
        <h2>Deskripsi Produk</h2>
        <p>{!! nl2br(e($produk->deskripsi)) !!}</p>
        <p class="dt-meta">Kategori: {{ $produk->jenis_kopi }} &middot; Berat: {{ $produk->ukuran_kemasan }} gr</p>
    </div>
</section>

<script>
    const jumlah = document.getElementById('jumlah');
    if (jumlah) {
        const maks = parseInt(jumlah.max, 10);
        const atur = (n) => { jumlah.value = Math.min(Math.max(n || 1, 1), maks); };
        document.getElementById('kurang').addEventListener('click', () => atur(parseInt(jumlah.value, 10) - 1));
        document.getElementById('tambah').addEventListener('click', () => atur(parseInt(jumlah.value, 10) + 1));
        jumlah.addEventListener('change', () => atur(parseInt(jumlah.value, 10)));
    }
</script>
@endsection