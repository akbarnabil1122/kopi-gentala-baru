# 3.2 Bukti Uji Restore Backup Terdokumentasi

## 3.2.1 Ringkasan Pelaksanaan dan Spesifikasi Pengujian

Mekanisme pencadangan database tidak cukup hanya dirancang dalam bentuk skrip, tetapi juga harus dibuktikan lewat uji pemulihan (restore) secara langsung. Pengujian ini dijalankan pada lingkungan lokal XAMPP guna memastikan sistem memenuhi standar keamanan dan pemulihan data KN-07, yaitu pencadangan harian otomatis dengan masa simpan minimal 7 hari dan batas waktu pemulihan (RTO) maksimal 15 menit (dengan target lokal di bawah 5 menit). Melalui pengujian ini, diperiksa apakah file cadangan (`.sql`) benar-benar bisa dipulihkan ke database baru yang kosong dengan cepat tanpa ada tabel maupun data yang hilang. Ringkasan kondisi pengujian disajikan pada Tabel 3.1.

**Tabel 3.1 Ringkasan Parameter Pengujian Aktual Backup dan Restore**

| Parameter Pengujian | Kondisi & Nilai Aktual |
| :--- | :--- |
| Tanggal & Waktu Uji | Senin, 7 Desember 2026 (20:11 - 21:08 WIB) |
| Lingkungan DBMS | MariaDB 10.4.32 (XAMPP) `mysqldump.exe` Ver 10.19 Win64 (AMD64) |
| Database Sumber (Asli) | `kopi_gentala` (12 tabel InnoDB, 2 View, 4 indeks optimasi, 1 Stored Procedure, 61 baris) |
| Database Uji Pemulihan | `kopi_gentala_restore_test` (dibuat kosong dengan charset `utf8mb4`, collation `utf8mb4_unicode_ci`) |
| Direktori & Skrip Backup | `C:\Backup_KopiGentala\backup_kopi_gentala.bat` (penyimpanan dump di `C:\Backup_KopiGentala\db\`) |
| File Backup yang Diuji Restore | `kopi_gentala_2026-12-07_2045.sql` (ukuran 31.196 byte / ±30,46 KB) |
| Otomatisasi & Retensi | Windows Task Scheduler harian pukul 21.00 WIB + hapus otomatis file > 7 hari (`forfiles /d -7`) |
| Target Waktu Pemulihan (RTO) | Lokal < 5 menit \| Standar KN-07 (Hostinger) ≤ 15 menit |

## 3.2.2 Dokumentasi dan Penjelasan Bukti Pengujian Backup dan Restore

### Bukti 1 Kondisi Awal Database Sumber `kopi_gentala` dan Kesiapan Utilitas `mysqldump`
* [bukti_01_kondisi_awal_db.png](./bukti_01_kondisi_awal_db.png)

Sebelum backup dijalankan, dilakukan pengecekan kondisi awal pada database `kopi_gentala` lewat phpMyAdmin dan PowerShell. Dari tampilan phpMyAdmin terlihat 12 tabel aktif menggunakan engine InnoDB dan penyortiran `utf8mb4_unicode_ci`, yang terdiri dari 8 tabel inti (`admin` 1 baris, `pelanggan` 2 baris, `produk` 2 baris, `keranjang` 0 baris, `pesanan` 10 baris, `detail_pesanan` 11 baris, `pembayaran` 10 baris, `pengiriman` 10 baris) serta 4 tabel bawaan Laravel (`migrations` 10 baris, `sessions` 5 baris, `cache` 0 baris, `cache_locks` 0 baris) dengan total 61 baris berukuran 432,0 KB. Pengecekan di terminal juga memastikan `mysqldump.exe` Ver 10.19 Distrib 10.4.32-MariaDB bisa dipakai dengan baik, serta seluruh objek pendukung sudah ada di database, yaitu 12 BASE TABLE, 2 VIEW (`v_laporan_transaksi_lengkap` dan `v_ringkasan_penjualan_bulanan`), 1 Stored Procedure (`sp_verifikasi_pembayaran` dibuat pada 2026-12-07 20:33:42), dan 4 indeks optimasi (`idx_pembayaran_status`, `idx_pengiriman_status`, `idx_pesanan_status`, `idx_pesanan_tanggal`). Ketika dicoba langsung, View `v_ringkasan_penjualan_bulanan` menampilkan omzet bulan 2026-11 sebesar Rp350.000 (profit Rp95.000) dan bulan 2026-12 sebesar Rp125.000 (profit Rp35.000), sedangkan pemanggilan `CALL sp_verifikasi_pembayaran()` berhasil memeriksa seluruh 10 pesanan dengan hasil `NOMINAL SESUAI`.

### Bukti 2 Struktur Direktori Pencadangan dan Konfigurasi Skrip `backup_kopi_gentala.bat`
* [bukti_02_skrip_backup.png](./bukti_02_skrip_backup.png)

Folder pencadangan lokal diletakkan di `C:\Backup_KopiGentala\` menyesuaikan drive yang tersedia di perangkat, berisi folder `db`, file skrip `backup_kopi_gentala.bat` (1.504 byte), dan file `tambah_objek_db.sql` (2.480 byte). Di dalam skrip batch tersebut, perintah `mysqldump` diarahkan ke host `127.0.0.1` untuk database `kopi_gentala` dengan tiga opsi utama, yaitu `--single-transaction` agar hasil backup tabel InnoDB tetap konsisten tanpa mengunci aplikasi, `--routines` supaya Stored Procedure `sp_verifikasi_pembayaran` ikut tersimpan, dan `--triggers` agar seluruh trigger tidak terlewat. Nama file backup diatur otomatis memakai format tanggal dan jam `yyyy-MM-dd_HHmm` lewat PowerShell `Get-Date` supaya tidak terpengaruh perbedaan format tanggal Windows, lalu status hasilnya dicatat ke `backup_log.txt`. Selain itu, perintah `forfiles /d -7` ditambahkan agar file sql yang umurnya lebih dari 7 hari langsung terhapus otomatis sesuai aturan retensi KN-07.

### Bukti 3 Eksekusi Skrip Backup dan Pengukuran Durasi Aktual
* [bukti_03_eksekusi_backup.png](./bukti_03_eksekusi_backup.png)

Skrip `backup_kopi_gentala.bat` kemudian dijalankan melalui PowerShell menggunakan perintah `Measure-Command` untuk melihat berapa lama waktu yang dibutuhkan. Proses berjalan pada Senin, 7 Desember 2026 mulai pukul 20:45:07.62 WIB hingga 20:45:07.95 WIB dan memunculkan pesan `"[OK] Backup BERHASIL! File tersimpan di: C:\Backup_KopiGentala\db\kopi_gentala_2026-12-07_2045.sql"`. Total waktu eksekusi yang tercatat hanya 1,267 detik (1.267,35 milidetik), yang menunjukkan bahwa proses backup berlangsung sangat cepat dan ringan.

### Bukti 4 Verifikasi Keberadaan File Dump `.sql` dan Catatan Log `backup_log.txt`
* [bukti_04_verifikasi_dump_log.png](./bukti_04_verifikasi_dump_log.png)

Setelah skrip selesai dijalankan, isi folder `C:\Backup_KopiGentala\db\` diperiksa untuk memastikan file hasil backup benar-benar terbentuk dan tidak kosong (0 byte). Di dalam folder tersebut terlihat dua file dump dari percobaan tanggal 7 Desember 2026, yaitu `kopi_gentala_2026-12-07_2011.sql` berukuran 24.960 byte (sebelum penambahan View, indeks tambahan, dan Stored Procedure) serta `kopi_gentala_2026-12-07_2045.sql` berukuran 31.196 byte (±30,46 KB) yang sudah memuat seluruh tabel dan objek database secara lengkap. Sementara itu, file `backup_log.txt` (234 byte) juga mencatat kedua proses backup tersebut dengan keterangan waktu dan status SUKSES beserta alamat penyimpanannya.

### Bukti 5 Pembuatan Database Uji Kosong dan Pengujian Restore beserta Pengukuran RTO
* [bukti_05_uji_restore_rto.png](./bukti_05_uji_restore_rto.png)

Tahap berikutnya adalah menguji apakah file backup tadi benar-benar bisa dipulihkan. Pertama, dibuat database baru yang masih kosong bernama `kopi_gentala_restore_test` dengan pengaturan `utf8mb4` dan `utf8mb4_unicode_ci`. Setelah itu, file backup terbaru `kopi_gentala_2026-12-07_2045.sql` diimpor masuk menggunakan perintah CLI `mysql.exe` sambil diukur durasinya lewat `Measure-Command`. Hasilnya, seluruh proses pemulihan selesai hanya dalam 0,584 detik (584,01 milidetik) dengan status `"Exit code restore: 0"` tanpa muncul error sedikit pun. Waktu pemulihan di bawah satu detik ini jauh lebih cepat dibandingkan batas target RTO lokal (< 5 menit) maupun standar KN-07 (≤ 15 menit).

### Bukti 6 Verifikasi Visual 12 Tabel dan 2 View pada Database Restore di phpMyAdmin
* [bukti_06_verifikasi_visual_phpmyadmin.png](./bukti_06_verifikasi_visual_phpmyadmin.png)

Ketika database `kopi_gentala_restore_test` dibuka melalui phpMyAdmin, terlihat seluruh 12 tabel (dari `admin` sampai `sessions`) dan 2 View laporan (`v_laporan_transaksi_lengkap` serta `v_ringkasan_penjualan_bulanan`) kembali muncul lengkap dengan total 14 objek pada tampilan daftar, sekitar 61 baris data, dan ukuran 496,0 KB. Jenis mesin penyimpanan seluruh tabel tetap InnoDB dengan penyortiran `utf8mb4_unicode_ci`, dan pada panel sebelah kiri juga tampil folder Prosedur serta View.

### Bukti 7 Verifikasi Integritas Objek Database (Foreign Key, Indeks, View, dan Stored Procedure)
* [bukti_07_verifikasi_objek_db.png](./bukti_07_verifikasi_objek_db.png)

Agar lebih yakin tidak ada struktur maupun pengaturan yang hilang saat proses restore, dijalankan empat kueri pengecekan di tab SQL phpMyAdmin pada database `kopi_gentala_restore_test`. Kueri pertama memastikan jumlah objek tepat 12 BASE TABLE dan 2 VIEW (selesai dalam 0,0010 detik). Kueri kedua menunjukkan seluruh 8 relasi Foreign Key kembali terpasang lengkap (`detail_pesanan` ke `produk` dan `pesanan`, `keranjang` ke `produk` dan `pelanggan`, `pembayaran` ke `pesanan`, `pengiriman` ke `pesanan`, serta `pesanan` ke `pelanggan` dan `admin`; 0,0009 detik). Kueri ketiga membuktikan Stored Procedure `sp_verifikasi_pembayaran` ikut pulih (tercatat pada pukul 20:46:51 WIB) berkat opsi `--routines`. Terakhir, kueri keempat memastikan keempat indeks optimasi (`idx_pembayaran_status`, `idx_pengiriman_status`, `idx_pesanan_status`, dan `idx_pesanan_tanggal`) kembali aktif seluruhnya (0,0007 detik).

### Bukti 8 Verifikasi Keutuhan Data 100% (Perbandingan Jumlah Baris Asli vs Restore)
* [bukti_08_verifikasi_jumlah_baris.png](./bukti_08_verifikasi_jumlah_baris.png)

Untuk memastikan tidak ada satu pun baris data yang tertinggal atau hilang, jumlah baris pada delapan tabel inti di database asli `kopi_gentala` dibandingkan langsung dengan database hasil restore `kopi_gentala_restore_test` lewat satu kueri perbandingan (dieksekusi dalam 0,0145 detik). Hasilnya memperlihatkan semua tabel memiliki jumlah baris yang sama persis dengan status COCOK 100%, seperti yang tercantum pada Tabel 3.2 berikut.

**Tabel 3.2 Hasil Perbandingan Jumlah Baris 8 Tabel Inti (Asli vs Restore)**

| No | Nama Tabel Inti | Jumlah Baris Asli (`kopi_gentala`) | Jumlah Baris Restore (`kopi_gentala_restore_test`) | Status Verifikasi |
| :---: | :--- | :---: | :---: | :---: |
| 1 | `admin` | 1 | 1 | COCOK 100% |
| 2 | `pelanggan` | 2 | 2 | COCOK 100% |
| 3 | `produk` | 2 | 2 | COCOK 100% |
| 4 | `keranjang` | 0 | 0 | COCOK 100% |
| 5 | `pesanan` | 10 | 10 | COCOK 100% |
| 6 | `detail_pesanan` | 11 | 11 | COCOK 100% |
| 7 | `pembayaran` | 10 | 10 | COCOK 100% |
| 8 | `pengiriman` | 10 | 10 | COCOK 100% |

### Bukti 9 Pengujian Fungsional View Laporan pada Database Hasil Restore
* [bukti_09_uji_view_laporan.png](./bukti_09_uji_view_laporan.png)

Selain memeriksa keberadaan namanya, kedua View laporan pada `kopi_gentala_restore_test` juga langsung dicoba untuk membaca data. Kueri `v_ringkasan_penjualan_bulanan` selesai dalam 0,0015 detik dan menampilkan angka yang sama persis dengan database asli, yaitu periode 2026-11 sebanyak 4 pesanan (5 produk terjual, omzet Rp350.000,00, estimasi profit Rp95.000,00) serta periode 2026-12 sebanyak 2 pesanan (2 produk terjual, omzet Rp125.000,00, estimasi profit Rp35.000,00). Kueri `v_laporan_transaksi_lengkap LIMIT 10` juga berjalan lancar dan menampilkan 10 baris rincian transaksi pelanggan (nama pelanggan, produk Kopi Gentala Biji Kopi Sangrai dan Kopi Bubuk, harga satuan, subtotal, status pesanan, metode pembayaran QRIS, ongkos kirim, hingga status pengiriman) tanpa ada error.

### Bukti 10 Bukti Otomatisasi Penjadwalan Backup Harian melalui Windows Task Scheduler
* [bukti_10_task_scheduler.png](./bukti_10_task_scheduler.png)

Supaya proses backup tidak lupa dijalankan secara manual, skrip `backup_kopi_gentala.bat` sudah didaftarkan ke Windows Task Scheduler dengan nama `Backup_Database_Kopi_Gentala`. Tugas ini berstatus Ready dengan jadwal jalan otomatis setiap hari pukul 21.00 WIB ("At 9:00 PM every day", jadwal berikutnya 12/8/2026 9:00:00 PM). Saat diuji coba lewat Task Scheduler pada 7 Desember 2026 pukul 21:08:21 WIB, muncul hasil `"The operation completed successfully. (0x0)"`, yang menandakan otomatisasi backup harian berjalan normal tanpa kendala izin akses.

## 3.2.3 Rekapitulasi Akhir Hasil Pengujian Backup dan Restore Database

**Tabel 3.3 Rekapitulasi Akhir Pengujian Backup dan Restore Database Kopi Gentala**

| Lingkungan | Aktivitas Pengujian | Durasi Aktual | Hasil Verifikasi | Status |
| :--- | :--- | :--- | :--- | :--- |
| Lokal (XAMPP) | Backup otomatis via `backup_kopi_gentala.bat` | 1,267 detik (1.267,35 ms) | Berkas `kopi_gentala_2026-12-07_2045.sql` (31.196 byte) terbentuk lengkap dan tercatat SUKSES pada `backup_log.txt`. | Teruji & Sesuai |
| Lokal (XAMPP) | Restore ke database kosong `kopi_gentala_restore_test` | 0,584 detik (584,01 ms) Target < 5 menit | Exit code 0; 12 tabel InnoDB, 8 Foreign Key, 4 indeks `idx_*`, 2 View laporan, 1 Stored Procedure, dan seluruh 8 tabel inti pulih COCOK 100%. | Teruji & Sesuai |
| Lokal (XAMPP) | Otomatisasi jadwal harian Windows Task Scheduler | Terjadwal harian pukul 21.00 WIB | Tugas `Backup_Database_Kopi_Gentala` berstatus Ready dengan Last Run Result (`0x0`) pada 7 Desember 2026 pukul 21:08:21 WIB. | Teruji & Sesuai |
| Hostinger (Staging & Produksi) | Backup & Restore via hPanel Daily Backups / Cron Job (`.sql.gz`) | Target ≤ 15 menit (KN-07) | Skrip `backup_hostinger.sh`, kredensial aman `~/.my.cnf` (`chmod 600`), dan prosedur restore `gunzip` sudah siap; pengujian langsung akan dijalankan segera setelah paket hosting diaktifkan oleh mitra. | Rencana (Siap Eksekusi) |

## 3.2.4 Evaluasi Kepatuhan Standar KN-07 dan Kesiapan Operasional

Dari seluruh rangkaian bukti pengujian di atas, bisa dilihat bahwa mekanisme backup dan restore database Kopi Gentala sudah berjalan sesuai kebutuhan non-fungsional KN-06 (keandalan data) serta KN-07 (backup harian dengan masa simpan minimal 7 hari dan batas waktu pemulihan maksimal 15 menit). Di lingkungan lokal XAMPP, jadwal backup harian otomatis sudah terbukti berhasil lewat Windows Task Scheduler (kode 0x0), file cadangan terbentuk utuh dalam 1,267 detik, dan proses pemulihan ke database baru yang kosong hanya memakan waktu 0,584 detik tanpa kehilangan satu baris data maupun relasi pun. Ditambah dengan rencana migrasi data dari catatan lama dan penyamaran data pribadi sesuai UU PDP (KN-09), bagian database Kopi Gentala sudah siap mendukung tahap deployment staging hingga penggunaan nyata bersama Peran 5 (Network/DevOps) begitu layanan Hostinger aktif.
