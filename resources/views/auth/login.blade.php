@extends('layouts.app')

@section('title', 'Login - Kopi Gentala')
@section('kelas_body', 'auth')

@section('content')
<section class="au-latar">
    <div class="au-kartu">
        <div class="au-kepala">
            <h1>Login</h1>
            <a href="{{ route('beranda') }}" class="au-tutup" aria-label="Tutup">
                <svg viewBox="0 0 24 24"><path d="M5 5l14 14M19 5L5 19" stroke-width="3.2"/></svg>
            </a>
        </div>

        <form method="POST" action="{{ route('login') }}" class="au-form">
            @csrf

            @if ($errors->any())
                <div class="galat">{{ $errors->first() }}</div>
            @endif

            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" aria-label="Email" required autofocus>
            <input type="password" name="password" placeholder="Kata Sandi" aria-label="Kata Sandi" required>

            <button type="submit" class="au-lanjut" disabled>Selanjutnya</button>
        </form>

        <p class="au-alt">Tidak punya akun? Daftar <a href="{{ route('daftar') }}"><strong>Di sini</strong></a></p>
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