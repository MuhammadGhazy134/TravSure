<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * UC Melihat Syarat dan Ketentuan.
 * Mengikuti Robustness Diagram "Melihat Syarat dan Ketentuan" v1.0:
 * Profil Buyer -> klik Syarat dan Ketentuan
 * -> Menampilkan halaman syarat dan ketentuan (+ Data syarat dan ketentuan).
 *
 * 5026241150_Muhammad Rafi Aryandono_Melihat Syarat dan Ketentuan
 */
class SyaratKetentuanController extends Controller
{
    /**
     * Ubah tanggal ini setiap kali isi ketentuan diperbarui.
     */
    private const TERAKHIR_DIPERBARUI = '2026-12-23';

    /**
     * Data syarat dan ketentuan (sesuai prototype Figma).
     */
    private const DATA_SYARAT_KETENTUAN = [
        [
            'judul' => 'Pemesanan',
            'ikon' => 'i-ticket',
            'warna' => '#002065',
            'latar' => '#e9efff',
            'poin' => [
                'Pemesanan harus dilakukan minimal 24 jam sebelum waktu keberangkatan untuk rute intercity.',
                'Data penumpang dan inventaris barang harus diisi dengan lengkap dan akurat sesuai kartu identitas.',
                'Konfirmasi pesanan akan dikirimkan melalui email dan notifikasi aplikasi setelah pembayaran divalidasi.',
            ],
        ],
        [
            'judul' => 'Pembatalan',
            'ikon' => 'i-alert-circle',
            'warna' => '#b3261e',
            'latar' => '#ffe8e8',
            'poin' => [
                'Pembatalan > 24 jam sebelum keberangkatan akan mendapatkan pengembalian dana 100% (potongan biaya admin).',
                'Pembatalan 12-24 jam sebelum keberangkatan dikenakan biaya penalti sebesar 50%.',
                'Pembatalan < 12 jam sebelum keberangkatan dianggap hangus dan tidak ada pengembalian dana.',
            ],
        ],
        [
            'judul' => 'Reschedule',
            'ikon' => 'i-calendar',
            'warna' => '#1c59c0',
            'latar' => '#e3edff',
            'poin' => [
                'Perubahan jadwal hanya diizinkan satu kali per nomor pesanan.',
                'Permintaan reschedule harus diajukan maksimal 12 jam sebelum jadwal keberangkatan awal.',
                'Jika harga tiket pada jadwal baru lebih tinggi, pengguna wajib membayar selisih harga tersebut.',
            ],
        ],
        [
            'judul' => 'Pengiriman Paket',
            'ikon' => 'i-briefcase',
            'warna' => '#7a2e0b',
            'latar' => '#ffe3d6',
            'poin' => [
                'Dilarang mengirimkan barang berbahaya (flammable), barang terlarang (narkotika), atau hewan hidup.',
                'Barang pecah belah wajib menggunakan packing kayu dan asuransi tambahan.',
                'Travsure tidak bertanggung jawab atas kerusakan barang yang disebabkan oleh packing yang tidak standar.',
            ],
        ],
    ];

    /**
     * Menampilkan halaman syarat dan ketentuan.
     */
    public function tampilkanSyaratKetentuan(): View
    {
        // Mengambil data syarat dan ketentuan.
        $dataSyaratKetentuan = self::DATA_SYARAT_KETENTUAN;

        // Menampilkan halaman syarat dan ketentuan.
        return view('buyer.terms.index', [
            'dataSyaratKetentuan' => $dataSyaratKetentuan,
            'terakhirDiperbarui' => Carbon::parse(self::TERAKHIR_DIPERBARUI)
                ->locale('id')
                ->translatedFormat('d F Y'),
        ]);
    }
}