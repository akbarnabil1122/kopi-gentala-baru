## Statement of Architecture Work

Ringkasan *Statement of Architecture Work* (SoAW) merangkum kesepakatan kerja formal mengenai sponsor proyek, jadwal pelaksanaan, kriteria penerimaan sistem oleh mitra, serta identifikasi risiko awal sebelum memasuki perancangan arsitektur rinci pada Fase B hingga D.

- **Sponsor:** Masrizhandi Gemala Sakti selaku Pemilik (*Owner*) Organisasi Mitra Kopi Gentala, dengan dukungan pembinaan akademik oleh Muh. Subhan, S.ST., M.T. selaku dosen pengampu mata kuliah Arsitektur Sistem Perusahaan serta penanggung jawab pelaksanaan oleh Ahmad Irsanto Hibatullah (F1E124020) selaku CEO / Project Lead tim Gen T.

- **Jadwal:** Proyek dijalankan selama 16 pertemuan pada Semester Ganjil 2026/2027 dan dibagi menjadi empat gerbang tahapan (*Gate*).

  - **Gate 1: Inisiasi dan Analisis** (pertemuan awal hingga 17 November 2026, dilanjutkan konfirmasi tertulis lingkup MVP mitra pada 25 November 2026) menghasilkan identifikasi masalah, kebutuhan bisnis/fungsional, BPMN, *user story*, *wireframe*, serta skema basis data.
  - **Gate 2: Konstruksi** (hingga 2 Desember 2026) menghasilkan ADR *tech stack*, 20 *test case* *black-box*, implementasi basis data MariaDB/MySQL, serta pembangunan modul inti aplikasi Laravel 12.
  - **Gate 3: Pengujian Mutu** (2–19 Desember 2026) mencakup pelaksanaan UAT pada dua kelompok responden, yaitu admin (8 orang) dan pelanggan (8 orang), pengujian *backup* dan *restore* basis data (terdokumentasi pada 7 Desember 2026), perbaikan prioritas, dan *feature freeze*.
  - **Gate 4: Penerapan dan Penutupan** (rencana jadwal 19–24 Desember 2026) mencakup konfigurasi *Shared Hosting* Hostinger dan SSL, *deployment* aplikasi, pelatihan admin, *Demo Day* (P16), serta serah terima aplikasi.

- **Kriteria penerimaan:** Proyek dinyatakan diterima apabila:
  1. Seluruh cakupan fitur *Must Have* MVP yang disetujui mitra telah berfungsi dan terintegrasi pada satu basis data relasional.
  2. KPI utama terpenuhi, yakni 100% pesanan *checkout* tersimpan tanpa kehilangan data, waktu pemesanan pelanggan baru ≤5 menit, akurasi ringkasan dashboard admin 100%, seluruh skenario UAT pada kelompok responden admin (8 orang) dan pelanggan (8 orang) dinyatakan lulus sesuai kriteria penerimaan, dan RTO pemulihan basis data ≤15 menit (capaian uji lokal 0,584 detik).
  3. Pengamanan dasar meliputi enkripsi *hash* kata sandi, pemisahan *guard* akses, dan MFA OTP admin berjalan sesuai rancangan.
  4. Perwakilan mitra memberikan persetujuan berdasarkan hasil UAT dan demonstrasi sistem.

- **Risiko awal:** Tiga risiko teratas yang teridentifikasi pada tahap awal proyek untuk dikelola lebih rinci dalam Register Risiko pada Bab 7 meliputi:

  1. **Risiko ketidaksesuaian verifikasi pembayaran QRIS statis**, mengingat tidak digunakannya *payment gateway* dan belum tersedianya aksi pembaruan status eksplisit pada tabel pembayaran, sehingga pencocokan nominal (`jumlah_bayar` termasuk ongkos kirim vs `total_harga` subtotal barang) bergantung penuh pada ketelitian pengecekan manual admin via WhatsApp.
  2. **Risiko penundaan aktivasi hosting produksi dan celah konfigurasi akses**, karena lingkungan produksi Hostinger masih menunggu aktivasi dari mitra sementara basis kode arsip masih memerlukan penambahan *middleware* `auth:admin` pada rute `/admin/pesanan` serta pembatasan percobaan gagal login admin sebelum dipublikasikan ke internet.
  3. **Risiko kesiapan sumber daya manusia dan adaptasi operasional mitra**, karena usaha dijalankan oleh tim kecil berjumlah dua orang sehingga transisi dari pencatatan manual ke alur digital memerlukan panduan operasional yang ringkas serta pendampingan langsung saat serah terima.
