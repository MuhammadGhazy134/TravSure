<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SyaratKetentuanController extends Controller
{
    /**
     * Use case: Melihat Syarat dan Ketentuan.
     */
    public function __invoke(): View
    {
        $ketentuan = [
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
                'isi' => 'Testimoni hanya dapat diberikan untuk perjalanan yang sudah selesai dan akan ditampilkan setelah diverifikasi oleh operator travel.',
            ],
            [
                'judul' => 'Penanganan Keluhan',
                'isi' => 'Keluhan dapat disampaikan melalui pusat bantuan atau customer service.',
            ],
        ];

        return view('buyer.terms.index', compact('ketentuan'));
    }
}