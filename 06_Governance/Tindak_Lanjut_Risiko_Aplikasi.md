# Tindak Lanjut Risiko Teknis & Perbaikan Pra-Produksi (Bagian Programmer)

Dokumen ini merangkum daftar risiko teknis yang menjadi tanggung jawab **Programmer (`Akbar Nabil Fikri`)** sesuai **Register Risiko (Bab 7.3)** dan hasil **Tinjauan Kepatuhan Aplikasi (Bab 7.1)** sebelum sistem di-*deploy* ke lingkungan produksi.

---

## 1. Pemetaan Risiko Teknis Aplikasi (Bab 7.3)

| ID Risiko | Deskripsi Risiko | Skor (P × D) | Target Berkas / Komponen | Rencana Mitigasi Teknis |
|---|---|---:|---|---|
| **R-01** | Celah keamanan akses rute pesanan admin (`GET /admin/pesanan` dan `PUT /admin/pesanan/{id}/status`) yang belum terlindungi `middleware('auth:admin')` serta belum aktifnya *lockout* gagal *login* pada akun admin. | **20** (4 × 5) | `routes/admin.php`, `app/Http/Controllers/Admin/AdminAuthController.php` | Menambahkan grup `middleware('auth:admin')` pada seluruh rute pesanan di `routes/admin.php` serta mengimplementasikan pencatatan `failed_login_attempts` dan `locked_until` pada `AdminAuthController::login()`. |
| **R-02** | Ketidaksesuaian verifikasi pembayaran QRIS statis manual dan belum tersedianya aksi pembaruan kolom `status_pembayaran`, `waktu_bayar`, serta `referensi_transaksi` pada antarmuka admin. | **16** (4 × 4) | `app/Http/Controllers/Admin/AdminPesananController.php`, *view* pesanan admin | Menambahkan tombol/aksi verifikasi pembayaran pada halaman manajemen pesanan admin yang memperbarui tabel `pembayaran` (atau memanggil `sp_verifikasi_pembayaran`) secara transaksional. |
| **R-04** | Stok produk tertahan akibat belum tersinkronkannya penjadwal pembatalan otomatis 30 menit pada cabang rilis tertentu serta pembatalan manual admin yang belum mengembalikan stok. | **12** (3 × 4) | `routes/console.php`, `app/Console/Commands/BatalkanPesananKedaluwarsa.php`, `app/Services/PembatalanPesanan.php`, `AdminPesananController.php` | Memastikan cabang rilis final menyertakan `PR #16` (`commit 123abd8`), mengaktifkan *cron* `php artisan schedule:run` setiap menit di server produksi, dan memanggil `PembatalanPesanan` saat admin membatalkan pesanan secara manual. |
| **R-06** | Keterbatasan pengelolaan atribut non-stok produk pada panel admin (belum ada formulir ubah nama, harga, harga modal, atau deskripsi produk). | **9** (3 × 3) | `app/Http/Controllers/Admin/AdminProdukController.php`, *view* produk admin | Sementara menggunakan mekanisme nonaktif produk (`status_aktif=0`) dan tambah varian baru; menjadwalkan penambahan form edit detail produk pada iterasi pasca-MVP. |

---

## 2. Daftar Periksa Perbaikan Wajib Sebelum Go-Live (*Pre-Cutover Checklist*)

- [ ] **Keamanan Rute Admin:** Membungkus rute `GET /admin/pesanan` dan `PUT /admin/pesanan/{id}/status` di `routes/admin.php` dengan `middleware('auth:admin')`.
- [ ] **Penguncian Akun Admin:** Mengaktifkan *lockout* pada `AdminAuthController::login()` memanfaatkan kolom `failed_login_attempts` dan `locked_until` di tabel `admin`.
- [ ] **Verifikasi Pembayaran Admin:** Menambahkan aksi pembaruan `status_pembayaran` (`Sudah Dibayar`), `waktu_bayar`, dan `referensi_transaksi` pada `AdminPesananController`.
- [ ] **Pengembalian Stok Pembatalan Manual:** Menghubungkan aksi pembatalan status pesanan oleh admin di `AdminPesananController` dengan layanan `PembatalanPesanan` agar stok dikembalikan otomatis.
- [ ] **Sinkronisasi Penjadwal Produksi:** Memastikan *cron job* Laravel Scheduler (`pesanan:batalkan-kedaluwarsa`) berjalan setiap menit pada server produksi setelah *hosting* diaktifkan.
