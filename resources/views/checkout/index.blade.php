@extends('layouts.app')

@section('title', 'Checkout - Kopi Gentala')

@section('content')
<section class="co-wrap">
    <form method="POST" action="{{ route('checkout.simpan') }}" class="co-grid">
        @csrf

        <div class="co-panel">
            <h2>Detail Alamat</h2>

            @if ($errors->any())
                <div class="galat">
                    @foreach ($errors->all() as $pesan)
                        <div>{{ $pesan }}</div>
                    @endforeach
                </div>
            @endif

            <input type="text" name="nama_penerima" value="{{ old('nama_penerima', $pelanggan->nama_pelanggan) }}" placeholder="Nama" aria-label="Nama" required>

            <div class="co-dua">
                <input type="email" value="{{ $pelanggan->email }}" placeholder="Email" aria-label="Email" readonly>
                <input type="tel" name="no_telepon" value="{{ old('no_telepon', $pelanggan->no_telepon) }}" placeholder="No. Hp" aria-label="No. Hp" required>
            </div>

            <input type="text" name="negara" value="{{ old('negara', 'Indonesia') }}" placeholder="Negara" aria-label="Negara" required>

            <input type="text" name="kota_kecamatan" value="{{ old('kota_kecamatan') }}" placeholder="Kota dan Kecamatan" aria-label="Kota dan Kecamatan" required>

            <textarea name="alamat_lengkap" placeholder="Deskripsi (nama jalan, nomor rumah, RT/RW, patokan)" aria-label="Deskripsi alamat lengkap" required>{{ old('alamat_lengkap', $pelanggan->alamat) }}</textarea>

            <input type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Catatan untuk penjual (opsional)" aria-label="Catatan untuk penjual">

            <h2 class="co-sub">Metode Pengiriman</h2>
            <label class="co-opsi">
                <input type="radio" name="metode_pengiriman" value="Antar Langsung" data-ongkir="0" @checked(old('metode_pengiriman', 'Ekspedisi') === 'Antar Langsung')>
                <span>Antar Langsung (Gratis, untuk area dekat)</span>
            </label>
            <label class="co-opsi">
                <input type="radio" name="metode_pengiriman" value="Ekspedisi" data-ongkir="{{ $ongkirEkspedisi }}" @checked(old('metode_pengiriman', 'Ekspedisi') === 'Ekspedisi')>
                <span>Ekspedisi (Rp {{ number_format($ongkirEkspedisi, 0, ',', '.') }})</span>
            </label>

            <h2 class="co-sub">Metode Pembayaran</h2>
            <label class="co-opsi">
                <input type="radio" name="metode_pembayaran" value="QRIS" checked>
                <span>Qris</span>
            </label>
            <label class="co-opsi mati">
                <input type="radio" disabled>
                <span>Transfer Bank (segera Hadir)</span>
            </label>
        </div>

        <aside class="co-panel co-ringkasan">
            @foreach ($item as $i)
                @php
                    $foto = $i->produk->url_gambar ?? ($i->produk->gambar ? asset('images/produk/'.$i->produk->gambar) : null);
                @endphp
                <div class="co-produk">
                    <div class="co-foto">
                        @if ($foto)
                            <img src="{{ $foto }}" alt="{{ $i->produk->nama_produk }}">
                        @endif
                    </div>
                    <div>
                        <p class="co-nama">{{ $i->produk->nama_produk }}</p>
                        <p class="co-harga">Rp. {{ number_format($i->produk->harga, 0, ',', '.') }}</p>
                        @if ($i->jumlah > 1)
                            <p class="co-qty">Jumlah: {{ $i->jumlah }}</p>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="co-rincian">
                <div><span>Subtotal pesanan</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                <div><span>Subtotal pengiriman</span><span id="ongkir-teks"></span></div>
                <div class="total"><span>Subtotal Pembayaran</span><span id="total-teks"></span></div>
            </div>

            <button type="submit" class="co-buat">Buat Pesanan</button>
        </aside>
    </form>
</section>

<script>
    const subtotal = {{ (int) round($subtotal) }};
    const rp = (n) => 'Rp ' + n.toLocaleString('id-ID');

    function hitung() {
        const pilih = document.querySelector('input[name="metode_pengiriman"]:checked');
        const ongkir = pilih ? parseInt(pilih.dataset.ongkir, 10) : 0;
        document.getElementById('ongkir-teks').textContent = ongkir === 0 ? 'Gratis' : rp(ongkir);
        document.getElementById('total-teks').textContent = rp(subtotal + ongkir);
    }

    document.querySelectorAll('input[name="metode_pengiriman"]').forEach((r) => r.addEventListener('change', hitung));
    hitung();
</script>
@endsection