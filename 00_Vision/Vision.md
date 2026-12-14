# VISION v1.0
## Sistem Informasi Penjualan Kopi Gentala

## 1. Pernyataan Visi

Mewujudkan ekosistem penjualan digital Kopi Gentala yang terintegrasi melalui platform web responsif dan basis data terpusat untuk meningkatkan efisiensi operasional, mengoptimalkan pengelolaan transaksi dan persediaan, serta memperluas akses pelanggan terhadap produk dan layanan secara digital.

Visi ini berfokus pada dua kebutuhan utama, yaitu memberikan kemudahan bagi pelanggan dalam memperoleh informasi produk dan melakukan pemesanan secara digital, serta membantu pemilik dan staf operasional dalam mengelola transaksi, persediaan, dan informasi penjualan secara terintegrasi.

## 2. Masalah

Berdasarkan hasil identifikasi kondisi bisnis Kopi Gentala, terdapat beberapa permasalahan yang menjadi dasar pengembangan sistem:

1. **Informasi produk belum terpusat.** Promosi masih bergantung pada media sosial dan kanal pihak ketiga sehingga pelanggan belum memiliki website resmi untuk memperoleh informasi produk secara lengkap.
2. **Proses pemesanan masih manual.** Pelanggan melakukan pemesanan melalui komunikasi langsung dengan pengelola sehingga proses transaksi bergantung pada respons manual.
3. **Pencatatan transaksi dan stok belum terintegrasi.** Data pesanan dan persediaan masih tersebar pada buku catatan dan percakapan WhatsApp.
4. **Rekapitulasi penjualan belum otomatis.** Perhitungan omzet, jumlah produk terjual, dan estimasi keuntungan masih dilakukan secara manual sehingga berisiko menimbulkan keterlambatan dan ketidaksesuaian data.
5. **Pemantauan pesanan belum terpusat.** Pelanggan belum memiliki fasilitas digital untuk memantau status pesanan dan informasi pengiriman secara mandiri.

## 3. Nilai yang Ditawarkan

Sistem informasi penjualan Kopi Gentala memberikan beberapa nilai bagi pemangku kepentingan:

- **Pelanggan:** Memudahkan akses katalog produk, informasi harga dan berat kemasan, keranjang belanja, checkout mandiri, pembayaran QRIS statis, serta pemantauan riwayat dan status pesanan.
- **Pemilik Kopi Gentala:** Menyediakan pengelolaan produk, transaksi, stok, dan informasi penjualan melalui satu sistem terintegrasi.
- **Staf Operasional:** Mempermudah pengelolaan pesanan, pembaruan stok, verifikasi pembayaran QRIS secara manual, pembaruan status pengiriman, dan pengunduhan laporan stok.
- **Organisasi:** Mengurangi ketergantungan terhadap pencatatan manual, meningkatkan konsistensi data, serta menyediakan informasi yang dapat digunakan sebagai dasar pengambilan keputusan bisnis.

## 4. Lingkup MVP

MVP (*Minimum Viable Product*) merupakan versi awal sistem yang mencakup fungsi utama untuk mendukung proses penjualan dan pengelolaan operasional Kopi Gentala.

Fitur yang termasuk dalam lingkup MVP meliputi:

1. **Autentikasi Pelanggan (APP-01):** Registrasi, login, logout, dan penguncian akun sementara setelah lima kali gagal login.
2. **Beranda dan Katalog Produk (APP-02):** Menampilkan profil usaha, Google Maps, katalog, dan detail produk.
3. **Keranjang Belanja (APP-03):** Menambahkan produk, mengubah jumlah berdasarkan validasi stok, dan menghapus produk dengan konfirmasi.
4. **Checkout Transaksional (APP-04):** Pengisian alamat pengiriman, pilihan Antar Langsung atau Ekspedisi, kalkulasi ongkir, dan pengurangan stok secara atomik.
5. **Pembayaran QRIS Statis (APP-05):** Menampilkan QRIS, hitung mundur 30 menit, tautan konfirmasi WhatsApp, dan pembatalan otomatis. Verifikasi pembayaran dilakukan secara manual oleh admin.
6. **Akun dan Riwayat Pesanan (APP-06):** Menampilkan pesanan berjalan, riwayat transaksi, dan tautan pelacakan resi melalui CekResi.com.
7. **Autentikasi Administrator (APP-07):** Login administrator menggunakan Multi-Factor Authentication (MFA) dengan kode OTP enam digit melalui email.
8. **Dashboard Admin (APP-08):** Menampilkan pesanan masuk, penjualan bulanan, produk terjual, estimasi profit, jumlah pelanggan, dan tujuh pesanan terbaru.
9. **Manajemen Produk dan Stok (APP-09):** Menambah produk, menambah atau mengurangi stok, menonaktifkan atau menghapus produk, serta mengunduh laporan stok CSV.
10. **Manajemen Pesanan dan Pengiriman (APP-10):** Pencarian dan filter pesanan, pembaruan status pesanan, serta pengisian informasi ekspedisi dan nomor resi.

### Batasan MVP

Beberapa fungsi tidak termasuk dalam ruang lingkup MVP, yaitu:

- Integrasi payment gateway otomatis.
- Pembayaran transfer bank yang aktif.
- Chatbot WhatsApp otomatis.
- Program loyalitas atau poin pelanggan.
- Halaman artikel.
- Penghitungan ongkos kirim otomatis melalui API kurir.
- Pengubahan nama, harga, dan deskripsi produk secara langsung melalui panel admin.

Catatan: Berdasarkan Tabel 5.7 laporan akhir, APP-01 sampai APP-08 berstatus selesai, sedangkan APP-09 dan APP-10 masih memiliki beberapa keterbatasan implementasi.

## 5. Tiga KPI

Keberhasilan pengembangan sistem diukur menggunakan tiga indikator utama berikut:

### KPI 1 – Integrasi Data Pesanan

- **Indikator:** Persentase pesanan valid dari proses checkout yang tersimpan secara lengkap ke basis data tanpa kehilangan atau duplikasi data.
- **Kondisi Awal:** Pencatatan pesanan masih tersebar pada buku catatan dan percakapan WhatsApp.
- **Target:** 100% pesanan dari checkout tersimpan lengkap pada tabel pesanan, detail_pesanan, pembayaran, dan pengiriman.

### KPI 2 – Waktu Pemesanan Pelanggan

- **Indikator:** Waktu penyelesaian proses pemesanan oleh pelanggan baru, mulai dari pemilihan produk hingga halaman pembayaran tampil.
- **Kondisi Awal:** Belum tersedia proses checkout mandiri melalui website.
- **Target:** Maksimal 5 menit untuk setiap transaksi pemesanan.

### KPI 3 – Akurasi Dashboard Admin

- **Indikator:** Tingkat akurasi data transaksi dan ringkasan penjualan pada dashboard admin terhadap data dalam basis data.
- **Kondisi Awal:** Rekapitulasi penjualan dan keuntungan masih dilakukan secara manual.
- **Target:** 100% angka penjualan, jumlah produk terjual, dan estimasi profit pada dashboard sesuai dengan basis data.

## 6. Pemangku Kepentingan

Pemangku kepentingan yang terlibat dalam pengembangan dan penggunaan sistem informasi penjualan Kopi Gentala adalah:

| Pemangku Kepentingan | Kepentingan dan Peran |
|---|---|
| Pemilik Kopi Gentala (Masrizhandi Gemala Sakti) | Sponsor proyek, pengambil keputusan bisnis, pemberi persetujuan ruang lingkup MVP, serta pihak yang bertanggung jawab terhadap pengelolaan usaha. |
| Staf Operasional / Admin Harian | Mengelola pesanan, memperbarui stok, melakukan verifikasi pembayaran QRIS, memperbarui status pesanan, dan memasukkan nomor resi. |
| Pelanggan Kopi Gentala | Mengakses informasi produk, melakukan pemesanan, menyelesaikan pembayaran, serta memantau status pesanan dan pengiriman. |
| Tim Pengembang dan Arsitek Enterprise (Gen T) | Melakukan analisis kebutuhan, perancangan arsitektur, pengembangan aplikasi, pengujian, dan dokumentasi sistem. |
| Dosen Pengampu (Muh. Subhan, S.ST., M.T.) | Memberikan pembinaan akademik serta mengevaluasi kesesuaian metodologi TOGAF ADM dan hasil pelaksanaan proyek. |

---

**Dokumen:** VISION v1.0  
**Proyek:** Sistem Informasi Penjualan Kopi Gentala  
**Framework:** TOGAF Architecture Development Method (ADM)  
**Tim Pengembang:** Gen T



