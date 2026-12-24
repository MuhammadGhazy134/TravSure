<?php

namespace App\Http\Controllers;

use App\Models\DataInformasiPusatBantuan;
use App\Models\InformasiKontakCustomerService;
use Illuminate\Http\Request;

/**
 * Sesuai Robustness Diagram "Pusat Bantuan" (Gambar 31) dan Sequence Diagram (Gambar 32).
 * Sebelumnya FaqController::index().
 *
 * Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
 */
class ProsesPermintaanPembukaanTampilanPusatBantuan extends Controller
{
    public function memprosesTampilanPusatBantuan(Request $request)
    {
        // 1.1.1 Load Template Pusat Bantuan
        $query = DataInformasiPusatBantuan::query();

        // 2.1.1.2.1 Cari informasi Cara Pemesanan (pencarian umum)
        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->cari . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->cari . '%');
            });
        }

        $faqs = $query->orderBy('kategori')->get();

        $pusatBantuan = InformasiKontakCustomerService::first();

        return view('buyer.faq.index', compact('faqs', 'pusatBantuan'));
    }
}