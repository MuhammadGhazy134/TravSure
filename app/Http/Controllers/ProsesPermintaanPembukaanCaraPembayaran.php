<?php

namespace App\Http\Controllers;

use App\Models\DataInformasiPusatBantuan;

/**
 * Sesuai Robustness Diagram "Pusat Bantuan" - cabang "Cara Pembayaran".
 * Sebelumnya hanya link ke halaman kontak, sekarang punya halaman sendiri.
 *
 * Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
 */
class ProsesPermintaanPembukaanCaraPembayaran extends Controller
{
    public function memprosesTampilanPusatBantuanCaraPembayaran()
    {
        // 2.3.1.2.1 Ambil detail Data Informasi Cara Pembayaran
        $panduan = DataInformasiPusatBantuan::where('kategori', 'pembayaran')->get();

        return view('buyer.faq.pembayaran', compact('panduan'));
    }
}