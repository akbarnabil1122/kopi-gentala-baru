<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class PembatalanPesanan
{
    public static function menit(): int
    {
        return max(1, (int) config('kopigentala.batas_bayar_menit', 30));
    }

    /** Membatalkan semua pesanan yang melewati batas waktu pembayaran. Mengembalikan jumlah yang dibatalkan. */
    public static function jalankan(): int
    {
        $batas = now()->subMinutes(self::menit());

        $idKedaluwarsa = Pesanan::where('status_pesanan', 'Pesanan Masuk')
            ->where('tanggal_pesanan', '<=', $batas)
            ->whereHas('pembayaran', fn ($q) => $q->where('status_pembayaran', 'Menunggu Pembayaran'))
            ->pluck('id_pesanan');

        $jumlah = 0;

        foreach ($idKedaluwarsa as $id) {
            if (self::batalkan((int) $id)) {
                $jumlah++;
            }
        }

        return $jumlah;
    }

    private static function batalkan(int $idPesanan): bool
    {
        return DB::transaction(function () use ($idPesanan) {
            $pesanan = Pesanan::lockForUpdate()->find($idPesanan);
            $bayar = Pembayaran::lockForUpdate()->where('id_pesanan', $idPesanan)->first();

            // Periksa ulang di dalam transaksi: admin mungkin baru saja memverifikasi pembayaran.
            if (! $pesanan || ! $bayar
                || $pesanan->status_pesanan !== 'Pesanan Masuk'
                || $bayar->status_pembayaran !== 'Menunggu Pembayaran') {
                return false;
            }

            foreach ($pesanan->detail as $d) {
                \App\Models\Produk::where('id_produk', $d->id_produk)->increment('stok', $d->jumlah);
            }

            $pesanan->update(['status_pesanan' => 'Dibatalkan']);
            $bayar->update(['status_pembayaran' => 'Gagal']);

            return true;
        });
    }
}