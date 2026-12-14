# Kamus Data Entitas Utama (`kopi_gentala`)

Ringkasan delapan entitas utama (`ENT-01` s.d. `ENT-08`) beserta pemilik data, sistem pencatat, dan klasifikasi kerahasiaan pada Sistem Informasi Penjualan Kopi Gentala.

## Ringkasan Kamus Data (Tabel 4.1)

| ID | Entitas | Atribut Kunci | Pemilik Data (*Data Owner*) | Sumber / Sistem Pencatat | Klasifikasi |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **ENT-01** | `admin` | **PK:** `id_admin`<br>**UK:** `email`<br>**Atribut:** `nama_admin`, `password_hash`, `mfa_enabled`, `mfa_secret`, `failed_login_attempts`, `locked_until` | Pemilik Kopi Gentala | `AdminSeeder` / Modul Autentikasi Admin | Rahasia |
| **ENT-02** | `pelanggan` | **PK:** `id_pelanggan`<br>**UK:** `email`<br>**Atribut:** `nama_pelanggan`, `no_telepon`, `password_hash`, `alamat`, `failed_login_attempts`, `locked_until` | Pelanggan & Pemilik Kopi Gentala | Registrasi Pelanggan & Checkout Website | Rahasia (Data Pribadi UU PDP) |
| **ENT-03** | `produk` | **PK:** `id_produk`<br>**Atribut:** `nama_produk`, `jenis_kopi`, `ukuran_kemasan`, `harga`, `harga_modal`, `stok`, `status_aktif` | Pemilik & Staf Operasional (Admin) | `ProdukSeeder` & Modul Manajemen Produk Admin | Publik (katalog); Rahasia/Internal (`harga_modal`) |
| **ENT-04** | `keranjang` | **PK:** `id_keranjang`<br>**FK+UK\*:** `id_pelanggan`, `id_produk`<br>**Atribut:** `jumlah` | Pelanggan | Modul Keranjang Belanja Website | Internal |
| **ENT-05** | `pesanan` | **PK:** `id_pesanan`<br>**FK:** `id_pelanggan`, `id_admin` (opsional)<br>**Atribut:** `tanggal_pesanan`, `total_harga`, `status_pesanan`, `catatan` | Pemilik & Staf Operasional (Admin) | Modul Checkout & Pengelolaan Pesanan | Internal |
| **ENT-06** | `detail_pesanan` | **PK:** `id_detail`<br>**FK:** `id_pesanan`, `id_produk`<br>**Atribut:** `jumlah`, `harga_satuan`, `subtotal` | Pemilik & Staf Operasional (Admin) | Modul Checkout Website (Transaksi Atomik) | Internal |
| **ENT-07** | `pembayaran` | **PK:** `id_pembayaran`<br>**FK+UK:** `id_pesanan`<br>**UK:** `referensi_transaksi`<br>**Atribut:** `metode_pembayaran`, `jumlah_bayar`, `status_pembayaran`, `waktu_bayar` | Pemilik & Staf Operasional (Admin) | Modul Checkout & Verifikasi Pembayaran | Rahasia |
| **ENT-08** | `pengiriman` | **PK:** `id_pengiriman`<br>**FK+UK:** `id_pesanan`<br>**Atribut:** `metode_pengiriman`, `nama_ekspedisi`, `no_resi`, `alamat_tujuan`, `biaya_kirim`, `status_pengiriman` | Pemilik, Staf Operasional (Admin) & Pelanggan | Modul Checkout & Pengelolaan Pengiriman Admin | Rahasia (`alamat_tujuan`); Internal (status & resi) |

> **Catatan:** Pada implementasi Laravel 12, terdapat tambahan 4 tabel sistem bawaan framework (`migrations`, `sessions`, `cache`, dan `cache_locks`) sehingga total fisik pada database berjumlah 12 tabel.

---

## Kebijakan Keamanan & Privasi Data (UU PDP)

1. **Enkripsi Kredensial:** Kolom `password_hash` pada `ENT-01` dan `ENT-02` dienkripsi menggunakan *hashing* **bcrypt** (awalan `$2y$`) sehingga kata sandi asli tidak pernah tersimpan di basis data.
2. **Isolasi Data Sensitif:** Kolom `harga_modal` pada `ENT-03` hanya diakses oleh dashboard administrator untuk perhitungan profit dan tidak pernah dikirim ke tampilan pelanggan.
3. **Isolasi Akses Pelanggan:** Pembacaan data `keranjang`, `pesanan`, `pembayaran`, dan `pengiriman` pada sisi pelanggan selalu disaring berdasarkan `id_pelanggan` sesi aktif agar transaksi tidak bocor ke akun lain.
4. **Kepatuhan UU No. 27 Tahun 2022 (UU PDP):** Seluruh dataset catatan operasional mitra periode 1 Oktober–17 November 2026 (191 baris) telah melewati proses penyamaran identitas (*pseudonymization*) sebelum dipakai untuk pengujian dan dokumentasi.
