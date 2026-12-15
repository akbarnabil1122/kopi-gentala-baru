# Panduan Live Demo Aplikasi MVP & Poin Teknis (Demo Day P16)

- **Proyek:** Sistem Informasi Penjualan Kopi Gentala Berbasis Website
- **Peran:** Programmer (`Akbar Nabil Fikri` / `F1E124058`)
- **Tujuan:** Memandu demonstrasi langsung fungsionalitas utama Website Kopi Gentala di hadapan dosen pengampu dan mitra.

---

## 1. Persiapan Sebelum Demo (*Pre-Demo Checklist*)

1. Pastikan server lokal aktif (`php artisan serve`) dan aset *frontend* sudah ter-*build* (`npm run build`).
2. Pastikan basis data sudah terisi data awal (`php artisan migrate --seed` dari `AdminSeeder` dan `ProdukSeeder`).
3. Siapkan dua tab/profil browser terpisah (Pelanggan dan Administrator) agar *guard* `auth:pelanggan` dan `auth:admin` dapat didemonstrasikan secara berdampingan.
4. Buka berkas `storage/logs/laravel.log` untuk menampilkan kode OTP MFA Administrator secara langsung (karena pada lingkungan lokal `MAIL_MAILER=log`).

---

## 2. Alur Demonstrasi Aplikasi (5–7 Menit)

### A. Sisi Pelanggan (`APP-01` s.d. `APP-06`)
1. **Beranda & Lokasi (`/`):** Tampilkan halaman beranda sesuai desain Figma beserta sematan peta lokasi toko (Google Maps).
2. **Katalog & Detail Produk (`/produk`, `/produk/{produk}`):** Pilih varian Kopi Gentala, tunjukkan informasi harga, stok aktual, dan deskripsi produk.
3. **Registrasi Ringkas / Login (`/daftar`, `/login`):** Tunjukkan formulir pendaftaran ringkas (`nama_pelanggan`, `email`, `password`).
4. **Keranjang & Checkout Transaksional (`/keranjang`, `/checkout`):** Tambahkan produk ke keranjang, isi alamat pengiriman, perlihatkan perhitungan otomatis ongkos kirim (`Rp30.000` dari `config/kopigentala.php`), lalu buat pesanan.
5. **Pembayaran QRIS Statis (`/pembayaran/{pesanan}`):** Tunjukkan kode QRIS statis, batas waktu pembayaran 30 menit, serta tautan konfirmasi ke WhatsApp mitra.
6. **Akun Saya (`/akun`):** Tunjukkan riwayat status pesanan yang tercatat di akun pelanggan.

### B. Sisi Administrator (`APP-07` s.d. `APP-10`)
1. **Login Admin & Verifikasi MFA OTP (`/admin/login`, `/admin/verifikasi-mfa`):** Masukkan kredensial admin, ambil kode OTP 6 digit dari `storage/logs/laravel.log`, lalu verifikasi.
2. **Dashboard (`/admin/dashboard`):** Tampilkan ringkasan metrik penjualan dan status pesanan.
3. **Manajemen Produk (`/admin/produk`):** Tunjukkan daftar produk, pembaruan stok, serta fitur ekspor data ke CSV.
4. **Manajemen Pesanan (`/admin/pesanan`):** Perbarui status pesanan dan masukkan informasi pengiriman (`ekspedisi` dan `no_resi`).

---

## 3. Poin Penjelasan Teknis untuk Sesi Tanya Jawab

- **Keamanan & Pemisahan Sesi:** Aplikasi memisahkan autentikasi menggunakan dua *guard* (`auth:pelanggan` dan `auth:admin`) serta menyimpan *session* di basis data (`SESSION_DRIVER=database`).
- **Keandalan Transaksi Stok:** Proses *checkout* dibungkus dalam `DB::transaction()` dengan `lockForUpdate()` untuk mencegah *race condition* dan stok negatif saat transaksi bersamaan.
- **Otomatisasi Pembatalan Pesanan:** Pesanan yang belum dibayar melewati `batas_bayar_menit` (`30` menit) ditangani oleh perintah terjadwal `BatalkanPesananKedaluwarsa` dan layanan `PembatalanPesanan` untuk mengembalikan stok secara otomatis.
- **Transparansi Tindak Lanjut Pra-Produksi (Bab 7.1):** Penambahan `middleware('auth:admin')` pada rute pesanan admin di `routes/admin.php`, aktivasi *lockout* pada `AdminAuthController`, serta tombol aksi pembaruan tabel `pembayaran` pada `AdminPesananController` telah dicatat sebagai prioritas perbaikan sebelum rilis produksi.
