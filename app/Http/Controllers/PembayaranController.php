<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\PembatalanPesanan;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    public function tampil(Pesanan $pesanan)
    {
        abort_unless((int) $pesanan->id_pelanggan === (int) Auth::guard('pelanggan')->id(), 404);

        PembatalanPesanan::jalankan();
        $pesanan->refresh()->load(['detail.produk', 'pembayaran', 'pengiriman']);

        if ($pesanan->status_pesanan === 'Dibatalkan') {
            return view('pembayaran.dibatalkan', compact('pesanan'));
        }

        return view('pembayaran.tampil', compact('pesanan'));
    }
}