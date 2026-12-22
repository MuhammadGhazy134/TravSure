<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * UC Melihat Syarat dan Ketentuan.
 * Mengikuti Robustness Diagram "Melihat Syarat dan Ketentuan" v1.0:
 * Profil Buyer -> klik Syarat dan Ketentuan
 * -> Menampilkan halaman syarat dan ketentuan (+ Data syarat dan ketentuan).
 */
class SyaratKetentuanController extends Controller
{
    /**
     * Data syarat dan ketentuan.
     */
    private const DATA_SYARAT_KETENTUAN = [
        [
            'judul' => 'Penggunaan Layanan',
            'isi' => 'Pengguna wajib memberikan informasi yang benar dan menggunakan layanan sesuai ketentuan yang berlaku.',
        ],
        [
            'judul' => 'Pemesanan dan Pembayaran',
            'isi' => 'Pemesanan dianggap diproses setelah pengisian data dan konfirmasi pembayaran sesuai metode yang tersedia.',
        ],
        [
            'judul' => 'Pembatalan dan Reschedule',
            'isi' => 'Permintaan perubahan jadwal mengikuti ketersediaan kursi dan kebijakan operator travel.',
        ],
        [
            'judul' => 'Privasi dan Keamanan',
            'isi' => 'Informasi pribadi pengguna dikelola untuk mendukung layanan perjalanan dan komunikasi terkait pesanan.',
        ],
        [
            'judul' => 'Ketentuan Perjalanan',
            'isi' => 'Penumpang wajib hadir sesuai waktu keberangkatan dan mematuhi aturan keselamatan operator travel.',
        ],
        [
            'judul' => 'Testimoni dan Ulasan',
            'isi' => 'Testimoni hanya dapat diberikan untuk perjalanan yang sudah selesai, satu kali untuk setiap pemesanan.',
        ],
        [
            'judul' => 'Penanganan Keluhan',
            'isi' => 'Keluhan dapat disampaikan melalui pusat bantuan atau customer service.',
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
        ]);
    }
}