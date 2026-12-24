<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
/**
 * Nama     : Muhammad Rifqi Ahnaf Novanto
 * NRP      : 5026241118
 * Kelas    : PPPL A
 * Use Case : UC-13 - Melihat Dashboard Buyer
 */
class DashboardController extends Controller
{
    public function showDashboard()
    {
        // Memeriksa autentikasi Buyer.
        if (!Auth::guard('buyer')->check()) {
            return redirect()->route('buyer.login');
        }

        // 1. Mengambil Informasi Akun Buyer.
        $buyer = Auth::guard('buyer')->user();

        // 2. Mengambil Informasi Profil Buyer.
        $profil = DB::table('profil')
            ->where(
                'id_akun_buyer',
                $buyer->id_akun_buyer
            )
            ->first();

        // Menggunakan nama Profil jika tersedia.
        $namaBuyer = $profil->nama_lengkap
            ?? $buyer->nama_lengkap;

        // Menentukan sapaan berdasarkan waktu WIB.
        $now = now('Asia/Jakarta');
        $jam = $now->hour;

        $sapaan = match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        // 3. Mengambil Informasi Rute dan Jadwal.
        $jadwalAktif = DB::table('jadwal_travel as j')
            ->where(function ($query) use ($now) {

                $query
                    ->where(
                        'j.tanggal_berangkat',
                        '>',
                        $now->toDateString()
                    )
                    ->orWhere(function ($query) use ($now) {

                        $query
                            ->where(
                                'j.tanggal_berangkat',
                                $now->toDateString()
                            )
                            ->where(
                                'j.jam_berangkat',
                                '>=',
                                $now->format('H:i:s')
                            );

                    });

            });

        // Mengambil daftar kota asal.
        $kotaAsal = (clone $jadwalAktif)
            ->distinct()
            ->orderBy('j.kota_asal')
            ->pluck('j.kota_asal');

        // Mengambil daftar kota tujuan.
        $kotaTujuan = (clone $jadwalAktif)
            ->distinct()
            ->orderBy('j.kota_tujuan')
            ->pluck('j.kota_tujuan');

        // Mengambil informasi rute populer.
        $rutePopuler = (clone $jadwalAktif)
            ->leftJoin(
                'pemesanan_travel as p',
                'j.id_jadwal',
                '=',
                'p.id_jadwal'
            )
            ->select(
                'j.kota_asal',
                'j.kota_tujuan'
            )
            ->selectRaw(
                'COUNT(p.id_pemesanan) as jumlah_pesanan'
            )
            ->selectRaw(
                'COUNT(DISTINCT j.id_jadwal) as jumlah_jadwal'
            )
            ->groupBy(
                'j.kota_asal',
                'j.kota_tujuan'
            )
            ->orderByDesc('jumlah_pesanan')
            ->orderBy('j.kota_asal')
            ->orderBy('j.kota_tujuan')
            ->limit(4)
            ->get();

        // 4. Mengirimkan Data Dashboard Buyer.
        return view('buyer.home', compact(
            'buyer',
            'profil',
            'namaBuyer',
            'sapaan',
            'kotaAsal',
            'kotaTujuan',
            'rutePopuler'
        ));
    }
}
