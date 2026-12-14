# UAT-ADMIN

| **ID** | **Skenario Uji** | **Menguji FR** | **Hasil yang Diharapkan** |
|:---|:---|:---|:---|
| TC-01 | Masuk ke halaman Dashboard Admin menggunakan akun pengelola dan selesaikan verifikasi kode OTP (MFA). | FR-02, FR-03 | Admin berhasil lolos login dan verifikasi 6 digit OTP, kemudian masuk ke halaman Beranda Dashboard. Lulus tanpa bantuan dan dalam waktu 1–2 menit. |
| TC-02 | Tambahkan 1 varian produk kopi baru, lalu buka menu edit pada produk Kopi Robusta Bubuk 250g dan tambah stoknya sebanyak 5 pcs melalui pop-up. | FR-17 | Produk baru tersimpan dan tampil di katalog; pop-up kelola stok muncul dan jumlah stok terbaru langsung terbarui di tabel produk. Lulus tanpa bantuan dan dalam waktu 3–5 menit. |
| TC-03 | Buka menu Pesanan, verifikasi pembayaran manual QRIS untuk pesanan masuk terbaru, ubah statusnya menjadi Dikirim, lalu masukkan jasa ekspedisi dan nomor resinya. | FR-13, FR-14, FR-15 | Status pembayaran berubah menjadi Sudah Dibayar, status pesanan berubah lewat dropdown (Dikemas/Dikirim/Diantar), dan nomor resi tersimpan. Lulus tanpa bantuan dan dalam waktu 2–3 menit. |
| TC-04 | Buka halaman Beranda Dashboard, cek notifikasi pesanan masuk, lalu bacakan total penjualan bulan ini, jumlah produk terjual, dan keuntungan bulan berjalan. | FR-16 | Admin mudah memahami ringkasan metrik penjualan, profit bulanan, dan notifikasi pesanan masuk sesuai data transaksi terbaru. 100% sesuai database (KPI-3). |
