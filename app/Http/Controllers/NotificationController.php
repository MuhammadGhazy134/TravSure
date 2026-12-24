<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * NotificationController.
 *
 * Melayani Melihat Notifikasi Buyer (Gambar 43-44) dan Melihat Notifikasi
 * Seller (Gambar 64-65) lewat satu method, dibedakan lewat parameter route
 * $aktor (bukan menebak dari sesi).
 *
 * Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
 */
class NotificationController extends Controller
{
    public function teruskanPermintaanAmbilDaftarNotifikasi(Request $request, string $aktor = 'buyer')
    {
        // Seller/buyer belum login -> arahkan ke login sesuai aktornya,
        // bukan ke buyer.login (ini bug lama).
        if (! Auth::guard($aktor)->check()) {
            return redirect()->route($aktor . '.login');
        }

        $akunId = Auth::guard($aktor)->id();
        $filter = null;

        $query = Notifikasi::query();

        if ($aktor === 'buyer') {
            $query->where('id_akun_buyer', $akunId);

            $filter = $request->query('filter', 'semua');

            if ($filter === 'transaksi') {
                $query->whereNotNull('id_pemesanan');
            } elseif ($filter === 'perjalanan') {
                $query->whereNull('id_pemesanan');
            }
        } else {
            $query->where('id_akun_seller', $akunId);
        }

        $notifikasi = $query->latest('id_notifikasi')->get()->map(function ($item) {
            // Sesuai storyboard "Notifikasi Buyer" (Gambar 42): tiap kartu
            // punya label kategori dan, kalau terkait pemesanan, tautan ke
            // halaman pesanan. Belum ada label waktu karena tabel notifikasi
            // belum punya kolom waktu_notifikasi.
            $item->kategori_label = $item->id_pemesanan ? 'Transaksi' : 'Perjalanan';

            return $item;
        });

        return view($aktor . '.notifications.index', compact('notifikasi', 'filter'));
    }
}