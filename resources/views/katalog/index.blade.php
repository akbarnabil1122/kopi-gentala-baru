@extends('layouts.app')

@section('title', 'Produk - Kopi Gentala')

@section('content')
<div class="br-judul-bagian">
    <h2>PRODUK KAMI</h2>
    <img src="{{ asset('images/garis-gelap.png') }}" alt="">
</div>

<section class="br-produk-grid br-produk-halaman">
    @forelse ($produk as $p)
        @php
            $foto = $p->url_gambar ?? ($p->gambar ? asset('images/produk/'.$p->gambar) : null);
        @endphp
        <article class="br-produk">
            <a href="{{ route('produk.detail', $p) }}" class="br-produk-foto">
                @if ($foto)
                    <img src="{{ $foto }}" alt="{{ $p->nama_produk }}">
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
@endsection