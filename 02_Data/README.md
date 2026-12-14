# 02_Data — Arsitektur Data (TOGAF ADM Fase C)

| Atribut Dokumen | Keterangan |
| :--- | :--- |
| **Proyek** | Sistem Informasi Penjualan Kopi Gentala Berbasis Website (Tim Gen T) |
| **Kerangka Kerja** | TOGAF ADM — Fase C: *Information Systems Architecture* (`P13 — Architecture Freeze`) |
| **Penanggung Jawab** | **Octa Rulian Pratama** (`NIM F1E124009` — Peran *Database* / GitHub: `rullboy`) |
| **Cakupan Artefak** | Bab 4.1 (4.1.1 s.d. 4.1.4), ERD Konseptual & Logis, Kamus Data (`ENT-01` s.d. `ENT-08`), Matriks CRUD, Gap Data & Rencana Migrasi ETL |

## Daftar Berkas pada Folder `02_Data`

- [README.md](./README.md) — Dokumen utama Arsitektur Data (Bab 4.1: Model Data Konseptual & Logis, Ringkasan Kamus Data, Matriks CRUD, dan Kesenjangan Arsitektur Data).
- [Kamus_Data_Lengkap_ENT01_ENT08.md](./Kamus_Data_Lengkap_ENT01_ENT08.md) — Rincian lengkap seluruh atribut untuk 8 entitas inti (`Tabel B.1` s.d. `Tabel B.8`), pemetaan kunci & aturan `ON DELETE` (`Tabel B.9`), serta 4 tabel sistem bawaan Laravel (Lampiran B).
- [Rencana_Migrasi_ETL_dan_Dataset_Anonim.md](./Rencana_Migrasi_ETL_dan_Dataset_Anonim.md) — Rencana migrasi pola ETL dari catatan manual ke database relasional, anonimisasi data sesuai UU PDP, rekapitulasi 191 baris dataset contoh, dan urutan muat *cutover* (`Tabel 6.3`).
- [assets/erd_konseptual.png](./assets/erd_konseptual.png) & [assets/erd_logis.png](./assets/erd_logis.png) — Diagram ERD Konseptual dan ERD Logis.
- Artefak terkait pada folder lain:
  - Bukti uji backup & restore (7 Des 2026): [../07_Evidence/Bukti_Uji_Backup_Restore_7_Des_2026.md](../07_Evidence/Bukti_Uji_Backup_Restore_7_Des_2026.md)
  - Skrip SQL skema & objek DB (Lampiran B) + skrip backup: [../08_Source/skema_kopi_gentala_lampiran_b.sql](../08_Source/skema_kopi_gentala_lampiran_b.sql) dan [../08_Source/Lampiran_B_Panduan_SQL_dan_Backup.md](../08_Source/Lampiran_B_Panduan_SQL_dan_Backup.md)

---

## 4.1 Arsitektur Data

Kebutuhan pengelolaan penjualan Kopi Gentala yang terus berkembang membuat keberadaan basis data yang rapi kini menjadi bagian yang tidak terpisahkan dari jalannya operasional usaha. Sejalan dengan Visi Arsitektur yang menempatkan basis data terpusat sebagai sumber informasi utama (*single source of truth*), rancangan Arsitektur Data pada Fase C *TOGAF Architecture Development Method (ADM)* disusun dan dibekukan pada tahap *Architecture Freeze* (pertemuan P13) agar seluruh komponen aplikasi (`APP-01` s.d. `APP-10`) memiliki satu tempat penyimpanan yang seragam.

Basis data ini diberi nama **`kopi_gentala`** pada lingkungan pengembangan lokal serta **`u[id]_kopi_gentala`** untuk target server produksi, berjalan di atas RDBMS **MySQL 8** (sementara di laptop pengembangan dijalankan memakai **MariaDB 10.4.32** bawaan XAMPP yang kompatibel penuh dengan MySQL) sesuai keputusan **ADR-01**. Seluruh tabel dibuat menggunakan **storage engine `InnoDB`** supaya relasi antartabel dan transaksi *checkout* tetap aman, ditambah pengaturan *charset* `utf8mb4` dan *collation* `utf8mb4_unicode_ci` agar teks berbahasa Indonesia maupun tanda baca pada deskripsi kopi bisa tersimpan dengan baik.

Rancangan ini juga mengikuti Prinsip Arsitektur tim, terutama **P-01** (Data Terintegrasi sebagai Aset Bersama melalui normalisasi 1NF–3NF dan salinan harga transaksi), **P-02** (Kesesuaian Skala UMKM untuk pembayaran QRIS statis tanpa biaya tambahan), **P-03** (Keamanan Berbasis Peran dan Privasi Data sesuai UU PDP No. 27 Tahun 2022), serta **P-04** (Integritas Transaksi dan Ketahanan Pemulihan). Melalui landasan tersebut, kebutuhan bisnis **BR-01 hingga BR-06** beserta kebutuhan fungsional **FR-01 hingga FR-17** bisa berjalan di atas struktur data yang jelas. Di sisi lain, rancangan ini juga ikut menjawab kebutuhan non-fungsional, terutama untuk menjaga keamanan kata sandi yang di-hash (**NFR-01**), mendukung verifikasi dua langkah admin (**NFR-02**), mempercepat pembacaan katalog maupun pencarian pesanan (**NFR-05**), mencegah duplikasi data transaksi (**NFR-07**), serta menyiapkan prosedur pencadangan dan pemulihan data (**NFR-08**).

---

### 4.1.1 Model Data Konseptual dan Logis

Penyusunan model data dilakukan secara bertahap mulai dari **Model Data Konseptual** hingga **Model Data Logis**. Model konseptual dipakai untuk memetakan delapan entitas bisnis utama dari diagram *use case* secara ringkas agar alur hubungan antarbagian mudah dipahami, sedangkan model logis merinci seluruh kolom, tipe data MySQL 8/`InnoDB`, kunci utama (*Primary Key* / PK), kunci tamu (*Foreign Key* / FK), kunci unik (*Unique Key* / UK), serta notasi kardinalitas *Crow's Foot*. Struktur tabel juga sudah dirapikan mengikuti kaidah normalisasi hingga Bentuk Normal Ketiga (**1NF–3NF**) supaya tidak ada data berulang yang menumpuk di satu tabel, sebagaimana ditunjukkan pada Gambar 4.1 dan Gambar 4.2.

![Gambar 4.1 Model Data Konseptual (ERD Konseptual) Sistem Website Kopi Gentala](assets/erd_konseptual.png)

*Gambar 4.1 Model Data Konseptual (ERD Konseptual) Sistem Informasi Penjualan Kopi Gentala.*

![Gambar 4.2 Model Data Logis (ERD Logis) Sistem Website Kopi Gentala](assets/erd_logis.png)

*Gambar 4.2 Model Data Logis (ERD Logis) Sistem Informasi Penjualan Kopi Gentala.*

Pada Gambar 4.1 dan Gambar 4.2, delapan entitas inti dibagi menjadi **tiga tabel master** dan **lima tabel transaksional** dengan pembagian peran serta aturan hubungan sebagai berikut:

1. **Kelompok Tabel Master (`admin / ENT-01`, `pelanggan / ENT-02`, `produk / ENT-03`)**: Ketiga tabel ini menyimpan data induk akun pengelola, akun pembeli, dan daftar produk Kopi Gentala. Seluruh kunci utama pada skema logis dibuat bertipe `BIGINT UNSIGNED AUTO_INCREMENT` supaya langsung cocok dengan standar model Eloquent di Laravel. Pada tabel `admin` dan `pelanggan`, kata sandi disimpan di kolom `password_hash` dan dilengkapi kolom `failed_login_attempts` serta `locked_until` untuk membatasi percobaan login yang gagal, ditambah kolom `mfa_enabled` dan `mfa_secret` khusus di tabel `admin`. Sementara itu, tabel `produk` menampung informasi katalog mulai dari `nama_produk`, `jenis_kopi ENUM('Kopi Bubuk','Kopi Roasted')`, `deskripsi`, `ukuran_kemasan`, `harga`, `stok`, `gambar`, hingga `status_aktif`, serta kolom `harga_modal` yang sengaja disembunyikan dari halaman pelanggan dan hanya dipakai untuk menghitung keuntungan di dashboard admin. Adapun keterangan rasa, manfaat, dan karakteristik kopi untuk kebutuhan **BR-01** (`FR-05` dan `FR-06`) dirangkum bersama dalam satu kolom `deskripsi` bertipe `TEXT`.
2. **Tabel Keranjang (`keranjang / ENT-04`)**: Menghubungkan `pelanggan` (1 ke 0..N) dengan `produk` (1 ke 0..N) untuk menampung barang belanjaan sementara sebelum pembeli masuk ke halaman *checkout*. Gabungan kolom `(id_pelanggan, id_produk)` diberi kunci unik bersama (*Composite Unique Key*) agar produk yang sama tidak muncul dua kali pada keranjang yang sama; jika pelanggan menambah barang yang sudah ada, sistem cukup memperbarui angka `jumlah`.
3. **Tabel Pesanan dan Rinciannya (`pesanan / ENT-05`, `detail_pesanan / ENT-06`)**: Satu `pelanggan` bisa membuat banyak `pesanan` (1 ke 0..N, bersifat wajib), sedangkan hubungan `admin` ke `pesanan` bersifat opsional (0..1 ke 0..N) karena kolom `id_admin` masih kosong (`NULL`) saat pesanan baru berstatus `'Pesanan Masuk'` dan baru terisi setelah ditangani admin. Hubungan banyak-ke-banyak antara `pesanan` dan `produk` dipecah melalui tabel `detail_pesanan` (1 ke 1..N dari `pesanan` dan 1 ke 0..N dari `produk`). Selain memenuhi kaidah normalisasi 1NF–3NF, tabel ini juga menyalin nilai `harga_satuan` dan `subtotal` saat transaksi dibuat agar perubahan harga produk di kemudian hari tidak merusak catatan nilai pesanan lama.
4. **Tabel Pembayaran dan Pengiriman (`pembayaran / ENT-07`, `pengiriman / ENT-08`)**: Keduanya berhubungan tepat satu-ke-satu (1 ke 1) dengan `pesanan` melalui kolom `id_pesanan` yang sekaligus berstatus `FK` dan `UK`. Tabel `pembayaran` mencatat `metode_pembayaran ENUM('QRIS','Transfer Bank')` (di mana hanya QRIS statis yang diaktifkan pada versi MVP mengikuti kesepakatan mitra 24–25 November 2026 serta Prinsip **P-02** dan kebutuhan **BR-03**), `jumlah_bayar` (total produk ditambah ongkos kirim), `status_pembayaran ENUM('Menunggu Pembayaran','Sudah Dibayar','Gagal')`, `waktu_bayar`, dan `referensi_transaksi` yang unik. Sementara itu, tabel `pengiriman` mencatat `metode_pengiriman ENUM('Antar Langsung','Ekspedisi')`, `nama_ekspedisi`, `no_resi`, `biaya_kirim`, `status_pengiriman`, serta salinan teks `alamat_tujuan` saat *checkout* sehingga alamat pengiriman pesanan lama tidak ikut berubah walaupun pelanggan mengganti alamat profilnya nanti.
5. **Aturan Penghapusan Data Antartabel (`ON DELETE`)**: Untuk menjaga agar histori transaksi tidak mudah rusak tanpa disengaja, setiap kunci tamu diberi aturan penghapusan sesuai perannya. Aturan **`ON DELETE RESTRICT`** dipasang pada `pesanan.id_pelanggan`, `detail_pesanan.id_produk`, dan `keranjang.id_produk` agar akun pelanggan atau produk yang sudah pernah dipakai bertransaksi tidak bisa dihapus permanen. Sebaliknya, **`ON DELETE CASCADE`** dipasang pada `keranjang.id_pelanggan`, `detail_pesanan.id_pesanan`, `pembayaran.id_pesanan`, dan `pengiriman.id_pesanan` supaya baris anak ikut bersih otomatis bila induknya dihapus tanpa menyisakan data yatim (*orphan records*). Khusus kolom `pesanan.id_admin` memakai **`ON DELETE SET NULL`** agar riwayat pesanan pelanggan tetap aman tersimpan meskipun akun admin tertentu dihapus.

---

### 4.1.2 Kamus Data

Ringkasan delapan entitas utama pada basis data `kopi_gentala` ditampilkan pada Tabel 4.1. Rincian lengkap seluruh kolom mulai dari tipe data, panjang karakter, nilai bawaan, hingga boleh tidaknya bernilai kosong (`NULL`) tersedia pada berkas [Kamus_Data_Lengkap_ENT01_ENT08.md](./Kamus_Data_Lengkap_ENT01_ENT08.md) (Lampiran B).

**Tabel 4.1 Ringkasan Kamus Data Entitas Utama Sistem Informasi Penjualan Kopi Gentala**

| ID | Entitas | Atribut kunci | Pemilik data (*data owner*) | Sumber / sistem pencatat | Klasifikasi (publik / internal / rahasia) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| ENT-01 | `admin` | PK: `id_admin`; UK: `email`; Atribut kunci: `nama_admin`, `password_hash`, `mfa_enabled`, `mfa_secret`, `failed_login_attempts`, `locked_until` | Pemilik Kopi Gentala | `AdminSeeder` / Modul Autentikasi Admin | Rahasia |
| ENT-02 | `pelanggan` | PK: `id_pelanggan`; UK: `email`; Atribut kunci: `nama_pelanggan`, `no_telepon`, `password_hash`, `alamat`, `failed_login_attempts`, `locked_until` | Pelanggan & Pemilik Kopi Gentala | Registrasi Pelanggan & Checkout Website | Rahasia (Data Pribadi UU PDP) |
| ENT-03 | `produk` | PK: `id_produk`; Atribut kunci: `nama_produk`, `jenis_kopi`, `ukuran_kemasan`, `harga`, `harga_modal`, `stok`, `status_aktif` | Pemilik & Staf Operasional (Admin) | `ProdukSeeder` & Modul Manajemen Produk Admin | Publik (katalog); Rahasia/Internal (`harga_modal`) |
| ENT-04 | `keranjang` | PK: `id_keranjang`; FK+UK*: `id_pelanggan`, `id_produk`; Atribut: `jumlah` | Pelanggan | Modul Keranjang Belanja Website | Internal |
| ENT-05 | `pesanan` | PK: `id_pesanan`; FK: `id_pelanggan`, `id_admin` (opsional); Atribut: `tanggal_pesanan`, `total_harga`, `status_pesanan`, `catatan` | Pemilik & Staf Operasional (Admin) | Modul Checkout & Pengelolaan Pesanan | Internal |
| ENT-06 | `detail_pesanan` | PK: `id_detail`; FK: `id_pesanan`, `id_produk`; Atribut: `jumlah`, `harga_satuan`, `subtotal` | Pemilik & Staf Operasional (Admin) | Modul Checkout Website (Transaksi Atomik) | Internal |
| ENT-07 | `pembayaran` | PK: `id_pembayaran`; FK+UK: `id_pesanan`; UK: `referensi_transaksi`; Atribut: `metode_pembayaran`, `jumlah_bayar`, `status_pembayaran`, `waktu_bayar` | Pemilik & Staf Operasional (Admin) | Modul Checkout & Verifikasi Pembayaran | Rahasia |
| ENT-08 | `pengiriman` | PK: `id_pengiriman`; FK+UK: `id_pesanan`; Atribut: `metode_pengiriman`, `nama_ekspedisi`, `no_resi`, `alamat_tujuan`, `biaya_kirim`, `status_pengiriman` | Pemilik, Staf Operasional (Admin) & Pelanggan | Modul Checkout & Pengelolaan Pengiriman Admin | Rahasia (`alamat_tujuan`); Internal (status & resi) |

Pembagian klasifikasi data pada Tabel 4.1 ini menjadi acuan penting untuk menjaga privasi dan keamanan pengguna. Kolom `password_hash` pada `ENT-01` dan `ENT-02` selalu dienkripsi memakai hash `bcrypt` sehingga kata sandi asli tidak pernah tersimpan di database, sedangkan kolom `harga_modal` pada `ENT-03` hanya dibuka pada halaman dashboard admin untuk menghitung laba. Pada sisi pelanggan, pembacaan data keranjang, pesanan, pembayaran, dan pengiriman selalu disaring berdasarkan `id_pelanggan` akun yang sedang login agar riwayat transaksi tidak bocor ke pengguna lain. Selain itu, seluruh data catatan operasional mitra periode 1 Oktober sampai 17 November 2026 (191 baris dataset) yang dipakai sebagai contoh uji telah melewati proses penyamaran identitas (*pseudonymization*) untuk mematuhi ketentuan **NFR-01** (perlindungan data pada kebutuhan **BR-06**), Prinsip Arsitektur **P-03**, dan Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP) yang sebelumnya berkode **KN-09** pada dokumen Gate.

---

### 4.1.3 Matriks CRUD Data × Proses

Agar setiap entitas jelas siapa yang membuat, membaca, mengubah, dan menghapusnya, dibuat pemetaan operasi **Create (C)**, **Read (R)**, **Update (U)**, dan **Delete (D)** terhadap proses bisnis utama sistem. Pemetaan pada Tabel 4.2 menghubungkan **ENT-01 sampai ENT-08** dengan tujuh proses yang mewakili kebutuhan fungsional **FR-01 sampai FR-17**, sekaligus memastikan tidak ada tabel yang dibiarkan kosong atau diubah oleh pihak yang tidak berhak.

**Tabel 4.2 Matriks CRUD Entitas Data terhadap Proses Bisnis Target Kopi Gentala**

| Entitas \ Proses | P1<br>Reg. & Login Pelanggan<br>(FR-01–03) | P2<br>Login Admin & MFA<br>(FR-02,03, NFR-02) | P3<br>Katalog & Detail Produk<br>(FR-04–06) | P4<br>Kelola Keranjang<br>(FR-07) | P5<br>Checkout & Buat Pesanan<br>(FR-08,11,12) | P6<br>Verif. Bayar, Pesanan & Resi<br>(FR-09,10,13–15) | P7<br>Kelola Produk & Dashboard<br>(FR-16,17) |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| ENT-01 (`admin`) | — | R | — | — | — | R | R |
| ENT-02 (`pelanggan`) | C, R, U | — | — | R | R, U | R | R |
| ENT-03 (`produk`) | — | — | R | R | R, U | R | C, R, U, D* |
| ENT-04 (`keranjang`) | — | — | — | C, R, U, D | R, D | — | R |
| ENT-05 (`pesanan`) | — | — | — | — | C, R | R, U | R |
| ENT-06 (`detail_pesanan`) | — | — | — | — | C, R | R | R |
| ENT-07 (`pembayaran`) | — | — | — | — | C, R | R, U* | R |
| ENT-08 (`pengiriman`) | — | — | — | — | C, R | R, U | R |

Pada Tabel 4.2, ada beberapa perlakuan khusus yang perlu diperhatikan:
- Operasi **U** pada `ENT-02` di proses **P1** digunakan untuk mencatat `failed_login_attempts` dan `locked_until`, sedangkan di proses **P5** berfungsi mengisi kolom `alamat` bila masih kosong saat pelanggan pertama kali *checkout*.
- Pada proses **P5** pula, operasi **U** terhadap `ENT-03` langsung memotong jumlah `stok` di dalam satu transaksi database.
- Tanda **D\*** pada `ENT-03` di proses **P7** berarti baris produk hanya benar-benar dihapus bila belum pernah masuk ke `detail_pesanan` maupun `keranjang`; jika sudah pernah dipesan, sistem cukup mengubah `status_aktif` menjadi `0` supaya laporan lama tetap utuh.
- Tanda **U\*** pada `ENT-07` di proses **P6** menunjukkan rencana pembaruan `status_pembayaran`, `waktu_bayar`, dan `referensi_transaksi` saat admin memverifikasi pembayaran (`FR-13`), yang pada arsip implementasi Gate 2–3 baru berjalan melalui pembaruan `status_pesanan` di UI serta melalui *Stored Procedure* `sp_verifikasi_pembayaran` di sisi database (penambahan tombol verifikasi pembayaran di UI masuk daftar tindak lanjut pra-produksi).

Jika ditelusuri lebih lanjut, tujuh proses pada Tabel 4.2 menjaga rantai keterlacakan *`BR → FR/NFR → ENT/APP → TC`* tetap menyambung sampai tahap pengujian:
- Proses **P1** dan **P2** menghubungkan kebutuhan **BR-02** serta **BR-06** ke entitas `ENT-01` dan `ENT-02` pada modul `APP-01` dan `APP-07` (`TC-01`, `TC-05`, dan `TC-09`).
- Proses **P3** mengaitkan **BR-01** ke `ENT-03` pada `APP-02` (`TC-06`), sementara proses **P4** dan **P5** meneruskan **BR-02** dan **BR-03** ke entitas `ENT-02` s.d. `ENT-08` melalui `APP-03`, `APP-04`, serta `APP-05` (`TC-07`).
- Proses **P6** menghubungkan **BR-03**, **BR-04**, dan **BR-05** ke `ENT-05` s.d. `ENT-08` lewat `APP-06` dan `APP-10` (`TC-03` serta `TC-08`), sedangkan proses **P7** menghubungkan **BR-05** ke pembacaan lintas entitas dan pengelolaan `ENT-03` melalui `APP-08` serta `APP-09` (`TC-02` dan `TC-04`).

---

### 4.1.4 Kesenjangan Arsitektur Data

Sebelum website dibangun, pencatatan operasional di UMKM Kopi Gentala masih dijalankan secara manual dan terpisah-pisah. Data produk, sisa stok, kontak pembeli, bukti pembayaran QRIS, sampai nomor resi pengiriman tersebar di buku tulis, riwayat chat WhatsApp, serta arsip penjualan Instagram dan Shopee. Kebiasaan mencatat secara terpisah seperti ini membuat pengelola kesulitan melihat sisa stok secara cepat, memicu duplikasi data kontak pelanggan, serta sering berisiko menimbulkan selisih saat menghitung omzet maupun keuntungan bulanan.

Selain masalah pencatatan yang terpisah, belum adanya cadangan data digital membuat catatan usaha rentan hilang bila buku rusak atau perangkat bermasalah. Untuk menutup selisih antara kondisi awal (*Baseline*) dan kondisi yang dituju (*Target*), tim menyusun penataan *master data* beserta rencana pemindahan data lama menggunakan pola **Extract-Transform-Load (ETL)**, mulai dari pengumpulan ke lembar kerja, pembersihan format, penyamaran data pribadi, hingga impor bertahap sesuai urutan relasi. Rincian penanganan kesenjangan disajikan pada Tabel 4.3, sedangkan tahapan ETL dan rekapitulasi 191 baris dataset diuraikan lengkap pada [Rencana_Migrasi_ETL_dan_Dataset_Anonim.md](./Rencana_Migrasi_ETL_dan_Dataset_Anonim.md).

**Tabel 4.3 Analisis Kesenjangan Arsitektur Data (*Baseline vs Target*) dan Rencana Master Data**

| Elemen / Domain Data | Kondisi *Baseline* (*As-Is*) | Kondisi *Target* (*To-Be*) | Kesenjangan (*Gap*) | Tindakan & Rencana Master Data |
| :--- | :--- | :--- | :--- | :--- |
| Master Data Produk & Stok (`ENT-03`) | Informasi varian kopi, harga, modal, dan stok hanya dicatat di buku tulis serta *caption* atau toko pihak ketiga. | Satu master data pada tabel `produk` dengan `jenis_kopi ENUM`, `ukuran_kemasan`, `harga`, `harga_modal`, `stok`, dan `status_aktif`. | Belum ada sumber data utama yang seragam, dan stok berisiko tidak sesuai saat ada beberapa transaksi berdekatan. | **Baru** — Dibangun lewat Laravel Migration & `ProdukSeeder` (2 varian awal); produk lama dinonaktifkan lewat `status_aktif=0` dan stok dikunci `FOR UPDATE` saat *checkout*. |
| Data Pelanggan & Kredensial (`ENT-01`, `ENT-02`) | Kontak pembeli tersimpan acak di chat WhatsApp tanpa format nomor yang seragam dan tanpa akun login. | Tabel terpisah `admin` dan `pelanggan` dengan validasi format nomor HP Indonesia, email unik, hash `bcrypt`, dan kunci akun sementara. | Kontak atau email bisa tercatat ganda, format nomor HP berbeda-beda, serta belum ada pemisahan hak akses. | **Baru** — Penyeragaman format nomor HP (`08...`), *constraint* `UNIQUE` pada kolom `email`, pemisahan *guard* login, serta penyamaran data uji sesuai UU PDP. |
| Data Transaksi Pesanan & Rincian Item (`ENT-05`, `ENT-06`) | Nota penjualan ditulis tangan per transaksi; rincian barang dan perubahan harga tidak tercatat rapi dalam satu relasi. | Induk `pesanan` terpisah dari `detail_pesanan` (3NF) lengkap dengan salinan `harga_satuan`, `subtotal`, serta relasi pelanggan dan admin. | Belum ada keterkaitan data antara pelanggan dan produk yang dibeli, sehingga rekap omzet dan profit rawan selisih. | **Baru** — Normalisasi 1NF–3NF; migrasi data lama lewat proses ETL berurutan (tabel induk lebih dulu sebelum anak); View `v_ringkasan_penjualan_bulanan`. |
| Data Pembayaran QRIS (`ENT-07`) | Bukti bayar QRIS hanya dikirim sebagai gambar di chat WhatsApp tanpa nomor referensi yang tercatat rapi. | Tabel `pembayaran` terhubung 1:1 unik ke pesanan, memuat `status_pembayaran`, `waktu_bayar`, dan `referensi_transaksi` unik. | Ada risiko satu pesanan tercatat dibayar lebih dari sekali atau satu bukti pembayaran dipakai untuk pesanan lain. | **Baru** — Pemasangan `UNIQUE` pada `id_pesanan` dan `referensi_transaksi` serta pembuatan *Stored Procedure* `sp_verifikasi_pembayaran`. |
| Data Pengiriman & Pelacakan Resi (`ENT-08`) | Alamat tujuan dan nomor resi J&T, JNE, atau SiCepat dikirim manual lewat chat tanpa arsip yang mudah dicari. | Tabel `pengiriman` terhubung 1:1 dengan salinan `alamat_tujuan`, metode kirim, `biaya_kirim`, `nama_ekspedisi`, `no_resi`, dan `status_pengiriman`. | Pembeli tidak bisa mengecek sendiri progres paket maupun nomor resi dari halaman akun mereka. | **Baru** — Status pengiriman disinkronkan saat admin memperbarui status pesanan dan `no_resi` ditampilkan bersama tautan `cekresi.com`. |
| Ketahanan, Pencadangan & Privasi Data | Belum ada *backup* digital otomatis maupun cara pemulihan jika catatan fisik atau perangkat mengalami gangguan. | *Backup* harian otomatis dengan masa simpan 7 hari, waktu pemulihan maksimal 15 menit, dan data uji disamarkan sesuai UU PDP. | Risiko data transaksi hilang permanen dan terbukanya data pribadi pembeli pada dokumen pengujian. | **Baru** — Pembuatan skrip `backup_kopi_gentala.bat` + Task Scheduler (lokal), persiapan `backup_hostinger.sh` (produksi), dan uji *restore* berkala. |

