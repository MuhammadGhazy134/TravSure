<?php

namespace App\Http\Controllers;

use App\Models\DataInformasiPusatBantuan;

/**
 * Sesuai Robustness Diagram "Pusat Bantuan" - cabang "Cara Pemesanan".
 *
 * Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
 */
class ProsesPermintaanPembukaanCaraPemesanan extends Controller
{
    public function memprosesTampilanPusatBantuanCaraPemesanan()
    {
        // 2.1.1.2.1 Ambil detail Data Informasi Cara Pemesanan
        $panduan = DataInformasiPusatBantuan::where('kategori', 'pemesanan')->get();

        return view('buyer.faq.booking', compact('panduan'));
    }
}