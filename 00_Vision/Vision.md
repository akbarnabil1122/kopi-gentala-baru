# VISION v1.0
## Sistem Informasi Penjualan Kopi Gentala Berbasis Website

**Organisasi Mitra:** UMKM Kopi Gentala  
**Pemilik/Sponsor:** Masrizhandi Gemala Sakti  
**Tim Pengembang:** Gen T  
**Kerangka Kerja:** TOGAF Architecture Development Method (ADM)

---

## 1. Pernyataan Visi

> Mewujudkan ekosistem penjualan digital Kopi Gentala yang terintegrasi melalui platform web responsif dan basis data terpusat untuk meningkatkan efisiensi operasional, mengoptimalkan pengelolaan transaksi dan persediaan, serta memperluas akses pelanggan terhadap produk dan layanan secara digital.

Visi ini diarahkan untuk menyediakan kanal penjualan mandiri bagi pelanggan sekaligus menyatukan pengelolaan produk, stok, pesanan, pembayaran, dan pengiriman dalam satu sistem. Informasi operasional yang tersimpan secara terpusat diharapkan dapat membantu pemilik dan staf mengambil keputusan berdasarkan data yang lebih terstruktur.

## 2. Masalah

Berdasarkan kondisi awal yang dijelaskan dalam laporan akhir, proses pemasaran dan penjualan Kopi Gentala belum didukung oleh website resmi dan sistem informasi yang terintegrasi. Promosi terutama mengandalkan Instagram, sedangkan pemesanan daring sebelumnya memanfaatkan kanal pihak ketiga dan percakapan pesan.

Permasalahan utama yang menjadi dasar pengembangan sistem adalah:

1. **Informasi produk belum terpusat.** Pelanggan belum memiliki kanal resmi yang menyajikan profil usaha, varian kopi, harga, berat kemasan, dan informasi produk secara terstruktur.
2. **Pencatatan pesanan dan stok masih tersebar.** Informasi transaksi dan persediaan dicatat melalui buku fisik serta percakapan WhatsApp sehingga berisiko menimbulkan ketidaksesuaian data.
3. **Rekapitulasi penjualan belum otomatis.** Penghitungan omzet, jumlah produk terjual, dan estimasi keuntungan bulanan masih dilakukan secara manual dan berisiko menghasilkan selisih.
4. **Pelanggan belum dapat memantau pesanan secara mandiri.** Informasi status pesanan dan nomor resi belum tersedia dalam satu kanal digital yang dapat diakses pelanggan.
5. **Belum tersedia mekanisme pencadangan dan pemulihan terjadwal yang teruji.** Kondisi awal belum memiliki prosedur backup digital terjadwal dan pemulihan basis data yang terdokumentasi.

## 3. Nilai yang Ditawarkan

Website Kopi Gentala menawarkan nilai bagi dua kelompok pengguna utama.

### Bagi Pelanggan

- Mengakses profil usaha, katalog, detail produk, harga, dan berat kemasan melalui website.
- Memilih produk dan mengelola keranjang belanja secara mandiri.
- Melakukan checkout dengan pilihan pengiriman Antar Langsung atau Ekspedisi.
- Melakukan pembayaran menggunakan QRIS statis dan mengirim konfirmasi melalui WhatsApp.
- Melihat pesanan berjalan, riwayat transaksi, serta tautan pelacakan nomor resi.

### Bagi Pemilik dan Staf Operasional

- Mengelola data produk dan persediaan melalui panel administrator.
- Memantau pesanan masuk, memperbarui status pesanan, serta memasukkan informasi ekspedisi dan nomor resi.
- Melihat ringkasan penjualan bulanan, jumlah produk terjual, dan estimasi keuntungan melalui dashboard.
- Mengurangi ketergantungan pada pencatatan manual dengan penyimpanan data terpusat.
- Memiliki rancangan pencadangan dan pemulihan basis data untuk mendukung ketahanan data operasional.

## 4. Lingkup MVP

MVP berfokus pada proses penjualan produk kopi bubuk dan biji kopi sangrai Kopi Gentala. Sistem dikembangkan sebagai website menggunakan Laravel 12 dan basis data MySQL/MariaDB.

| Area | Fitur dalam MVP |
|---|---|
| Autentikasi Pelanggan | Registrasi, login, logout, dan penguncian akun sementara setelah lima kali gagal login. |
| Beranda dan Katalog | Profil usaha, informasi produk, katalog, detail produk, serta peta Google Maps. |
| Keranjang Belanja | Menambahkan produk, mengubah jumlah dengan validasi stok, dan menghapus item dengan konfirmasi. |
| Checkout | Pengisian alamat pengiriman, pilihan Antar Langsung atau Ekspedisi, perhitungan ongkos kirim sesuai konfigurasi, dan pengurangan stok secara transaksional. |
| Pembayaran | QRIS statis, hitung mundur pembayaran, tautan konfirmasi WhatsApp, dan verifikasi pembayaran secara manual oleh admin. |
| Akun Pelanggan | Daftar pesanan berjalan, riwayat pesanan, dan tautan pelacakan resi melalui CekResi.com. |
| Autentikasi Administrator | Login admin dengan Multi-Factor Authentication (MFA) menggunakan OTP enam digit melalui email. |
| Dashboard Admin | Informasi pesanan masuk, penjualan bulanan, produk terjual, estimasi profit, jumlah pelanggan, dan pesanan terbaru. |
| Manajemen Produk dan Stok | Menambah produk, menambah atau mengurangi stok, menonaktifkan atau menghapus produk, serta mengekspor laporan stok CSV. |
| Manajemen Pesanan dan Pengiriman | Pencarian dan filter pesanan, pembaruan status pesanan, serta pengisian ekspedisi dan nomor resi. |

### Batasan MVP

Fitur berikut tidak termasuk dalam lingkup MVP yang disepakati:

- Integrasi payment gateway otomatis.
- Aktivasi pembayaran Transfer Bank.
- Chatbot WhatsApp otomatis dan program loyalitas pelanggan.
- Pengubahan nama, harga, dan deskripsi produk secara langsung melalui panel admin.
- Penghitungan ongkos kirim otomatis berbasis berat dan API kurir.
- Deployment ke server produksi pada tahap eksekusi Gate 3; aktivasi hosting masih menunggu pengadaan oleh mitra.

**Catatan Implementasi:**

Laporan akhir membedakan fitur yang selesai dan fitur yang baru terpenuhi sebagian. Beberapa keterbatasan implementasi juga dicatat, termasuk sinkronisasi status pembayaran dan kebutuhan penutupan celah keamanan sebelum peluncuran produksi. Karena itu, daftar lingkup di atas menjelaskan cakupan MVP yang dirancang, bukan pernyataan bahwa seluruh fungsi telah siap digunakan di lingkungan produksi.

## 5. Lima KPI

Lima KPI berikut dirangkum dari tujuan proyek dan indikator keberhasilan pada Tabel 1.1 laporan akhir.

| ID | KPI | Kondisi Awal | Target Keberhasilan |
|---|---|---|---|
| KPI-1 | Integrasi data produk, pelanggan, pesanan, pembayaran, dan pengiriman dalam basis data terpusat. | Pencatatan manual tersebar pada buku catatan dan percakapan WhatsApp; belum terintegrasi dalam basis data aplikasi. | 100% pesanan valid dari checkout tersimpan lengkap pada tabel transaksi terkait tanpa kehilangan atau duplikasi data. |
| KPI-2 | Kecepatan proses pemesanan pelanggan. | Belum tersedia checkout mandiri melalui website; pemesanan bergantung pada balasan manual pengelola. | Waktu dari pemilihan produk hingga halaman pembayaran QRIS tampil maksimal 5 menit per transaksi. |
| KPI-3 | Akurasi rekapitulasi penjualan, jumlah produk terjual, dan estimasi keuntungan bulanan. | Rekapitulasi penjualan dan laba dilakukan manual serta berisiko selisih. | 100% angka penjualan, produk terjual, dan profit pada dashboard sesuai dengan basis data. |
| KPI-4 | Kelayakan antarmuka dan kemandirian pengguna dalam menyelesaikan tugas UAT. | Belum tersedia website resmi dan sistem belum diuji langsung oleh pengguna. | Seluruh skenario UAT pada kelompok admin (8 responden) dan pelanggan (8 responden) lulus sesuai kriteria penerimaan tanpa hambatan kritis. |
| KPI-5 | Ketahanan data melalui pencadangan terjadwal dan pemulihan basis data. | Belum tersedia mekanisme pencadangan digital terjadwal dan prosedur pemulihan yang teruji. | Backup otomatis harian dengan retensi 7 hari dan Recovery Time Objective (RTO) maksimal 15 menit. |

**Catatan Pengukuran:**

Hasil evaluasi laporan akhir menunjukkan bahwa capaian KPI perlu dibaca berdasarkan bukti dan batasan pengujian. Sebagian hasil masih berada pada lingkungan lokal atau simulasi.

Contohnya, alur checkout pelanggan pada simulasi UAT tercatat 52–92 detik, sedangkan pengujian pemulihan basis data tercatat 0,584 detik. Angka tersebut bukan klaim kinerja operasional pada server produksi.

## 6. Pemangku Kepentingan

| Pemangku Kepentingan | Kepentingan Utama | Peran dalam Proyek |
|---|---|---|
| Pemilik Kopi Gentala / Sponsor — Masrizhandi Gemala Sakti | Peningkatan jangkauan pemasaran mandiri, pencatatan omzet dan keuntungan, persetujuan lingkup MVP, serta biaya operasional yang terjangkau. | Menetapkan kebutuhan bisnis, menyetujui ruang lingkup MVP, memberi konfirmasi, dan memvalidasi hasil sistem. |
| Staf Operasional / Admin Harian Kopi Gentala | Kemudahan penggunaan dashboard, pembaruan stok, verifikasi pembayaran QRIS melalui WhatsApp, pengelolaan status pesanan, dan input nomor resi. | Mengoperasikan fitur administrasi harian dan memberikan masukan melalui pengujian serta UAT. |
| Pelanggan Kopi Gentala | Informasi produk yang jelas, proses checkout yang mudah dan cepat, pembayaran, serta informasi status pesanan dan pelacakan pengiriman. | Pengguna sisi pelanggan dan responden UAT untuk memvalidasi alur belanja. |
| Tim Pengembang Gen T | Kesesuaian solusi dengan kebutuhan mitra, keterlacakan kebutuhan, kualitas implementasi, dan penyelesaian artefak proyek. | Merancang arsitektur, mengembangkan MVP, melakukan pengujian, mendokumentasikan, dan mendampingi proses validasi. |
| Dosen Pengampu — Muh. Subhan, S.ST., M.T. | Kepatuhan terhadap metodologi TOGAF ADM, mutu laporan, keterlacakan artefak, serta bukti implementasi dan validasi. | Memberikan pembinaan akademik dan mengevaluasi proses serta luaran proyek. |
| Penyedia Layanan Eksternal — Kurir, CekResi.com, WhatsApp, dan Hostinger | Ketersediaan layanan pendukung, tautan konfirmasi, pelacakan resi, hosting, dan SSL. | Menyediakan layanan eksternal yang digunakan atau direncanakan untuk mendukung proses penjualan dan operasional sistem. |

---

**Acuan Dokumen:** Laporan Akhir Kelompok — Perancangan dan Pengembangan Sistem Informasi Penjualan Kopi Gentala Berbasis Website Menggunakan Kerangka Kerja TOGAF ADM, khususnya Bab 1 (Subbab 1.1–1.4 dan Tabel 1.1), Bab 2 (Subbab 2.1–2.2 dan Tabel 2.1), Bab 5 (Tabel 5.7), serta Bab 8 (Subbab 8.1).
