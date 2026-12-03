<?php

namespace App\Console\Commands;

use App\Services\PembatalanPesanan;
use Illuminate\Console\Command;

class BatalkanPesananKedaluwarsa extends Command
{
    protected $signature = 'pesanan:batalkan-kedaluwarsa';

    protected $description = 'Membatalkan pesanan yang belum dibayar melewati batas waktu pembayaran';

    public function handle(): int
    {
        $jumlah = PembatalanPesanan::jalankan();
        $this->info("{$jumlah} pesanan dibatalkan.");

        return self::SUCCESS;
    }
}