<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

/**
 * NotificationController.
 *
 * Mengimplementasikan use case:
 * - Melihat Notifikasi Buyer (lihat Gambar 43-44 CDR)
 * - Melihat Notifikasi Seller (lihat Gambar 64-65 CDR)
 *
 * Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
 */
class NotificationController extends Controller
{
    public function buyerIndex(Request $request)
    {
        $buyerId = auth('buyer')->id();

        $query = Notifikasi::where('id_akun_buyer', $buyerId);

        $filter = $request->query('filter', 'semua');

        if ($filter === 'transaksi') {
            $query->whereNotNull('id_pemesanan');
        } elseif ($filter === 'perjalanan') {
            $query->whereNull('id_pemesanan');
        }

        $notifikasi = $query->latest('id_notifikasi')->get();

        return view('buyer.notifications.index', compact('notifikasi', 'filter'));
    }

    public function sellerIndex()
    {
        $sellerId = auth('seller')->id();

        $notifikasi = Notifikasi::where('id_akun_seller', $sellerId)
            ->latest('id_notifikasi')
            ->get();

        return view('seller.notifications.index', compact('notifikasi'));
    }
}