# Kamus Data Lengkap — 8 Entitas Inti Basis Data `kopi_gentala` (Lampiran B)

Dokumen ini merupakan pelengkap teknis bagi [README.md](./README.md) (Bab 4.1.2) dan Bab 7.1 laporan akhir. Seluruh struktur dirancang untuk RDBMS **MySQL 8 / MariaDB 10.4.32** menggunakan *storage engine* `InnoDB`, *charset* `utf8mb4`, dan *collation* `utf8mb4_unicode_ci`.

Untuk skrip DDL SQL yang dapat dieksekusi langsung, lihat [../08_Source/skema_kopi_gentala_lampiran_b.sql](../08_Source/skema_kopi_gentala_lampiran_b.sql).

---

## B.1 Kamus Data Lengkap 8 Tabel Inti

### Tabel B.1 Struktur Lengkap Tabel `admin` (`ENT-01` — 10 Kolom)

| No | Nama Atribut | Tipe Data | Kunci | Null | Default | Keterangan |
| :---: | :--- | :--- | :---: | :---: | :--- | :--- |
| 1 | `id_admin` | `BIGINT UNSIGNED` | PK | Tidak | `AUTO_INCREMENT` | Identitas unik akun administrator |
| 2 | `nama_admin` | `VARCHAR(100)` | — | Tidak | — | Nama lengkap atau *username* pengelola |
| 3 | `email` | `VARCHAR(100)` | UK | Tidak | — | Alamat email unik admin (tujuan OTP MFA) |
| 4 | `password_hash` | `VARCHAR(255)` | — | Tidak | — | Kata sandi dalam bentuk hash `bcrypt` |
| 5 | `mfa_enabled` | `TINYINT(1)` | — | Tidak | `1` | Status MFA aktif (`1` = aktif, `0` = nonaktif) |
| 6 | `mfa_secret` | `VARCHAR(255)` | — | Ya | `NULL` | Kunci rahasia/token MFA (opsional) |
| 7 | `failed_login_attempts` | `TINYINT UNSIGNED` | — | Tidak | `0` | Penghitung gagal login beruntun |
| 8 | `locked_until` | `DATETIME` | — | Ya | `NULL` | Batas waktu penguncian akun sementara |
| 9 | `created_at` | `TIMESTAMP` | — | Tidak | `CURRENT_TIMESTAMP` | Waktu data akun dibuat |
| 10 | `updated_at` | `TIMESTAMP` | — | Tidak | `ON UPDATE CURRENT_TIMESTAMP` | Waktu data akun terakhir diubah |

### Tabel B.2 Struktur Lengkap Tabel `pelanggan` (`ENT-02` — 10 Kolom)

| No | Nama Atribut | Tipe Data | Kunci | Null | Default | Keterangan |
| :---: | :--- | :--- | :---: | :---: | :--- | :--- |
| 1 | `id_pelanggan` | `BIGINT UNSIGNED` | PK | Tidak | `AUTO_INCREMENT` | Identitas unik akun pelanggan |
| 2 | `nama_pelanggan` | `VARCHAR(100)` | — | Tidak | — | Nama lengkap pelanggan / penerima |
| 3 | `no_telepon` | `VARCHAR(20)` | — | Tidak | — | Nomor telepon/WhatsApp aktif format Indonesia |
| 4 | `email` | `VARCHAR(100)` | UK | Tidak | — | Alamat email unik untuk registrasi & login |
| 5 | `password_hash` | `VARCHAR(255)` | — | Tidak | — | Kata sandi dalam bentuk hash `bcrypt` |
| 6 | `alamat` | `TEXT` | — | Tidak | — | Alamat lengkap *default* pengiriman pelanggan |
| 7 | `failed_login_attempts` | `TINYINT UNSIGNED` | — | Tidak | `0` | Penghitung gagal login beruntun (maks. 5 kali) |
| 8 | `locked_until` | `DATETIME` | — | Ya | `NULL` | Batas waktu penguncian akun 15 menit |
| 9 | `created_at` | `TIMESTAMP` | — | Tidak | `CURRENT_TIMESTAMP` | Waktu data akun dibuat |
| 10 | `updated_at` | `TIMESTAMP` | — | Tidak | `ON UPDATE CURRENT_TIMESTAMP` | Waktu data akun terakhir diubah |

### Tabel B.3 Struktur Lengkap Tabel `produk` (`ENT-03` — 12 Kolom)

| No | Nama Atribut | Tipe Data | Kunci | Null | Default | Keterangan |
| :---: | :--- | :--- | :---: | :---: | :--- | :--- |
| 1 | `id_produk` | `BIGINT UNSIGNED` | PK | Tidak | `AUTO_INCREMENT` | Identitas unik setiap varian produk kopi |
| 2 | `nama_produk` | `VARCHAR(100)` | — | Tidak | — | Nama varian produk kopi pada katalog |
| 3 | `jenis_kopi` | `ENUM('Kopi Bubuk','Kopi Roasted')` | — | Tidak | — | Kategori olahan kopi |
| 4 | `deskripsi` | `TEXT` | — | Ya | `NULL` | Karakteristik rasa, aroma, dan deskripsi kopi |
| 5 | `ukuran_kemasan` | `INT UNSIGNED` | — | Tidak | — | Berat bersih kemasan dalam satuan gram |
| 6 | `harga` | `DECIMAL(12,2)` | — | Tidak | — | Harga jual satuan produk (Rupiah) |
| 7 | `harga_modal` | `DECIMAL(12,2)` | — | Tidak | `0.00` | Harga pokok/modal satuan untuk hitung profit |
| 8 | `stok` | `INT UNSIGNED` | — | Tidak | `0` | Jumlah stok kemasan tersedia saat ini |
| 9 | `gambar` | `VARCHAR(255)` | — | Ya | `NULL` | Nama berkas / lokasi foto kemasan produk |
| 10 | `status_aktif` | `TINYINT(1)` | — | Tidak | `1` | `1` = aktif tampil di katalog, `0` = nonaktif |
| 11 | `created_at` | `TIMESTAMP` | — | Tidak | `CURRENT_TIMESTAMP` | Waktu data produk dibuat |
| 12 | `updated_at` | `TIMESTAMP` | — | Tidak | `ON UPDATE CURRENT_TIMESTAMP` | Waktu data produk terakhir diubah |

### Tabel B.4 Struktur Lengkap Tabel `keranjang` (`ENT-04` — 6 Kolom)

| No | Nama Atribut | Tipe Data | Kunci | Null | Default | Keterangan |
| :---: | :--- | :--- | :---: | :---: | :--- | :--- |
| 1 | `id_keranjang` | `BIGINT UNSIGNED` | PK | Tidak | `AUTO_INCREMENT` | Identitas unik baris item keranjang |
| 2 | `id_pelanggan` | `BIGINT UNSIGNED` | FK, UK* | Tidak | — | Pemilik keranjang (unik bersama `id_produk`) |
| 3 | `id_produk` | `BIGINT UNSIGNED` | FK, UK* | Tidak | — | Produk di keranjang (unik bersama `id_pelanggan`) |
| 4 | `jumlah` | `INT UNSIGNED` | — | Tidak | `1` | Kuantitas kemasan yang dipilih (minimal 1) |
| 5 | `created_at` | `TIMESTAMP` | — | Tidak | `CURRENT_TIMESTAMP` | Waktu item ditambahkan ke keranjang |
| 6 | `updated_at` | `TIMESTAMP` | — | Tidak | `ON UPDATE CURRENT_TIMESTAMP` | Waktu jumlah item terakhir diubah |

### Tabel B.5 Struktur Lengkap Tabel `pesanan` (`ENT-05` — 9 Kolom)

| No | Nama Atribut | Tipe Data | Kunci | Null | Default | Keterangan |
| :---: | :--- | :--- | :---: | :---: | :--- | :--- |
| 1 | `id_pesanan` | `BIGINT UNSIGNED` | PK | Tidak | `AUTO_INCREMENT` | Identitas unik setiap transaksi pemesanan |
| 2 | `id_pelanggan` | `BIGINT UNSIGNED` | FK | Tidak | — | Pelanggan pembuat pesanan |
| 3 | `id_admin` | `BIGINT UNSIGNED` | FK | Ya | `NULL` | Admin pemroses pesanan (`NULL` saat `Pesanan Masuk`) |
| 4 | `tanggal_pesanan` | `DATETIME` | — | Tidak | `CURRENT_TIMESTAMP` | Tanggal dan waktu pesanan dibuat |
| 5 | `total_harga` | `DECIMAL(12,2)` | — | Tidak | `0.00` | Subtotal total harga produk pada pesanan |
| 6 | `status_pesanan` | `ENUM('Pesanan Masuk','Diproses','Dikemas','Dikirim','Diantar','Selesai','Dibatalkan')` | — | Tidak | `'Pesanan Masuk'` | Tahapan pemrosesan pesanan terkini |
| 7 | `catatan` | `TEXT` | — | Ya | `NULL` | Catatan atau instruksi khusus dari pelanggan |
| 8 | `created_at` | `TIMESTAMP` | — | Tidak | `CURRENT_TIMESTAMP` | Waktu baris pesanan dibuat |
| 9 | `updated_at` | `TIMESTAMP` | — | Tidak | `ON UPDATE CURRENT_TIMESTAMP` | Waktu baris pesanan terakhir diubah |

### Tabel B.6 Struktur Lengkap Tabel `detail_pesanan` (`ENT-06` — 8 Kolom)

| No | Nama Atribut | Tipe Data | Kunci | Null | Default | Keterangan |
| :---: | :--- | :--- | :---: | :---: | :--- | :--- |
| 1 | `id_detail` | `BIGINT UNSIGNED` | PK | Tidak | `AUTO_INCREMENT` | Identitas unik rincian item pesanan |
| 2 | `id_pesanan` | `BIGINT UNSIGNED` | FK | Tidak | — | Referensi ke pesanan induk |
| 3 | `id_produk` | `BIGINT UNSIGNED` | FK | Tidak | — | Referensi ke varian produk kopi |
| 4 | `jumlah` | `INT UNSIGNED` | — | Tidak | — | Jumlah kemasan yang dipesan |
| 5 | `harga_satuan` | `DECIMAL(12,2)` | — | Tidak | — | *Snapshot* harga satuan saat transaksi |
| 6 | `subtotal` | `DECIMAL(12,2)` | — | Tidak | — | Hasil perkalian `jumlah × harga_satuan` |
| 7 | `created_at` | `TIMESTAMP` | — | Tidak | `CURRENT_TIMESTAMP` | Waktu baris detail dibuat |
| 8 | `updated_at` | `TIMESTAMP` | — | Tidak | `ON UPDATE CURRENT_TIMESTAMP` | Waktu baris detail terakhir diubah |

### Tabel B.7 Struktur Lengkap Tabel `pembayaran` (`ENT-07` — 9 Kolom)

| No | Nama Atribut | Tipe Data | Kunci | Null | Default | Keterangan |
| :---: | :--- | :--- | :---: | :---: | :--- | :--- |
| 1 | `id_pembayaran` | `BIGINT UNSIGNED` | PK | Tidak | `AUTO_INCREMENT` | Identitas unik catatan pembayaran |
| 2 | `id_pesanan` | `BIGINT UNSIGNED` | FK, UK | Tidak | — | Referensi pesanan (unik untuk relasi 1:1) |
| 3 | `metode_pembayaran` | `ENUM('QRIS','Transfer Bank')` | — | Tidak | — | Metode bayar (MVP hanya mengaktifkan QRIS) |
| 4 | `jumlah_bayar` | `DECIMAL(12,2)` | — | Tidak | — | Total tagihan (`total_harga + biaya_kirim`) |
| 5 | `status_pembayaran` | `ENUM('Menunggu Pembayaran','Sudah Dibayar','Gagal')` | — | Tidak | `'Menunggu Pembayaran'` | Status verifikasi pembayaran |
| 6 | `waktu_bayar` | `DATETIME` | — | Ya | `NULL` | Waktu pelunasan pembayaran terverifikasi |
| 7 | `referensi_transaksi` | `VARCHAR(100)` | UK | Ya | `NULL` | Kode referensi bukti mutasi QRIS |
| 8 | `created_at` | `TIMESTAMP` | — | Tidak | `CURRENT_TIMESTAMP` | Waktu catatan pembayaran dibuat |
| 9 | `updated_at` | `TIMESTAMP` | — | Tidak | `ON UPDATE CURRENT_TIMESTAMP` | Waktu status pembayaran terakhir diubah |

### Tabel B.8 Struktur Lengkap Tabel `pengiriman` (`ENT-08` — 10 Kolom)

| No | Nama Atribut | Tipe Data | Kunci | Null | Default | Keterangan |
| :---: | :--- | :--- | :---: | :---: | :--- | :--- |
| 1 | `id_pengiriman` | `BIGINT UNSIGNED` | PK | Tidak | `AUTO_INCREMENT` | Identitas unik catatan pengiriman |
| 2 | `id_pesanan` | `BIGINT UNSIGNED` | FK, UK | Tidak | — | Referensi pesanan (unik untuk relasi 1:1) |
| 3 | `metode_pengiriman` | `ENUM('Antar Langsung','Ekspedisi')` | — | Tidak | — | Metode pengantaran pesanan |
| 4 | `nama_ekspedisi` | `VARCHAR(50)` | — | Ya | `NULL` | Nama jasa ekspedisi (J&T, JNE, SiCepat) |
| 5 | `no_resi` | `VARCHAR(50)` | — | Ya | `NULL` | Nomor resi untuk pelacakan di `cekresi.com` |
| 6 | `alamat_tujuan` | `TEXT` | — | Tidak | — | *Snapshot* nama, no. HP, & alamat tujuan saat *checkout* |
| 7 | `biaya_kirim` | `DECIMAL(12,2)` | — | Tidak | `0.00` | Ongkos kirim (`0.00` jika Antar Langsung) |
| 8 | `status_pengiriman` | `ENUM('Menunggu Bayar','Menunggu Kemas','Sedang Dikemas','Diserahkan ke Kurir','Dalam Perjalanan','Sedang Diantar','Diterima Pelanggan')` | — | Tidak | `'Menunggu Bayar'` | Status progres pengiriman pesanan |
| 9 | `created_at` | `TIMESTAMP` | — | Tidak | `CURRENT_TIMESTAMP` | Waktu catatan pengiriman dibuat |
| 10 | `updated_at` | `TIMESTAMP` | — | Tidak | `ON UPDATE CURRENT_TIMESTAMP` | Waktu status/resi terakhir diubah |

---

## B.2 Pemetaan *Primary Key*, *Foreign Key*, Kardinalitas, dan Aturan `ON DELETE`

**Tabel B.9 Pemetaan Kunci dan Integritas Referensial 8 Tabel Inti**

| Tabel | *Primary Key* | *Foreign Key* | Tabel Referensi | Kardinalitas | Aturan `ON DELETE` |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `admin` | `id_admin` | — | — | Tabel Induk | — |
| `pelanggan` | `id_pelanggan` | — | — | Tabel Induk | — |
| `produk` | `id_produk` | — | — | Tabel Induk | — |
| `keranjang` | `id_keranjang` | `id_pelanggan`; `id_produk` | `pelanggan (id_pelanggan)`; `produk (id_produk)` | *Many to One*; *Many to One* | `CASCADE`; `RESTRICT` |
| `pesanan` | `id_pesanan` | `id_pelanggan`; `id_admin` | `pelanggan (id_pelanggan)`; `admin (id_admin)` | *Many to One*; *Many to One* (opsional) | `RESTRICT`; `SET NULL` |
| `detail_pesanan` | `id_detail` | `id_pesanan`; `id_produk` | `pesanan (id_pesanan)`; `produk (id_produk)` | *Many to One*; *Many to One* | `CASCADE`; `RESTRICT` |
| `pembayaran` | `id_pembayaran` | `id_pesanan` | `pesanan (id_pesanan)` | *One to One* | `CASCADE` |
| `pengiriman` | `id_pengiriman` | `id_pesanan` | `pesanan (id_pesanan)` | *One to One* | `CASCADE` |

---

## B.3 Catatan Tabel Sistem Pendukung Bawaan Laravel

Pada implementasi fisik database `kopi_gentala` (Batch 2 migrasi tanggal 23 November 2026), terdapat **4 tabel sistem bawaan Laravel 12** selain 8 entitas bisnis inti di atas, sehingga total tabel fisik pada database berjumlah **12 tabel**:

| No | Nama Tabel | Kategori | Jumlah Kolom | Fungsi Utama dalam Sistem |
| :---: | :--- | :--- | :---: | :--- |
| 9 | `migrations` | Sistem Laravel | 3 | Mencatat riwayat 10 berkas migrasi database (Batch 1 dan Batch 2) yang telah dijalankan tim. |
| 10 | `sessions` | Sistem Laravel | 6 | Menyimpan data sesi autentikasi pelanggan dan admin (`SESSION_DRIVER=database`, `NFR-01`). |
| 11 | `cache` | Sistem Laravel | 3 | Menyimpan data *cache* aplikasi Laravel untuk mempercepat pembacaan data sementara. |
| 12 | `cache_locks` | Sistem Laravel | 3 | Mengatur mekanisme penguncian atomik saat proses *caching* berlangsung. |

