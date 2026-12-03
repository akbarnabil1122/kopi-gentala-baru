@extends('layouts.app')

@section('title', 'Akun Saya - Kopi Gentala')

@section('content')
<section class="ak-wrap">
    <h1>Akun Saya</h1>

    @if ($pelanggan)
        <div class="ak-sapaan">
            <span>Halo {{ \Illuminate\Support\Str::words($pelanggan->nama_pelanggan, 1, '') }}, Silahkan Berbelanja di Kopi Gentala</span>
        </div>
    @else
        <div class="ak-sapaan">
            <span>Miliki Akun untuk mendapatkan penawaran terbaik!</span>
            <span class="ak-sapaan-aksi">
                <a href="{{ route('login') }}" class="ak-btn">Masuk</a>
                <a href="{{ route('daftar') }}" class="ak-btn">Daftar</a>
            </span>
        </div>
    @endif

    <div class="ak-panel">
        <div class="ak-tab">
            <a href="{{ route('akun') }}" class="{{ $tab === 'pesanan' ? 'aktif' : '' }}">Pesanan</a>
            <a href="{{ route('akun', ['tab' => 'riwayat']) }}" class="{{ $tab === 'riwayat' ? 'aktif' : '' }}">Riwayat Pesanan</a>
        </div>

        @if ($daftar->isNotEmpty())
            <h2>Pesanan Saya</h2>
        @endif

        @forelse ($daftar as $p)
            @php
                $bayar = $p->pembayaran;
                $kirim = $p->pengiriman;
                $pertama = $p->detail->first();
                $lain = $p->detail->slice(1);
                $ongkir = $kirim ? $kirim->biaya_kirim : 0;
                $total = $bayar ? $bayar->jumlah_bayar : ($p->total_harga + $ongkir);
                $selesaiAtauBatal = in_array($p->status_pesanan, ['Selesai', 'Dibatalkan']);
                $foto = $pertama ? ($pertama->produk->url_gambar ?? ($pertama->produk->gambar ? asset('images/produk/'.$pertama->produk->gambar) : null)) : null;
            @endphp

            <article class="ak-kartu">
                <p class="ak-ref">Pesanan #{{ $p->id_pesanan }} &middot; {{ $p->tanggal_pesanan->translatedFormat('d F Y, H:i') }}</p>

                <div class="ak-utama">
                    <div class="ak-foto">
                        @if ($foto)
                            <img src="{{ $foto }}" alt="{{ $pertama->produk->nama_produk }}">
                        @endif
                    </div>

                    <div>
                        @if ($pertama)
                            <p class="ak-nama">{{ $pertama->produk->nama_produk }}</p>
                            <p class="ak-sub">Varian: {{ $pertama->produk->jenis_kopi }} ({{ $pertama->produk->ukuran_kemasan }} gr)</p>
                            <p class="ak-sub">{{ $pertama->jumlah }} pcs &times; Rp {{ number_format($pertama->harga_satuan, 0, ',', '.') }}</p>
                        @endif
                        @if ($lain->isNotEmpty())
                            <p class="ak-lain">+{{ $lain->count() }} produk lainnya ({{ $lain->map(fn ($d) => $d->produk->nama_produk)->join(', ') }})</p>
                        @endif
                    </div>

                    <div class="ak-total">
                        <small>Total Belanja (Termasuk Ongkir)</small>
                        <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="ak-kaki">
                    <div>
                        @if ($kirim)
                            <svg class="ak-ikon-truk" viewBox="0 0 24 24"><path d="M2 6h11v9H2zM13 9h5l3 3v3h-8z"/><circle cx="7" cy="17" r="1.6"/><circle cx="17" cy="17" r="1.6"/></svg>
                            @if ($kirim->metode_pengiriman === 'Ekspedisi')
                                Kurir: <strong>{{ $kirim->nama_ekspedisi ?? 'Menunggu diproses admin' }}</strong>
                                @if ($kirim->no_resi) &ndash; Resi: <code>{{ $kirim->no_resi }}</code> @endif
                            @else
                                Pengiriman: <strong>Antar Langsung</strong>
                            @endif
                        @endif
                        <span class="ak-status">Status: {{ $p->status_pesanan }}@if ($bayar) &middot; Pembayaran: {{ $bayar->status_pembayaran }}@endif</span>
                        @if ($bayar && $bayar->status_pembayaran === 'Menunggu Pembayaran' && $p->status_pesanan === 'Pesanan Masuk')
                            <span class="ak-status ak-batas">Bayar sebelum {{ $p->tanggal_pesanan->copy()->addMinutes((int) config('kopigentala.batas_bayar_menit', 30))->format('H:i') }} atau pesanan dibatalkan otomatis</span>
                        @elseif ($p->status_pesanan === 'Dibatalkan' && $bayar && $bayar->status_pembayaran === 'Gagal')
                            <span class="ak-status ak-batas">Dibatalkan karena pembayaran tidak diselesaikan dalam {{ config('kopigentala.batas_bayar_menit', 30) }} menit</span>
                        @endif
                    </div>

                    <div class="ak-cek">
                        @if ($p->status_pesanan === 'Selesai')
                            <span class="ak-putih hijau">Pesanan Selesai</span>
                        @elseif ($p->status_pesanan === 'Dibatalkan')
                            <span class="ak-putih merah">Pesanan Dibatalkan</span>
                        @elseif ($kirim && $kirim->no_resi)
                            <span>Cek Pengirimanmu disini</span>
                            <a href="{{ config('kopigentala.cek_resi_url') }}" target="_blank" rel="noopener" class="ak-putih">CekResi.com</a>
                        @elseif ($bayar && $bayar->status_pembayaran === 'Menunggu Pembayaran')
                            <a href="{{ route('pembayaran.tampil', $p) }}" class="ak-putih">Bayar Sekarang</a>
                        @endif
                    </div>
                </div>

                <details class="ak-detail">
                    <summary>Lihat detail pesanan</summary>
                    <div class="ak-rincian">
                        @foreach ($p->detail as $d)
                            <div>
                                <span>{{ $d->produk->nama_produk }} ({{ $d->jumlah }} &times; Rp {{ number_format($d->harga_satuan, 0, ',', '.') }})</span>
                                <span>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <div><span>Subtotal pesanan</span><span>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</span></div>
                        <div><span>Ongkos kirim</span><span>{{ $ongkir > 0 ? 'Rp '.number_format($ongkir, 0, ',', '.') : 'Gratis' }}</span></div>
                        <div class="ak-rincian-total"><span>Total pembayaran</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
                    </div>
                    @if ($kirim)
                        <p class="ak-alamat"><strong>Alamat tujuan:</strong><br>{!! nl2br(e($kirim->alamat_tujuan)) !!}</p>
                    @endif
                    @if ($p->catatan)
                        <p class="ak-alamat"><strong>Catatan:</strong> {{ $p->catatan }}</p>
                    @endif
                </details>
            </article>
        @empty
            <div class="ak-kosong">
                <svg viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M24 4L6 13v22l18 9 18-9V13L24 4z" fill="#111"/>
                    <path d="M6 13l18 9 18-9M24 22v22" stroke="#f8f5f3" stroke-width="2.5" fill="none"/>
                </svg>
                <p>Tidak ada Pesanan</p>
            </div>
        @endforelse
    </div>
</section>
@endsection