<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Memeriksa autentikasi Seller.
        if (!Auth::guard('seller')->check()) {
            return redirect()->route('seller.login');
        }

        $seller = Auth::guard('seller')->user();

        $sellerId = $seller->id_akun_seller;

        $now = now('Asia/Jakarta');

        // Query pemesanan khusus Seller yang sedang login.
        $pesanan = DB::table('pemesanan_travel as p')
            ->join(
                'jadwal_travel as j',
                'p.id_jadwal',
                '=',
                'j.id_jadwal'
            )
            ->where('j.id_akun_seller', $sellerId);

        // Menghitung total pesanan.
        $totalPesanan = (clone $pesanan)
            ->count();

        // Menghitung pesanan bulan ini.
        $pesananBulanIni = (clone $pesanan)
            ->whereBetween('p.tanggal_pemesanan', [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
            ])
            ->count();

        // Menghitung jadwal yang belum berangkat.
        $jadwalAktif = DB::table('jadwal_travel')
            ->where('id_akun_seller', $sellerId)
            ->where(function ($query) use ($now) {

                $query
                    ->where(
                        'tanggal_berangkat',
                        '>',
                        $now->toDateString()
                    )
                    ->orWhere(function ($query) use ($now) {

                        $query
                            ->where(
                                'tanggal_berangkat',
                                $now->toDateString()
                            )
                            ->where(
                                'jam_berangkat',
                                '>=',
                                $now->format('H:i:s')
                            );

                    });

            })
            ->count();

        // Menghitung driver yang tersedia.
        $driverAktif = DB::table('driver')
            ->where('id_akun_seller', $sellerId)
            ->where('status_ketersediaan', 'tersedia')
            ->count();

        // Menghitung rata-rata ulasan Seller.
        $rataRataUlasan = DB::table('testimoni as t')
            ->join(
                'pemesanan_travel as p',
                't.id_pemesanan',
                '=',
                'p.id_pemesanan'
            )
            ->join(
                'jadwal_travel as j',
                'p.id_jadwal',
                '=',
                'j.id_jadwal'
            )
            ->where('j.id_akun_seller', $sellerId)
            ->avg('t.rating');

        // Mengambil lima pesanan terbaru.
        $pesananTerbaru = (clone $pesanan)
            ->join(
                'akun_buyer as b',
                'p.id_akun_buyer',
                '=',
                'b.id_akun_buyer'
            )
            ->select(
                'p.id_pemesanan',
                'p.kode_booking',
                'p.status_pemesanan',
                'p.tanggal_pemesanan',
                'b.nama_lengkap',
                'j.kota_asal',
                'j.kota_tujuan',
                'j.jam_berangkat'
            )
            ->orderByDesc('p.tanggal_pemesanan')
            ->orderByDesc('p.id_pemesanan')
            ->limit(5)
            ->get();

        // Mengambil notifikasi khusus Seller.
        $notifikasiOperasional = DB::table('notifikasi')
            ->where('id_akun_seller', $sellerId)
            ->orderByDesc('id_notifikasi')
            ->limit(5)
            ->get();

        // Mengirim seluruh data ke Dashboard Seller.
        return view('seller.dashboard.index', compact(
            'seller',
            'totalPesanan',
            'pesananBulanIni',
            'jadwalAktif',
            'driverAktif',
            'rataRataUlasan',
            'pesananTerbaru',
            'notifikasiOperasional'
        ));
    }
}
