@extends('layouts.app')

@section('title', 'Daftar - Kopi Gentala')
@section('kelas_body', 'auth')

@section('content')
<section class="au-latar">
    <div class="au-kartu">
        <div class="au-kepala">
            <h1>Daftar</h1>
            <a href="{{ route('beranda') }}" class="au-tutup" aria-label="Tutup">
                <svg viewBox="0 0 24 24"><path d="M5 5l14 14M19 5L5 19" stroke-width="3.2"/></svg>
            </a>
        </div>

        <form method="POST" action="{{ route('daftar') }}" class="au-form">
            @csrf

            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Nama" aria-label="Nama" required autofocus>
            @error('nama_pelanggan') <small class="galat-kecil">{{ $message }}</small> @enderror

            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" aria-label="Email" required>
            @error('email') <small class="galat-kecil">{{ $message }}</small> @enderror

            <input type="password" name="password" placeholder="Kata Sandi" aria-label="Kata Sandi" required>
            @error('password') <small class="galat-kecil">{{ $message }}</small> @enderror

            <button type="submit" class="au-lanjut" disabled>Selanjutnya</button>
        </form>

        <p class="au-alt">Sudah punya akun? Login <a href="{{ route('login') }}"><strong>Di sini</strong></a></p>
    </div>
</section>

<script>
    document.querySelectorAll('.au-form').forEach((form) => {
        const tombol = form.querySelector('.au-lanjut');
        const bidang = Array.from(form.querySelectorAll('input[required]'));
        const cek = () => {
            const penuh = bidang.every((b) => b.value.trim() !== '');
            tombol.disabled = !penuh;
            tombol.classList.toggle('aktif', penuh);
        };
        bidang.forEach((b) => { b.addEventListener('input', cek); b.addEventListener('change', cek); });
        cek();
        window.addEventListener('load', () => setTimeout(cek, 300));
    });
</script>
@endsection