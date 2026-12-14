# UAT-ADMIN

| **ID** | **Skenario Uji** | **Menguji FR** | **Hasil yang Diharapkan** |
|:---|:---|:---|:---|
| TC-01 | Masuk ke halaman Dashboard Admin menggunakan akun pengelola dan selesaikan verifikasi kode OTP (MFA). | FR-02, FR-03 | Admin berhasil lolos login dan verifikasi 6 digit OTP, kemudian masuk ke halaman Beranda Dashboard. Lulus tanpa bantuan dan dalam waktu 1–2 menit. |
| TC-02 | Tambahkan 1 varian produk kopi baru, lalu buka menu edit pada produk Kopi Robusta Bubuk 250g dan tambah stoknya sebanyak 5 pcs melalui pop-up. | FR-17 | Produk baru tersimpan dan tampil di katalog; pop-up kelola stok muncul dan jumlah stok terbaru langsung terbarui di tabel produk. Lulus tanpa bantuan dan dalam waktu 3–5 menit. |
| TC-03 | Buka menu Pesanan, verifikasi pembayaran manual QRIS untuk pesanan masuk terbaru, ubah statusnya menjadi Dikirim, lalu masukkan jasa ekspedisi dan nomor resinya. | FR-13, FR-14, FR-15 | Status pembayaran berubah menjadi Sudah Dibayar, status pesanan berubah lewat dropdown (Dikemas/Dikirim/Diantar), dan nomor resi tersimpan. Lulus tanpa bantuan dan dalam waktu 2–3 menit. |
| TC-04 | Buka halaman Beranda Dashboard, cek notifikasi pesanan masuk, lalu bacakan total penjualan bulan ini, jumlah produk terjual, dan keuntungan bulan berjalan. | FR-16 | Admin mudah memahami ringkasan metrik penjualan, profit bulanan, dan notifikasi pesanan masuk sesuai data transaksi terbaru. 100% sesuai database (KPI-3). |

## UAT Pelanggan

| ID | Skenario Uji | Menguji FR | Hasil yang Diharapkan |
|---|---|---|---|
| TC-05 | Silakan buat akun pelanggan baru menggunakan data Anda, lalu masuk (*login*) ke dalam website Kopi Gentala. | FR-01, FR-02, FR-03 | Responden berhasil mendaftar, masuk ke akun tanpa error, dan diarahkan ke halaman pelanggan. Lulus tanpa bantuan dan dalam waktu 1–2 menit. |
| TC-06 | Cari produk Kopi Robusta Bubuk 250g dan Biji Kopi Robusta 500g, lalu sebutkan harga, karakteristik rasa, serta manfaat salah satu produk tersebut. | FR-05, FR-06 | Responden dapat membuka katalog dan halaman detail produk serta menemukan informasi harga, rasa, manfaat, dan keunikan kopi dengan tepat. Lulus tanpa bantuan dan dalam waktu 1–2 menit. |
| TC-07 | Pesan 2 bungkus Kopi Robusta Bubuk 250g, ubah jumlah di keranjang, isi alamat pengiriman, lalu lanjutkan hingga muncul kode pembayaran QRIS Kopi Gentala. | FR-07, FR-08, FR-11, FR-12 | Produk masuk keranjang, subtotal/total otomatis akurat, formulir alamat terkirim, pesanan tersimpan di database, dan QRIS statis beserta instruksi pembayaran tampil. Maksimal 5 menit (KPI-2 dan KN-02). |
| TC-08 | Buka riwayat pesanan Anda, cek status pesanan yang sedang dikirim, salin nomor resinya, dan buka halaman pelacakan paket. | FR-09, FR-10 | Responden menemukan daftar transaksi miliknya, melihat status (Dikemas/Dikirim/Diantar) beserta nomor resi, dan berhasil membuka tautan CekResi.com. Lulus tanpa bantuan dan dalam waktu 30–60 detik. |
| TC-09 | Silakan keluar (*logout*) dari akun Anda setelah selesai berbelanja. | FR-02, FR-03 | Sesi berakhir dan responden tidak lagi dapat membuka halaman riwayat pesanan atau keranjang pribadi tanpa login ulang. Lulus tanpa bantuan dan dalam waktu kurang dari 20 detik. |
