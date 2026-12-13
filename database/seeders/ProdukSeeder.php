<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_produk' => 'Kopi Gentala – Biji Kopi Sangrai',
                'jenis_kopi' => 'Kopi Roasted',
                'deskripsi' => 'Biji kopi utuh pilihan yang disangrai sempurna untuk menjaga keaslian aroma dan rasa kuat khas Jangkat.',
                'ukuran_kemasan' => 500,
                'harga' => 75000,
                'harga_modal' => 55000,
                'stok' => 70,
                'gambar' => 'produk1.png',
                'status_aktif' => true,
            ],
            [
                'nama_produk' => 'Kopi Gentala – Kopi Bubuk',
                'jenis_kopi' => 'Kopi Bubuk',
                'deskripsi' => 'Kopi bubuk siap seduh yang praktis dengan tekstur halus, menghadirkan kehangatan rasa yang pas di setiap cangkir.',
                'ukuran_kemasan' => 250,
                'harga' => 50000,
                'harga_modal' => 35000,
                'stok' => 50,
                'gambar' => 'produk2.png',
                'status_aktif' => true,
            ],
        ];

        foreach ($data as $produk) {
            Produk::updateOrCreate(
                ['nama_produk' => $produk['nama_produk']],
                $produk
            );
        }
    }
}
