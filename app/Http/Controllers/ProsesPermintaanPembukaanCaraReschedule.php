<?php

namespace App\Http\Controllers;

use App\Models\DataInformasiPusatBantuan;

/**
 * Sesuai Robustness Diagram "Pusat Bantuan" - cabang "Cara Reschedule".
 *
 * Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
 */
class ProsesPermintaanPembukaanCaraReschedule extends Controller
{
    public function memprosesTampilanPusatBantuanCaraReschedule()
    {
        // 2.2.1.2.1 Ambil detail Data Informasi Cara Reschedule
        $panduan = DataInformasiPusatBantuan::where('kategori', 'reschedule')->get();

        return view('buyer.faq.reschedule', compact('panduan'));
    }
}