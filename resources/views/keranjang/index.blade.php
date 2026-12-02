@extends('layouts.app')

@section('title', 'Keranjang Saya - Kopi Gentala')

@section('content')
<section class="kr-halaman">
    <div class="kr-wrap">
        <h1>Keranjang Saya</h1>

        @if ($errors->any())
            <div class="galat">{{ $errors->first() }}</div>
        @endif

        <div class="kr-panel">
            @forelse ($item as $i)
                @php
                    $foto = $i->produk->url_gambar ?? ($i->produk->gambar ? asset('images/produk/'.$i->produk->gambar) : null);
                    $bagian = preg_split('/\s+[–-]\s+/u', $i->produk->nama_produk, 2);
                    $namaMerek = $bagian[0];
                    $jenisProduk = $bagian[1] ?? $i->produk->jenis_kopi;
                @endphp

                <div class="kr-item">
                    <span class="kr-titik" aria-hidden="true"></span>

                    <a href="{{ route('produk.detail', $i->produk) }}" class="kr-foto">
                        @if ($foto)
                            <img src="{{ $foto }}" alt="{{ $i->produk->nama_produk }}">
                        @endif
                    </a>

                    <div class="kr-info">
                        <a href="{{ route('produk.detail', $i->produk) }}">{{ $i->produk->nama_produk }}</a>
                        <p class="kr-harga">Rp. {{ number_format($i->produk->harga, 0, ',', '.') }}</p>
                    </div>

                    <form method="POST" action="{{ route('keranjang.ubah', $i) }}" class="kr-jumlah">
                        @csrf
                        @method('PATCH')
                        <button type="button" data-delta="-1" aria-label="Kurangi">&minus;</button>
                        <input type="number" name="jumlah" value="{{ $i->jumlah }}" min="1" max="{{ $i->produk->stok }}">
                        <button type="button" data-delta="1" aria-label="Tambah">+</button>
                    </form>

                    <button type="button" class="kr-hapus" aria-label="Hapus dari keranjang"
                            data-hapus
                            data-nama="{{ $namaMerek }}"
                            data-jenis="{{ $jenisProduk }}"
                            data-aksi="{{ route('keranjang.hapus', $i) }}">
                        <svg viewBox="0 0 24 24"><path d="M9 3h6l1 2h4v2H4V5h4l1-2zM6 9h12l-1 12H7L6 9z"/></svg>
                    </button>
                </div>
            @empty
                <div class="kr-kosong">
                    <svg viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M5 20h38l-4 17a3 3 0 0 1-3 2.3H12a3 3 0 0 1-3-2.3L5 20z"/>
                        <path d="M13 20L20 8M35 20L28 8" fill="none" stroke="#111" stroke-width="3" stroke-linecap="round"/>
                        <circle cx="37" cy="37" r="9" fill="#111" stroke="#f5f5f5" stroke-width="2"/>
                        <path d="M32 37h10" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                    <p>Keranjang saat ini kosong, Silahkan<br>berbelanja terlebih dahulu</p>
                </div>
            @endforelse
        </div>
    </div>

    @if ($item->isNotEmpty())
        <div class="kr-bar">
            <div class="kr-wrap">
                <a href="{{ route('checkout') }}" class="kr-checkout">CheckOut</a>
            </div>
        </div>
    @endif
</section>

<div class="mh" id="modal-hapus" role="dialog" aria-modal="true" aria-labelledby="mh-judul">
    <div class="mh-kartu">
        <button type="button" class="mh-tutup" data-tutup aria-label="Tutup">&times;</button>

        <div class="mh-ikon">
            <svg viewBox="0 0 24 24"><path d="M12 3.5L2.8 19.5h18.4L12 3.5z" stroke-linejoin="round"/><path d="M12 10v4.5M12 17.2v.1" stroke-linecap="round"/></svg>
        </div>

        <h2 id="mh-judul">Hapus Produk?</h2>
        <p class="mh-teks">Apakah anda yakin ingin menghapus produk ini?</p>

        <div class="mh-baris"><strong>Nama Produk</strong><span id="mh-nama"></span></div>
        <div class="mh-baris"><strong>Jenis</strong><span id="mh-jenis"></span></div>

        <div class="mh-info">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8v.1" stroke-linecap="round"/></svg>
            <span>Produk tidak akan ditampilkan kembali pada keranjang</span>
        </div>

        <form method="POST" id="mh-form" action="#" class="mh-aksi">
            @csrf
            @method('DELETE')
            <button type="button" class="mh-batal" data-tutup>Batal</button>
            <button type="submit" class="mh-hapus">Hapus</button>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.kr-jumlah').forEach((form) => {
        const input = form.querySelector('input[name="jumlah"]');
        const maks = parseInt(input.max, 10) || 1;
        const kirim = (n) => {
            input.value = Math.min(Math.max(n || 1, 1), maks);
            form.submit();
        };
        form.querySelectorAll('button[data-delta]').forEach((tombol) => {
            tombol.addEventListener('click', () => kirim(parseInt(input.value, 10) + parseInt(tombol.dataset.delta, 10)));
        });
        input.addEventListener('change', () => kirim(parseInt(input.value, 10)));
    });

    const modal = document.getElementById('modal-hapus');
    const tutup = () => modal.classList.remove('buka');

    document.querySelectorAll('[data-hapus]').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            document.getElementById('mh-nama').textContent = tombol.dataset.nama;
            document.getElementById('mh-jenis').textContent = tombol.dataset.jenis;
            document.getElementById('mh-form').action = tombol.dataset.aksi;
            modal.classList.add('buka');
        });
    });

    modal.querySelectorAll('[data-tutup]').forEach((el) => el.addEventListener('click', tutup));
    modal.addEventListener('click', (e) => { if (e.target === modal) tutup(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') tutup(); });
</script>
@endsection