# Kopi Gentala

Aplikasi berbasis web untuk mendukung pengelolaan dan penjualan produk Kopi Gentala.

## Teknologi yang Digunakan

- Laravel
- PHP
- MySQL
- HTML, CSS, JavaScript
- Bootstrap

## Persyaratan Sistem

Pastikan perangkat sudah memiliki:
- PHP sesuai versi yang dibutuhkan project
- Composer
- MySQL
- Node.js dan NPM
- Git

## Cara Instalasi

### 1. Clone Repository

```bash
git clone URL_REPOSITORY_GITHUB
```

Masuk ke folder project:

```bash
cd kopi-gentala
```

### 2. Install Dependency

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Windows CMD:

```cmd
copy .env.example .env
```

Kemudian sesuaikan konfigurasi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kopi_gentala
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama `kopi_gentala` melalui phpMyAdmin atau MySQL.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Migrasi Database

```bash
php artisan migrate --seed
```

Perintah ini membuat tabel database dan menjalankan data awal yang telah disediakan oleh Seeder.

### 6. Build Frontend

```bash
npm run build
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser:

http://127.0.0.1:8000

## Catatan

- Pastikan MySQL sudah aktif sebelum menjalankan aplikasi.
- Jangan mengunggah file `.env` ke repository.
- Pastikan seluruh migration dan seeder tersedia sebelum menjalankan migrasi.

<!-- KONTRIBUSI-AKBAR:BEGIN -->
## Riwayat Kontribusi Programmer (Akbar Nabil Fikri)

Daftar berikut dibuat dari riwayat Git (`git log`) untuk akun `akbarnabil1122` dan diperbarui pada 2026-12-13. Total: **23 commit** dan **17 Pull Request**.

### Daftar Commit

| No | Hash | Tanggal | Pesan commit |
| --- | --- | --- | --- |
| 1 | `3e3e89d` | 2026-11-22 | first commit |
| 2 | `2bf90da` | 2026-11-22 | feat: tambah migration dan model sesuai kamus data terbaru |
| 3 | `58be0c0` | 2026-11-22 | feat: tambah layout pelanggan, halaman beranda, dan konfigurasi kontak |
| 4 | `0798d6e` | 2026-11-22 | feat: autentikasi pelanggan (registrasi, login, logout, penguncian akun) |
| 5 | `0055474` | 2026-11-22 | fix: ubah data produk menjadi 2 produk dan sesuaikan tampilan beranda |
| 6 | `6fd4dd1` | 2026-11-22 | feat: katalog dan detail produk (US-02) |
| 7 | `6edce77` | 2026-11-22 | feat: keranjang belanja (US-03: tambah, ubah jumlah, hapus, total) |
| 8 | `833a35b` | 2026-11-22 | feat: checkout dan pembayaran QRIS (US-03, US-04) |
| 9 | `00584b8` | 2026-11-22 | feat: halaman Akun Saya dan riwayat pesanan (US-08), zona waktu Asia/Jakarta |
| 10 | `6eeda60` | 2026-11-30 | update env |
| 11 | `8105c0c` | 2026-12-01 | feat: navbar, footer, dan aset sesuai desain Figma |
| 12 | `565c9bf` | 2026-12-01 | feat: halaman Beranda sesuai desain Figma |
| 13 | `36143a3` | 2026-12-03 | feat: halaman Produk dan Detail Produk sesuai desain Figma |
| 14 | `0920c05` | 2026-12-03 | feat: halaman Keranjang sesuai desain Figma |
| 15 | `dbcd6ae` | 2026-12-03 | feat: halaman Checkout sesuai desain Figma |
| 16 | `268418f` | 2026-12-03 | feat: halaman Akun Saya sesuai desain Figma |
| 17 | `6e3b94c` | 2026-12-03 | feat: halaman Login dan Daftar sesuai desain Figma |
| 18 | `123abd8` | 2026-12-03 | feat: peta Google Maps pada alamat dan pembatalan otomatis pesanan tidak dibayar 30 menit |
| 19 | `4e1e125` | 2026-12-05 | chore: hapus folder kopi-gentala-baru-main yang tidak sengaja ter-commit |
| 20 | `bcee5a3` | 2026-12-13 | Add author name to README.md |
| 21 | `81f0ed0` | 2026-12-13 | docs: tambah riwayat kontribusi programmer pada README |
| 22 | `f375542` | 2026-12-13 | docs: tambah riwayat kontribusi programmer |
| 23 | `297b917` | 2026-12-13 | docs: tambah riwayat kontribusi programmer |

### Daftar Pull Request

| Pull Request | Branch asal | Tanggal digabung |
| --- | --- | --- |
| #1 | `dev` | 2026-11-22 |
| #2 | `feature/us01-autentikasi` | 2026-11-22 |
| #3 | `dev` | 2026-11-22 |
| #4 | `feature/us02-katalog-produk` | 2026-11-22 |
| #5 | `dev` | 2026-11-22 |
| #6 | `feature/us03-us04-checkout-pembayaran` | 2026-11-22 |
| #7 | `feature/us08-akun-riwayat` | 2026-11-22 |
| #8 | `master` | 2026-11-30 |
| #9 | `dev` | 2026-12-01 |
| #10 | `feature/desain-figma-beranda` | 2026-12-01 |
| #11 | `dev` | 2026-12-03 |
| #12 | `feature/desain-figma-keranjang` | 2026-12-03 |
| #13 | `feature/desain-figma-checkout` | 2026-12-03 |
| #14 | `feature/desain-figma-akun` | 2026-12-03 |
| #15 | `dev` | 2026-12-03 |
| #16 | `feature/peta-dan-batas-pembayaran` | 2026-12-03 |
| #17 | `dev` | 2026-12-05 |

> Catatan: sebagian commit di atas tercatat dengan alamat email penulis yang salah ketik, sehingga tidak tampil
> pada grafik Contributors GitHub. Daftar ini disusun dari riwayat Git sebagai bukti kontribusi.
<!-- KONTRIBUSI-AKBAR:END -->
