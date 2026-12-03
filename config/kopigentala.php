<?php

return [
    'whatsapp'         => env('WHATSAPP_NUMBER'),
    'email'            => env('KONTAK_EMAIL'),
    'instagram'        => env('KONTAK_INSTAGRAM'),
    'alamat'           => env('KONTAK_ALAMAT'),
    'peta_url'         => env('KONTAK_PETA_URL', 'https://maps.app.goo.gl/uYXVnEvEDFM7ZFQr9'),
    'peta_embed'       => env('PETA_EMBED_URL', 'https://www.google.com/maps?q=-1.6096506,103.577179&hl=id&z=17&output=embed'),
    'shopee_nama'      => env('KONTAK_SHOPEE_NAMA', 'Kopi Gentala'),
    'shopee_url'       => env('KONTAK_SHOPEE_URL'),
    'cek_resi_url'     => env('CEK_RESI_URL'),
    'ongkir_ekspedisi' => (int) env('ONGKIR_EKSPEDISI', 30000),
    'batas_bayar_menit' => (int) env('BATAS_BAYAR_MENIT', 30),
];