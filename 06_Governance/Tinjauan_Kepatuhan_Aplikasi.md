# Tinjauan Kepatuhan Implementasi Aplikasi (Fase G)

- **Proyek:** Sistem Informasi Penjualan Kopi Gentala Berbasis Website
- **Peran:** Programmer (`Akbar Nabil Fikri` / `F1E124058`)
- **Repositori:** `https://github.com/akbarnabil1122/kopi-gentala-baru`
- **Rujukan Laporan:** Bab 7.1 (`Tabel 7.2`), Bab 4.2, Bab 5.2–5.3, dan Bab 1.4

## 1. Mekanisme Tata Kelola Konstruksi (Implementation Governance)

Selama tahap konstruksi prototipe MVP hingga pengujian akhir, kepatuhan implementasi kode sumber terhadap *Architecture Freeze* (Fase C) dijaga melalui tiga mekanisme:

1. **Alur Percabangan Git & Pull Request:** Pemisahan *branch* `feature/*` dan `dev` sebelum digabungkan ke *branch* stabil `main` melalui peninjauan *Pull Request* (36 *commit* oleh `akbarnabil1122`, termasuk `PR #2`, `PR #4`, `PR #15`, dan `PR #16`).
2. **Keterlacakan Komponen (`APP-01` s.d. `APP-10`):** Penelusuran langsung seluruh *controller*, *service*, *command*, dan *view* terhadap kebutuhan fungsional (`FR-01` s.d. `FR-17`) serta 72 pelaksanaan skenario UAT (Bab 6.4).
3. **Audit Kode Sumber Aktual:** Verifikasi berkas rute (`routes/web.php`, `routes/admin.php`, `routes/console.php`), validasi (`RegistrasiRequest`), dan *controller* Laravel 12.

---

## 2. Matriks Tinjauan Kepatuhan Aplikasi (`Tabel 7.2`)

| Aspek yang Ditinjau | Sesuai Rancangan? | Penyimpangan / Temuan Aktual | Tindakan / Tindak Lanjut |
|---|---|---|---|
| **Arsitektur MVC, 8 Model Eloquent, dan Pemisahan Guard Autentikasi (`pelanggan` & `admin`)** | **Ya** | Tidak ada penyimpangan fungsional. Penamaan struktur kode disesuaikan dari draf awal Gate 2 dengan menerapkan *guard* `auth:pelanggan` dan `auth:admin`, `AkunController`, serta properti `$table` dan `$primaryKey` eksplisit pada seluruh model. | Diterima dan diselaraskan dengan dokumentasi Arsitektur Aplikasi (Bab 4.2) serta implementasi entitas basis data (`Tabel 7.1`). |
| **Alur Keranjang, Checkout Transaksional, dan Pembatalan Otomatis (`APP-03`, `APP-04`, `APP-05`)** | **Sebagian** | Proses *checkout* sudah atomik menggunakan `DB::transaction()` dan `lockForUpdate()` stok. Layanan `PembatalanPesanan` dan penjadwal `BatalkanPesananKedaluwarsa` (batas bayar 30 menit) tersedia pada arsip kode terbaru (`commit 123abd8` / `PR #16`), namun perlu sinkronisasi cabang rilis akhir. Pembatalan pesanan secara manual oleh admin belum mengembalikan stok otomatis. | Diterima untuk mekanisme *checkout* dan penjadwal otomatis; sinkronisasi cabang rilis akhir serta penambahan pengembalian stok pada pembatalan manual di `AdminPesananController` masuk daftar perbaikan pra-produksi. |
| **Formulir Registrasi Pelanggan & Penguncian Akun Gagal Login (`RegistrasiRequest`, `AuthController`)** | **Sebagian** | Rancangan awal mencantumkan nomor telepon dan alamat saat registrasi, sedangkan implementasi terbaru mengikuti desain Figma (`commit 6e3b94c` / `PR #15`) sehingga hanya mewajibkan `nama_pelanggan`, `email`, dan `password`. Penguncian 5 kali gagal *login* sudah aktif di sisi pelanggan. | Diterima sebagai penyesuaian antarmuka MVP (nomor telepon dan alamat dilengkapi saat proses *checkout* pertama kali). |
| **Metode Pembayaran QRIS Statis & Verifikasi Pembayaran (`CheckoutController`, `PembayaranController`, `AdminPesananController`)** | **Sebagian** | *Payment gateway* otomatis dan Transfer Bank belum aktif (menggunakan QRIS statis + konfirmasi WhatsApp). `AdminPesananController` baru memperbarui tabel `pesanan` dan `pengiriman`, belum menyediakan aksi UI untuk memperbarui kolom `status_pembayaran`, `waktu_bayar`, `referensi_transaksi`, atau memanggil `sp_verifikasi_pembayaran`. | Penggunaan QRIS statis diterima sebagai keputusan mitra (`ADR-03`); penambahan tombol/aksi verifikasi pembayaran pada halaman Pesanan Admin menjadi prioritas perbaikan pra-produksi (`FR-13`). |
| **Pengelolaan Informasi Produk pada Panel Admin (`AdminProdukController::update`)** | **Sebagian** | Panel produk admin (`APP-09`) saat ini mendukung tambah produk, pembaruan stok, ekspor CSV, dan nonaktifkan produk (`status_aktif=0`), namun belum menyediakan formulir ubah detail produk (nama, harga, harga modal, deskripsi). | Diperbaiki pada iterasi lanjutan melalui penambahan fitur edit detail produk tanpa mengubah skema tabel `produk`. |
| **Proteksi Rute Manajemen Pesanan & Lockout Login Admin (`routes/admin.php`, `AdminAuthController`)** | **Tidak** | 1) Rute `GET /admin/pesanan` dan `PUT /admin/pesanan/{id}/status` pada `routes/admin.php` belum dilindungi `middleware('auth:admin')`. 2) `AdminAuthController::login()` belum menerapkan penguncian akun menggunakan kolom `failed_login_attempts` dan `locked_until` pada tabel `admin` (baru membatasi percobaan OTP MFA berbasis *session*). | **Wajib diperbaiki sebelum deployment ke lingkungan produksi** dengan menambahkan `middleware('auth:admin')` pada kedua rute pesanan serta mengaktifkan mekanisme *lockout* login admin pada `AdminAuthController`. |
