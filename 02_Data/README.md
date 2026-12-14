# 02_Data — Arsitektur Data (Fase C TOGAF ADM)

**Penanggung Jawab:** Octa Rulian Pratama (`F1E124009` — Database)  
**Tahap:** Fase C: Information Systems Architecture (*Architecture Freeze* P13)

---

## Daftar File di Folder Ini

| Nama File | Jenis | Deskripsi |
| :--- | :--- | :--- |
| `README.md` | Dokumen | Ikhtisar Arsitektur Data, spesifikasi DBMS, ringkasan 8 entitas, dan aturan `ON DELETE` |
| [`erd_konseptual.png`](./erd_konseptual.png) | Gambar | Diagram Model Data Konseptual (8 entitas inti dari Use Case) |
| [`erd_logis.png`](./erd_logis.png) | Gambar | Diagram Model Data Logis (MySQL 8 / InnoDB, notasi Crow's Foot) |
| [`kamus_data.md`](./kamus_data.md) | Dokumen | Kamus Data (`ENT-01` s.d. `ENT-08`) dan kebijakan privasi UU PDP |
| [`matriks_crud.md`](./matriks_crud.md) | Dokumen | Matriks CRUD Entitas Data terhadap Proses Bisnis Target (`P1`–`P7`) |
| [`gap_data_dan_etl.md`](./gap_data_dan_etl.md) | Dokumen | Analisis Kesenjangan Data, rencana migrasi ETL, dan anonimisasi dataset |

---

## 1. Gambaran Umum & Spesifikasi Basis Data

Arsitektur Data Sistem Website Kopi Gentala menempatkan satu basis data relasional terpusat sebagai sumber kebenaran tunggal (*single source of truth*) bagi seluruh komponen aplikasi (`APP-01` s.d. `APP-10`).

* **Nama Basis Data:** `kopi_gentala` (lokal) / `u[id]_kopi_gentala` (target produksi Hostinger)
* **RDBMS:** MariaDB 10.4.32 (XAMPP lokal) / MySQL 8.x (target produksi) sesuai **ADR-01**
* **Storage Engine:** `InnoDB` (mendukung integritas *Foreign Key* dan transaksi atomik)
* **Charset & Collation:** `utf8mb4` / `utf8mb4_unicode_ci`
* **Normalisasi:** Bentuk Normal Pertama hingga Ketiga (**1NF–3NF**)
* **Prinsip Arsitektur:** P-01 (Data Terintegrasi), P-02 (Skala UMKM / QRIS Statis), P-03 (Keamanan Peran & UU PDP), P-04 (Integritas Transaksi & Ketahanan Pemulihan)
* **Kebutuhan yang Didukung:** `BR-01` s.d. `BR-06`, `FR-01` s.d. `FR-17`, serta `NFR-01`, `NFR-02`, `NFR-05`, `NFR-07`, dan `NFR-08`

---

## 2. Ringkasan Model Data (Konseptual & Logis)

* **Model Data Konseptual** → lihat file [`erd_konseptual.png`](./erd_konseptual.png)  
  Memetakan delapan entitas bisnis utama dari diagram *use case* secara ringkas agar hubungan antarbagian mudah dipahami.
* **Model Data Logis** → lihat file [`erd_logis.png`](./erd_logis.png)  
  Merinci seluruh kolom, tipe data MySQL 8 / InnoDB, *Primary Key* (`PK`), *Foreign Key* (`FK`), *Unique Key* (`UK`), serta notasi kardinalitas Crow's Foot.

### Pembagian 8 Entitas Inti

1. **Kelompok Tabel Master (`admin` / ENT-01, `pelanggan` / ENT-02, `produk` / ENT-03)**  
   Seluruh `PK` bertipe `BIGINT UNSIGNED AUTO_INCREMENT` (kompatibel penuh dengan Eloquent Laravel). Tabel `admin` dan `pelanggan` menyimpan kata sandi di `password_hash` beserta kolom `failed_login_attempts` dan `locked_until` (ditambah `mfa_enabled` dan `mfa_secret` di `admin`). Tabel `produk` menyimpan katalog (`jenis_kopi` ENUM `'Kopi Bubuk'`, `'Kopi Roasted'`), `harga_modal` (khusus perhitungan profit dashboard admin), dan `status_aktif`.
2. **Tabel Keranjang (`keranjang` / ENT-04)**  
   Menghubungkan `pelanggan` (`1..0..N`) dan `produk` (`1..0..N`) dengan *Composite Unique Key* pada `(id_pelanggan, id_produk)` agar produk yang sama tidak tercatat ganda.
3. **Tabel Pesanan & Rinciannya (`pesanan` / ENT-05, `detail_pesanan` / ENT-06)**  
   Relasi `pelanggan` ke `pesanan` bersifat wajib (`1..0..N`), sedangkan `admin` ke `pesanan` opsional (`0..1..0..N`). Relasi *many-to-many* pesanan–produk dipecah melalui `detail_pesanan` yang menyimpan salinan (*snapshot*) `harga_satuan` dan `subtotal` saat transaksi.
4. **Tabel Pembayaran & Pengiriman (`pembayaran` / ENT-07, `pengiriman` / ENT-08)**  
   Berhubungan `1:1` dengan `pesanan` melalui `id_pesanan` (`FK` + `UK`). Tabel `pembayaran` mendukung `ENUM('QRIS', 'Transfer Bank')` dengan aktivasi QRIS statis pada MVP. Tabel `pengiriman` menyimpan `metode_pengiriman` (`'Antar Langsung'`, `'Ekspedisi'`), `nama_ekspedisi`, `no_resi`, `biaya_kirim`, `status_pengiriman`, serta *snapshot* `alamat_tujuan`.

---

## 3. Aturan Penghapusan Data (`ON DELETE`)

| Kebijakan | Kolom Relasi | Tujuan |
| :--- | :--- | :--- |
| **`ON DELETE RESTRICT`** | `pesanan.id_pelanggan`, `detail_pesanan.id_produk`, `keranjang.id_produk` | Mencegah akun pelanggan atau produk yang pernah bertransaksi terhapus permanen |
| **`ON DELETE CASCADE`** | `keranjang.id_pelanggan`, `detail_pesanan.id_pesanan`, `pembayaran.id_pesanan`, `pengiriman.id_pesanan` | Membersihkan baris anak secara otomatis jika induk dihapus agar tidak ada *orphan records* |
| **`ON DELETE SET NULL`** | `pesanan.id_admin` | Menjaga riwayat pesanan pelanggan tetap utuh meskipun akun admin tertentu dihapus |
