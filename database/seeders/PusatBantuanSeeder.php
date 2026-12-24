<?php

namespace Database\Seeders;

use App\Models\DataInformasiPusatBantuan;
use App\Models\InformasiKontakCustomerService;
use Illuminate\Database\Seeder;

/**
 * Jalankan manual: php artisan db:seed --class=PusatBantuanSeeder
 * Aman dijalankan berulang kali (pakai updateOrCreate).
 *
 * Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
 */
class PusatBantuanSeeder extends Seeder
{
    public function run(): void
    {
        $whatsapp = InformasiKontakCustomerService::updateOrCreate(
            ['jenis_saluran' => 'WhatsApp'],
            ['detail_kontak' => '628212345678', 'jam_operasional' => 'Setiap hari · 08.00–22.00 WIB']
        );

        InformasiKontakCustomerService::updateOrCreate(
            ['jenis_saluran' => 'Email'],
            ['detail_kontak' => 'cs@travsure.com', 'jam_operasional' => 'Setiap hari · 08.00–22.00 WIB']
        );

        InformasiKontakCustomerService::updateOrCreate(
            ['jenis_saluran' => 'Telepon'],
            ['detail_kontak' => '0215050', 'jam_operasional' => 'Setiap hari · 08.00–22.00 WIB']
        );

        DataInformasiPusatBantuan::updateOrCreate(
            ['kategori' => 'pemesanan', 'judul' => 'Cara Pemesanan'],
            [
                'id_pusat_bantuan' => $whatsapp->id_pusat_bantuan,
                'deskripsi' => 'Langkah mudah untuk memesan perjalanan atau mengirim paket.',
                'langkah_langkah' => "Pilih kota asal dan tujuan\nPilih jadwal dan kursi\nIsi data penumpang\nLakukan pembayaran",
            ]
        );

        DataInformasiPusatBantuan::updateOrCreate(
            ['kategori' => 'reschedule', 'judul' => 'Cara Reschedule'],
            [
                'id_pusat_bantuan' => $whatsapp->id_pusat_bantuan,
                'deskripsi' => 'Panduan mengubah jadwal keberangkatan Anda.',
                'langkah_langkah' => "Buka halaman Pesanan Saya\nPilih tiket yang ingin diubah\nPilih jadwal baru\nBayar biaya reschedule bila ada",
            ]
        );

        DataInformasiPusatBantuan::updateOrCreate(
            ['kategori' => 'pembayaran', 'judul' => 'Cara Pembayaran'],
            [
                'id_pusat_bantuan' => $whatsapp->id_pusat_bantuan,
                'deskripsi' => 'Metode pembayaran yang didukung TravSure.',
                'langkah_langkah' => "Pilih metode pembayaran saat checkout\nIkuti instruksi pembayaran\nKonfirmasi otomatis setelah berhasil",
            ]
        );
    }
}