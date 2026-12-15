# Dokumentasi Source Code Website Kopi Gentala

- **Peran:** Programmer (`Akbar Nabil Fikri` / `F1E124058`)
- **Repositori:** `https://github.com/akbarnabil1122/kopi-gentala-baru`
- **Rujukan Laporan:** Bab 4.2 (Arsitektur Aplikasi) dan Bab 5.2 (Implementasi Prototipe MVP)

---

## 1. Tumpukan Teknologi (*Tech Stack*)

Berdasarkan `composer.json`, `package.json`, dan `.env.example`:

- **Backend:** PHP `^8.2`, Laravel Framework `^12.0`
- **Frontend & Asset Bundler:** Blade Templates, Tailwind CSS `^4.0.0` (`@tailwindcss/vite`), Vite `^7.0.7`
- **Basis Data:** SQLite (`DB_CONNECTION=sqlite` sebagai *default* pada `.env.example`) atau MySQL/MariaDB (pada lingkungan XAMPP lokal)
- **Session, Cache, & Mail (Pengembangan):** `SESSION_DRIVER=database`, `CACHE_STORE=database`, `MAIL_MAILER=log`
- **Pengujian:** PHPUnit `^11.5.50`

---

## 2. Peta Komponen Kode Sumber

| Lapisan | Direktori / Berkas | Komponen Utama |
|---|---|---|
| **Rute** | `routes/web.php` | Beranda (`/`), katalog (`/produk`, `/produk/{produk}`), autentikasi pelanggan (`/daftar`, `/login`, `/logout`), `/akun`, `/keranjang*`, `/checkout`, `/pembayaran/{pesanan}` |
| **Rute Admin** | `routes/admin.php` | `/admin/login`, `/admin/verifikasi-mfa`, `/admin/dashboard`, `/admin/produk*`, `/admin/pesanan*`, `/admin/logout` |
| **Penjadwal** | `routes/console.php` | Menjalankan `pesanan:batalkan-kedaluwarsa` setiap menit (`everyMinute()->withoutOverlapping()`) |
| **Controller Pelanggan** | `app/Http/Controllers/` | `AuthController`, `KatalogController`, `KeranjangController`, `CheckoutController`, `PembayaranController`, `AkunController` |
| **Controller Admin** | `app/Http/Controllers/Admin/` | `AdminAuthController`, `AdminDashboardController`, `AdminProdukController`, `AdminPesananController` |
| **Validasi Request** | `app/Http/Requests/` | `RegistrasiRequest` (validasi `nama_pelanggan`, `email`, `password`) |
| **Layanan & Command** | `app/Services/`, `app/Console/Commands/` | `PembatalanPesanan.php` (pengembalian stok otomatis), `BatalkanPesananKedaluwarsa.php` |
| **Model Eloquent** | `app/Models/` | `Admin`, `Pelanggan`, `Produk`, `Keranjang`, `Pesanan`, `DetailPesanan`, `Pembayaran`, `Pengiriman` |
| **Konfigurasi** | `config/kopigentala.php`, `config/auth.php` | `ongkir_ekspedisi` (`30000`), `batas_bayar_menit` (`30`), *guard* terpisah `pelanggan` & `admin` |
| **Migrasi & Seeder** | `database/migrations/`, `database/seeders/` | 10 berkas migrasi (8 entitas domain + `sessions`, `cache`, `cache_locks`), `AdminSeeder`, `ProdukSeeder` |

---

## 3. Panduan Menjalankan di Lingkungan Lokal

```bash
# 1. Instal dependensi PHP dan Node.js
composer install
npm install

# 2. Siapkan konfigurasi environment
cp .env.example .env
php artisan key:generate

# 3. Jalankan migrasi dan pengisian data awal
php artisan migrate --seed

# 4. Build aset frontend (atau gunakan npm run dev saat pengembangan)
npm run build

# 5. Jalankan server lokal Laravel
php artisan serve
```

Untuk menguji pembatalan otomatis pesanan yang melewati batas waktu bayar 30 menit di lokal, jalankan *scheduler worker* pada terminal terpisah:

```bash
php artisan schedule:work
```
