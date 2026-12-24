<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
/**
 * Nama     : Muhammad Rifqi Ahnaf Novanto
 * NRP      : 5026241118
 * Kelas    : PPPL A
 * Use Case : UC-20 - Melihat Dashboard Seller
 */
class SellerDashboardController extends Controller
{
    public function showSellerDashboard()
    {
        // Memeriksa autentikasi Seller.
        if (!Auth::guard('seller')->check()) {
            return redirect()->route('seller.login');
        }

        // 1. Mengidentifikasi Akun Seller.
        $seller = Auth::guard('seller')->user();

        $sellerId = $seller->id_akun_seller;

        $now = now('Asia/Jakarta');

        // Batas waktu hari ini dalam zona waktu penyimpanan.
        $zonaDatabase = config('app.timezone', 'UTC');

        $awalHari = $now->copy()
            ->startOfDay()
            ->setTimezone($zonaDatabase);

        $akhirHari = $now->copy()
            ->addDay()
            ->startOfDay()
            ->setTimezone($zonaDatabase);

        // Query pemesanan khusus Seller yang login.
        $pesanan = DB::table('pemesanan_travel as p')
            ->join(
                'jadwal_travel as j',
                'p.id_jadwal',
                '=',
                'j.id_jadwal'
            )
            ->where('j.id_akun_seller', $sellerId);

        // 2. Mengambil Jumlah Booking Hari Ini.
        $bookingHariIni = (clone $pesanan)
            ->where('p.tanggal_pemesanan', '>=', $awalHari)
            ->where('p.tanggal_pemesanan', '<', $akhirHari)
            ->count();

        // Mengambil Pesanan Terbaru.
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

        // Entity Paket pada CDR belum tersedia
        // dalam skema database TravSure saat ini.

        // 3. Mengambil Jumlah Driver Aktif.
        // Sementara didefinisikan sebagai driver tersedia.
        $driverAktif = DB::table('driver')
            ->where('id_akun_seller', $sellerId)
            ->where('status_ketersediaan', 'tersedia')
            ->count();

        // 4. Mengambil Jumlah Trip Aktif.
        // Status berlangsung perlu disepakati kelompok.
        $tripAktif = DB::table('perjalanan as t')
            ->join(
                'jadwal_travel as j',
                't.id_jadwal',
                '=',
                'j.id_jadwal'
            )
            ->where('j.id_akun_seller', $sellerId)
            ->where('t.status_perjalanan', 'berlangsung')
            ->count();

        // Informasi tambahan: total pesanan.
        $totalPesanan = (clone $pesanan)
            ->count();

        // Informasi tambahan: pesanan bulan ini.
        $pesananBulanIni = (clone $pesanan)
            ->whereBetween('p.tanggal_pemesanan', [
                $now->copy()
                    ->startOfMonth()
                    ->setTimezone($zonaDatabase),
                $now->copy()
                    ->endOfMonth()
                    ->setTimezone($zonaDatabase),
            ])
            ->count();

        // Informasi tambahan: jadwal belum berangkat.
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

        // Informasi tambahan: rata-rata ulasan.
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

        // Informasi tambahan: notifikasi operasional.
        $notifikasiOperasional = DB::table('notifikasi')
            ->where('id_akun_seller', $sellerId)
            ->orderByDesc('id_notifikasi')
            ->limit(5)
            ->get();

        // 5. Mengirim Data Ringkasan Operasional.
        return view('seller.dashboard.index', compact(
            'seller',
            'bookingHariIni',
            'pesananTerbaru',
            'driverAktif',
            'tripAktif',
            'totalPesanan',
            'pesananBulanIni',
            'jadwalAktif',
            'rataRataUlasan',
            'notifikasiOperasional'
        ));
    }
}
