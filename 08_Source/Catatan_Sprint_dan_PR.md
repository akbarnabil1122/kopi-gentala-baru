# Catatan Sprint & Riwayat Pengembangan (Bagian Programmer)

- **Peran:** Programmer (`Akbar Nabil Fikri` / `F1E124058`)
- **Rujukan Laporan:** Bab 5.3 (Catatan Sprint)

---

## 1. Ringkasan Sprint Pengembangan

| Sprint | Periode | Fokus Fitur | *Commit* / PR Utama | Status |
|---|---|---|---|---|
| **Sprint 1** | 22–24 November 2026 | Fondasi arsitektur Laravel 12 MVC, integrasi skema migrasi & seeder, autentikasi pelanggan/admin dengan *guard* terpisah (`PR #2`), katalog produk (`PR #4`), keranjang, dan *checkout* transaksional (`DB::transaction` + `lockForUpdate`). | `23729a4`, `PR #2`, `PR #4` | Selesai (MVP) |
| **Sprint 2** | 30 November – 5 Desember 2026 | Penyesuaian seluruh antarmuka pelanggan mengikuti desain Figma (Navbar/Footer, Beranda, Produk & Detail, Keranjang, Checkout, Akun Saya, Login/Daftar ringkas `PR #15`), integrasi peta Google Maps beranda, serta layanan pembatalan otomatis pesanan 30 menit (`PR #16`). | `8105c0c`, `565c9bf`, `36143a3`, `0920c05`, `dbcd6ae`, `268418f`, `6e3b94c` (`PR #15`), `123abd8` (`PR #16`) | Selesai (MVP) |

---

## 2. Daftar *Commit* Utama Bagian Programmer (`akbarnabil1122`)

- `23729a4` — *Replace project with latest Kopi Gentala version*
- `8105c0c` — *feat: navbar, footer, dan aset sesuai desain Figma*
- `565c9bf` — *feat: halaman Beranda sesuai desain Figma*
- `36143a3` — *feat: halaman Produk dan Detail Produk sesuai desain Figma*
- `0920c05` — *feat: halaman Keranjang sesuai desain Figma*
- `dbcd6ae` — *feat: halaman Checkout sesuai desain Figma*
- `268418f` — *feat: halaman Akun Saya sesuai desain Figma*
- `6e3b94c` — *feat: halaman Login dan Daftar sesuai desain Figma* (`PR #15`)
- `123abd8` — *feat: peta Google Maps pada alamat dan pembatalan otomatis pesanan tidak dibayar 30 menit* (`PR #16`)
