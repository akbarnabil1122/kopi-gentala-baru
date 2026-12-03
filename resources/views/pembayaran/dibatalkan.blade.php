@extends('layouts.app')

@section('title', 'Pesanan Dibatalkan - Kopi Gentala')

@section('content')
<section class="blok">
    <div class="container isi-sempit">
        <div class="panel pb-batal">
            <h2>Pesanan #{{ $pesanan->id_pesanan }} Dibatalkan</h2>
            <p>Pesanan ini dibatalkan karena pembayaran tidak diterima dalam {{ config('kopigentala.batas_bayar_menit', 30) }} menit sejak pesanan dibuat. Stok produk sudah dikembalikan.</p>
            <p>Jika Anda sudah terlanjur membayar, segera hubungi kami lewat WhatsApp beserta bukti pembayaran.</p>
            <div class="aksi">
                <a href="https://wa.me/{{ config('kopigentala.whatsapp') }}?text={{ urlencode('Halo Kopi Gentala, pesanan #'.$pesanan->id_pesanan.' saya dibatalkan otomatis, tetapi saya sudah melakukan pembayaran.') }}" target="_blank" rel="noopener" class="tombol-garis">Hubungi via WhatsApp</a>
                <a href="{{ route('produk.index') }}" class="tombol">Belanja Lagi</a>
            </div>
        </div>
    </div>
</section>
@endsection