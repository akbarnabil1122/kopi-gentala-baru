**TABEL KEBUTUHAN FUNGSIONAL DAN NONFUNGSIONAL**

| ID | Kebutuhan | Jenis | Asal (BR-xx) | Aktor | Prioritas |
|---|---|---|---|---|---|
| FR-01 | Sistem dapat mendaftarkan akun pelanggan baru dengan mengisi nama, alamat email, nomor telepon, dan kata sandi | Fungsional | BR-02 | Pelanggan | Must |
| FR-02 | Sistem dapat melakukan login dan logout menggunakan email dan kata sandi | Fungsional | BR-02 | Pelanggan, Admin | Must |
| FR-03 | Sistem dapat membedakan hak akses berdasarkan peran pengguna sehingga setiap pengguna hanya mengakses fitur sesuai kewenangannya | Fungsional | BR-02 | Pelanggan, Admin | Must |
| FR-04 | Sistem dapat menampilkan halaman utama berisi profil usaha Kopi Gentala (identitas, deskripsi singkat, informasi produk, dan keunggulan) | Fungsional | BR-01 | Pelanggan | Must |
| FR-05 | Sistem dapat menampilkan katalog produk beserta jenis kopi, harga, deskripsi, rasa, manfaat, dan karakteristik produk | Fungsional | BR-01 | Pelanggan | Must |
| FR-06 | Sistem dapat menampilkan detail produk (foto, harga, rasa, dan keunikan produk) | Fungsional | BR-01 | Pelanggan | Must |
| FR-07 | Sistem dapat menyediakan keranjang belanja untuk memilih produk, menentukan jumlah, dan melihat daftar produk yang akan dipesan | Fungsional | BR-02 | Pelanggan | Must |
| FR-08 | Sistem dapat menyediakan formulir pemesanan online (informasi pesanan dan alamat pengiriman) | Fungsional | BR-02 | Pelanggan | Must |
| FR-09 | Sistem dapat menampilkan status pesanan (Dikemas, Dikirim, Diantar), nama pengantar, dan pelacakan resi yang terintegrasi dengan cekresi.com | Fungsional | BR-02 | Pelanggan | Must |
| FR-10 | Sistem dapat menampilkan riwayat transaksi dan status pesanan pelanggan yang telah login | Fungsional | BR-03 | Pelanggan | Must |
| FR-11 | Sistem dapat menyimpan data pesanan ke database secara terstruktur sehingga admin dapat melihat dan mengelola pesanan masuk | Fungsional | BR-03 | Admin | Must |
| FR-12 | Sistem dapat menampilkan QRIS statis Kopi Gentala sebagai satu-satunya metode pembayaran | Fungsional | BR-05 | Pelanggan | Must |
| FR-13 | Sistem dapat memperbarui status pembayaran setelah admin memverifikasi bukti pembayaran secara manual, dan menghubungkannya dengan pesanan terkait | Fungsional | BR-05 | Admin | Must |
| FR-14 | Sistem dapat menampilkan dan memantau status pesanan (masuk, diproses, dikemas, dikirim) | Fungsional | BR-05 | Admin | Must |
| FR-15 | Sistem dapat mengelola informasi pengiriman (metode pengiriman, nomor resi, status pengiriman) | Fungsional | BR-04 | Admin | Should |
| FR-16 | Sistem dapat menampilkan dashboard terpusat untuk informasi produk, pesanan, pembayaran, dan pengiriman | Fungsional | BR-04 | Admin | Should |
| FR-17 | Sistem dapat menambah produk baru, menambah stok produk, dan menampilkan pencatatan produk | Fungsional | BR-04 | Admin | Should |
| NFR-01 | Kata sandi pengguna disimpan dalam bentuk hash dan data pelanggan, pesanan, serta pembayaran terlindungi dari akses tidak sah | Keamanan | BR-06 | — | Must |
| NFR-02 | Akses administrator dilindungi autentikasi dan verifikasi dua langkah (MFA) | Keamanan | BR-06 | Admin | Must |
| NFR-03 | Antarmuka sederhana, konsisten, dan mudah dipahami tanpa memerlukan kemampuan teknis khusus | Kemudahan Penggunaan | BR-06 | — | Should |
| NFR-04 | Tampilan website menyesuaikan ukuran smartphone, tablet, dan komputer | Responsivitas | BR-06 | — | Must |
| NFR-05 | Sistem memproses permintaan, menampilkan katalog, dan menyimpan pesanan tanpa waktu tunggu berlebihan (halaman katalog termuat ≤ 3 detik) | Kinerja | BR-06 | — | Should |
| NFR-06 | Website dapat diakses melalui internet selama layanan hosting dan jaringan tersedia | Ketersediaan | BR-06 | — | Should |
| NFR-07 | Sistem menjaga konsistensi data produk, pelanggan, pesanan, dan pembayaran dari ketidaksesuaian atau duplikasi | Keandalan Data | BR-06 | — | Must |
| NFR-08 | Sistem menyediakan pencadangan database berkala dan prosedur pemulihan data | Pencadangan & Pemulihan | BR-06 | — | Should |
| NFR-09 | Website dapat diakses melalui Google Chrome, Mozilla Firefox, dan Microsoft Edge tanpa instalasi tambahan | Kompatibilitas | BR-06 | — | Should |
