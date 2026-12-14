# 04_Technology

Pemilihan tumpukan teknologi pada proyek Kopi Gentala mengacu pada Architecture Decision Record (ADR) yang ditetapkan pada Gate 2 dan divalidasi kembali selama fase pembangunan aplikasi pada Gate 3. Seluruh komponen dipilih agar mendukung pola arsitektur Model-View-Controller (MVC), mudah dikelola oleh tim kecil (KN-10), serta tetap hemat biaya bagi UMKM (KN-11).


**Tabel 5.7 Tumpukan Teknologi (Tech Stack) Sistem Website Kopi Gentala**

| **Lapisan** | **Teknologi Dipilih** | **Versi** | **Alasan Memilih** | **Alternatif yang Ditolak** |
|---|---|---|---|---|
| Frontend & Template Engine | Laravel Blade, HTML5, CSS kustom (public/css/app.css), JavaScript, Google Fonts (Cormorant Garamond & Inter) | Blade bawaan Laravel 12 | Terintegrasi langsung dengan Laravel, mengikuti desain Figma tanpa memerlukan kompilasi aset kompleks sehingga ringan dan cepat dijalankan. | Twig, React / SPA terpisah |
| Backend & Framework | PHP & Laravel Framework (pola MVC, Eloquent ORM, dua guard autentikasi, Task Scheduler) | PHP 8.2 (8.2.12 lokal) & Laravel 12 | Mendukung pemisahan Model-View-Controller, middleware peran, validasi FormRequest, perlindungan CSRF/SQL injection bawaan, dan penjadwal tugas otomatis. | CodeIgniter |
| Basis Data | MySQL / MariaDB (Storage Engine InnoDB, utf8mb4_unicode_ci) | MariaDB 10.4.32 (lokal) / MySQL 8.x (target) | Mendukung relasi Foreign Key, transaksi atomik (DB::transaction & lockForUpdate), Stored Procedure, Database View, dan tersedia luas di shared hosting. | PostgreSQL |
| Hosting / Server | Hostinger Shared Hosting (paket Unlimited) untuk target produksi; XAMPP (Apache) untuk lokal & demo | Apache / LiteSpeed; XAMPP (phpMyAdmin 5.2.1) | Biaya promo terjangkau untuk UMKM, server dikelola penyedia, sudah mencakup sertifikat SSL dan backup harian otomatis. | Hostinger VPS KVM 1 (lebih mahal & butuh pengelolaan OS mandiri), Server fisik lokal |
| Kontrol Versi & Pengujian | Git, GitHub (kopi-gentala-baru), & PHPUnit | Git & PHPUnit 11 | Mendukung kolaborasi tiga lapis cabang (main, dev, feature/*), peninjauan kode via Pull Request, dan kesiapan pengujian otomatis. | GitLab |
| Layanan Pendukung Eksternal | Laravel Mail (SMTP), QRIS Statis + tautan wa.me, Google Maps embed, tautan cekresi.com | Integrasi tautan & SMTP standar | Memenuhi kebutuhan OTP MFA admin, konfirmasi pembayaran, lokasi toko, dan pelacakan resi tanpa biaya langganan API pihak ketiga. | Payment Gateway berbayar, Chatbot WA Business API, API ekspedisi berbayar |

Pertimbangan Khusus Pemilihan Hosting: Berdasarkan perbandingan pada fase perancangan, Hostinger Shared Hosting (Opsi A) dipilih menggantikan VPS (Opsi B) karena biaya operasional tahunan jauh lebih ringan dan tim tidak dibebani administrasi sistem operasi serta firewall. Opsi VPS dicadangkan pada roadmap pengembangan lanjutan apabila trafik meningkat atau syarat teknis Laravel di shared hosting tidak terpenuhi.


**Tabel 5.8 Status Pemenuhan Checklist Keamanan Infrastruktur dan Aplikasi**

| **No.** | **Butir Pemeriksaan Keamanan** | **Ref. KN** | **Status & Bukti Aktual (Gate 3)** |
|---|---|---|---|
| 1 | Kata sandi pengguna dan admin tersimpan dalam bentuk hash bcrypt, tidak ada plaintext. | KN-01 | Terpenuhi diverifikasi pada tabel pelanggan dan admin (Hash::make / 2y). |
| 2 | Login dibatasi (akun dikunci 15 menit setelah 5 kali gagal beruntun). | KN-01 | Terpenuhi sebagian berjalan penuh pada login pelanggan; kolom admin tersedia namun logika lockout admin belum diaktifkan (baru dibatasi 5 kali salah OTP). |
| 3 | MFA aktif untuk akun admin melalui kode OTP 6 digit. | KN-01 | Terpenuhi diimplementasikan pada AdminAuthController via SMTP (berlaku 5 menit). |
| 4 | Hak akses per peran berjalan (pelanggan tidak dapat mengakses fitur admin atau data pelanggan lain). | KN-01, KN-09 | Terpenuhi sebagian guard terpisah & isolasi data pelanggan berjalan (404); temuan Gate 2 pada rute /admin/pesanan tanpa middleware auth:admin menjadi butir perbaikan wajib sebelum rilis produksi. |
| 5 | File .env tidak masuk ke repositori GitHub dan APP_DEBUG=false pada mode rilis. | KN-01 | Terpenuhi di repo .env dikecualikan di .gitignore dan tersedia .env.example; APP_DEBUG=false siap diterapkan di staging/produksi. |
| 6 | Unggahan foto produk dibatasi jenis dan ukuran file. | KN-01 | Terpenuhi validasi berkas gambar maksimal 10 MB di AdminProdukController. |
| 7 | HTTPS aktif, sertifikat valid, HTTP dialihkan ke HTTPS, dan port database 3306 tertutup dari publik. | KN-01 | Menunggu aktivasi hosting rancangan port & SSL Hostinger siap; pada uji/demo lokal masih berjalan via HTTP localhost/LAN (opsi self-signed SSL disiapkan). |
| 8 | Backup otomatis harian (retensi 7 hari) dan uji restore maksimal 15 menit. | KN-07 | Terpenuhi di lokal teruji 7 Des 2026 (backup 1,267 dtk; restore 0,584 dtk; Task Scheduler 21.00 WIB). Skrip Cron Hostinger siap dijalankan saat hosting aktif. |
