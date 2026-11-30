<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Memeriksa autentikasi Buyer.
        if (!Auth::guard('buyer')->check()) {
            return redirect()->route('buyer.login');
        }

        // Mengambil akun Buyer yang sedang login.
        $buyer = Auth::guard('buyer')->user();

        // Menentukan sapaan berdasarkan waktu WIB.
        $now = now('Asia/Jakarta');
        $jam = $now->hour;

        $sapaan = match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        // Mengambil jadwal yang belum berangkat.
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

        // Daftar kota asal.
        $kotaAsal = (clone $jadwalAktif)
            ->distinct()
            ->orderBy('j.kota_asal')
            ->pluck('j.kota_asal');

        // Daftar kota tujuan.
        $kotaTujuan = (clone $jadwalAktif)
            ->distinct()
            ->orderBy('j.kota_tujuan')
            ->pluck('j.kota_tujuan');

        // Mengambil rute dengan jadwal tersedia,
        // diurutkan berdasarkan jumlah pemesanan.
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

        // Mengirimkan data ke View.
        return view('buyer.home', compact(
            'buyer',
            'sapaan',
            'kotaAsal',
            'kotaTujuan',
            'rutePopuler'
        ));
    }
}