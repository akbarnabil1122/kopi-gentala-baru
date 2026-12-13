# 00_Vision

ID
Nama prinsip
Pernyataan
Alasan
Implikasi
P-01
Data Terintegrasi sebagai Aset Bersama
Seluruh modul pelanggan dan administrator menggunakan satu basis data relasional terpusat sebagai sumber kebenaran tunggal.
Pencatatan manual di buku dan percakapan pesan sebelumnya menyebabkan data produk, stok, dan transaksi tersebar serta rentan selisih.
Rancangan basis data menerapkan normalisasi 1NF–3NF dalam 8 tabel inti (InnoDB) dengan relasi kunci asing dan snapshot harga pada detail_pesanan.
P-02
Kesesuaian Skala UMKM (Fit-for-Purpose MVP)
Solusi arsitektur dan pemilihan teknologi harus selaras dengan skala operasional kecil, biaya efisien, dan kemudahan penggunaan tanpa keahlian teknis khusus.
Kopi Gentala dikelola oleh 2 orang dengan anggaran operasional awal yang terbatas dan belum membutuhkan integrasi berbayar yang kompleks.
Prioritas MVP difokuskan pada fitur Must Have menggunakan QRIS statis tanpa payment gateway, antarmuka responsif, dan opsi Shared Hosting terkelola.
P-03
Keamanan Berbasis Peran dan Privasi Data
Hak akses antarpengguna dipisahkan secara tegas serta data pribadi dan kredensial dilindungi dari akses tidak sah.
Website memproses data akun, alamat pengiriman, serta transaksi yang dilindungi UU PDP No. 27 Tahun 2022.
Sistem memisahkan guard sesi pelanggan dan admin, menerapkan hash kata sandi (bcrypt), token CSRF, penguncian login pelanggan 5 kali gagal, dan MFA kode OTP admin.
P-04
Integritas Transaksi dan Ketahanan Pemulihan
Setiap perubahan data transaksi harus berjalan secara atomik dan seluruh aset data harus memiliki mekanisme cadangan serta pemulihan teruji.
Kegagalan di tengah proses checkout atau kerusakan perangkat berisiko merusak akurasi stok dan catatan penjualan mitra.
Penyimpanan pesanan, pengurangan stok, pembayaran, dan pengiriman dibungkus dalam transaksi basis data (DB::transaction + lockForUpdate), disertai backup harian terotomasi.
P-05
Keteraturan Pengembangan dengan MVC dan Kontrol Versi
Pembangunan aplikasi mengikuti pola Model-View-Controller (MVC) serta pengelolaan perubahan kode terstruktur melalui repositori Git bersama.
Pembagian kerja tim pengembang beranggotakan 6 orang menuntut pemisahan tanggung jawab kode dan jejak perubahan yang rapi.
Aplikasi dibangun menggunakan Laravel 12 MVC, migrasi skema terkontrol, serta alur branching Git (main, dev, feature/*) dengan ulasan Pull Request.


