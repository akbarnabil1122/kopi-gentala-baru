# 4.1.3 Matriks CRUD Data × Proses

Agar setiap entitas jelas siapa yang membuat, membaca, mengubah, dan menghapusnya, perlu dibuat pemetaan operasi Create (C), Read (R), Update (U), dan Delete (D) terhadap proses bisnis utama sistem. Pemetaan pada Tabel 4.2 menghubungkan ENT-01 sampai ENT-08 dengan tujuh proses yang mewakili kebutuhan fungsional FR-01 sampai FR-17, sekaligus memastikan tidak ada tabel yang dibiarkan kosong atau diubah oleh pihak yang tidak berhak.

**Tabel 4.2 Matriks CRUD Entitas Data terhadap Proses Bisnis Target Kopi Gentala**

| Entitas \ Proses | P1 Reg. & Login Pelanggan (FR-01–03) | P2 Login Admin & MFA (FR-02,03, NFR-02) | P3 Katalog & Detail Produk (FR-04–06) | P4 Kelola Keranjang (FR-07) | P5 Checkout & Buat Pesanan (FR-08,11,12) | P6 Verif. Bayar, Pesanan & Resi (FR-09,10,13–15) | P7 Kelola Produk & Dashboard (FR-16,17) |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| ENT-01 (`admin`) | | R | | | | R | R |
| ENT-02 (`pelanggan`) | C, R, U | | | R | R, U | R | R |
| ENT-03 (`produk`) | | | R | R | R, U | R | C, R, U, D* |
| ENT-04 (`keranjang`) | | | | C, R, U, D | R, D | | R |
| ENT-05 (`pesanan`) | | | | | C, R | R, U | R |
| ENT-06 (`detail_pesanan`) | | | | | C, R | R | R |
| ENT-07 (`pembayaran`) | | | | | C, R | R, U* | R |
| ENT-08 (`pengiriman`) | | | | | C, R | R, U | R |

Pada Tabel 4.2, ada beberapa perlakuan khusus yang perlu diperhatikan. Operasi U pada ENT-02 di proses P1 digunakan untuk mencatat `failed_login_attempts` dan `locked_until`, sedangkan di proses P5 berfungsi mengisi kolom `alamat` bila masih kosong saat pelanggan pertama kali checkout. Pada proses P5 pula, operasi U terhadap ENT-03 langsung memotong jumlah stok di dalam satu transaksi database. Untuk tanda D* pada ENT-03 di proses P7, baris produk hanya benar-benar dihapus bila belum pernah masuk ke `detail_pesanan` maupun `keranjang`; jika sudah pernah dipesan, sistem cukup mengubah `status_aktif` menjadi `0` supaya laporan lama tetap utuh. Sementara itu, tanda U* pada ENT-07 di proses P6 menunjukkan rencana pembaruan `status_pembayaran`, `waktu_bayar`, dan `referensi_transaksi` saat admin memverifikasi pembayaran (FR-13), yang kesesuaian penerapannya pada kode aplikasi dibahas secara jujur di Bab 7.1.

Jika ditelusuri lebih lanjut bersama Bab 2.3, Bab 4.2, dan Bab 6.4, tujuh proses pada Tabel 4.2 menjaga rantai keterlacakan BR → FR/NFR → ENT/APP → TC tetap menyambung sampai tahap pengujian. Proses P1 dan P2 menghubungkan kebutuhan BR-02 serta BR-06 ke entitas ENT-01 dan ENT-02 pada modul APP-01 dan APP-07 yang diuji melalui TC-01, TC-05, dan TC-09. Proses P3 mengaitkan BR-01 ke ENT-03 pada APP-02 (TC-06), sementara proses P4 dan P5 meneruskan BR-02 dan BR-03 ke entitas ENT-02 s.d. ENT-08 melalui APP-03, APP-04, serta APP-05 (TC-07). Di sisi layanan lanjutan dan pengelola, proses P6 menghubungkan BR-03, BR-04, dan BR-05 ke ENT-05 s.d. ENT-08 lewat APP-06 dan APP-10 (TC-03 serta TC-08), sedangkan proses P7 menghubungkan BR-05 ke pembacaan lintas entitas dan pengelolaan ENT-03 melalui APP-08 serta APP-09 (TC-02 dan TC-04).
