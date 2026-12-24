<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

## Dikerjakan oleh Muhammad Ghazy (134)
/**
 * Data contoh untuk demo use case "Melakukan Reschedule" (Buyer).
 *
 * Jalankan dengan:
 * php artisan db:seed --class=RescheduleDemoSeeder
 */
class RescheduleDemoSeeder extends Seeder
{
    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat jadwal pembanding dan satu pesanan aktif milik buyer demo
     * yang masih memenuhi batas waktu reschedule.
     */
    public function run(): void
    {
        $this->call(BookingDemoSeeder::class);

        $sellerId = (int) DB::table('akun_seller')
            ->where('email', 'demo.seller@travsure.test')
            ->value('id_akun_seller');

        $buyerId = (int) DB::table('akun_buyer')
            ->where('email', 'demo.buyer@travsure.test')
            ->value('id_akun_buyer');

        $armadaId = (int) DB::table('armada')
            ->where('plat_nomor', 'L 1001 TS')
            ->value('id_armada');

        if ($sellerId === 0 || $buyerId === 0 || $armadaId === 0) {
            return;
        }

        $jadwalLamaId = $this->pastikanJadwal(
            $sellerId,
            $armadaId,
            'Surabaya',
            'Malang',
            Carbon::today()->addDays(3)->toDateString(),
            '08:00:00',
            '11:00:00',
            125000,
        );

        $this->pastikanKursi($jadwalLamaId, 10);

        $jadwalPengganti = [
            $this->pastikanJadwal(
                $sellerId,
                $armadaId,
                'Surabaya',
                'Malang',
                Carbon::today()->addDays(3)->toDateString(),
                '13:00:00',
                '16:00:00',
                125000,
            ),
            $this->pastikanJadwal(
                $sellerId,
                $armadaId,
                'Surabaya',
                'Malang',
                Carbon::today()->addDays(4)->toDateString(),
                '09:00:00',
                '12:00:00',
                150000,
            ),
        ];

        foreach ($jadwalPengganti as $jadwalId) {
            $this->pastikanKursi($jadwalId, 10);
        }

        $this->pastikanPesananDemo($buyerId, $jadwalLamaId);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Mengambil atau membuat jadwal travel.
     */
    private function pastikanJadwal(
        int $sellerId,
        int $armadaId,
        string $kotaAsal,
        string $kotaTujuan,
        string $tanggal,
        string $jamBerangkat,
        string $jamTiba,
        int $hargaTiket,
    ): int {
        $id = DB::table('jadwal_travel')
            ->where('id_akun_seller', $sellerId)
            ->where('kota_asal', $kotaAsal)
            ->where('kota_tujuan', $kotaTujuan)
            ->where('tanggal_berangkat', $tanggal)
            ->where('jam_berangkat', $jamBerangkat)
            ->value('id_jadwal');

        if ($id) {
            return (int) $id;
        }

        return (int) DB::table('jadwal_travel')->insertGetId([
            'id_akun_seller' => $sellerId,
            'id_armada' => $armadaId,
            'kota_asal' => $kotaAsal,
            'kota_tujuan' => $kotaTujuan,
            'titik_keberangkatan' => 'Terminal Purabaya, Surabaya',
            'tanggal_berangkat' => $tanggal,
            'jam_berangkat' => $jamBerangkat,
            'jam_tiba' => $jamTiba,
            'harga_tiket' => $hargaTiket,
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat kursi untuk jadwal jika belum tersedia.
     */
    private function pastikanKursi(int $jadwalId, int $jumlah): void
    {
        for ($nomor = 1; $nomor <= $jumlah; $nomor++) {
            $kode = 'A'.$nomor;

            $sudahAda = DB::table('kursi')
                ->where('id_jadwal', $jadwalId)
                ->where('nomor_kursi', $kode)
                ->exists();

            if ($sudahAda) {
                continue;
            }

            DB::table('kursi')->insert([
                'id_jadwal' => $jadwalId,
                'nomor_kursi' => $kode,
                'status_kursi' => 'tersedia',
            ]);
        }
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat atau menyegarkan pesanan demo agar selalu memenuhi
     * batas waktu reschedule saat seeder dijalankan ulang.
     */
    private function pastikanPesananDemo(int $buyerId, int $jadwalLamaId): void
    {
        $kursiId = (int) DB::table('kursi')
            ->where('id_jadwal', $jadwalLamaId)
            ->where('nomor_kursi', 'A1')
            ->value('id_kursi');

        if ($kursiId === 0) {
            return;
        }

        $pemesanan = DB::table('pemesanan_travel')
            ->where('kode_booking', 'TRV-RS001')
            ->first();

        if ($pemesanan) {
            $jadwalSaatIni = DB::table('jadwal_travel')
                ->where('id_jadwal', $pemesanan->id_jadwal)
                ->first();

            if (! $jadwalSaatIni) {
                return;
            }

            $waktuBerangkat = Carbon::parse(
                $jadwalSaatIni->tanggal_berangkat.' '.$jadwalSaatIni->jam_berangkat,
            );

            if ($waktuBerangkat->greaterThan(now()->addHours(13))) {
                return;
            }

            DB::transaction(function () use ($pemesanan, $jadwalLamaId, $kursiId): void {
                DB::table('kursi')
                    ->where('id_kursi', $pemesanan->id_kursi)
                    ->update(['status_kursi' => 'tersedia']);

                DB::table('kursi')
                    ->where('id_kursi', $kursiId)
                    ->update(['status_kursi' => 'terpesan']);

                DB::table('pemesanan_travel')
                    ->where('id_pemesanan', $pemesanan->id_pemesanan)
                    ->update([
                        'id_jadwal' => $jadwalLamaId,
                        'id_kursi' => $kursiId,
                        'total_harga' => 125000,
                        'status_pemesanan' => 'dikonfirmasi',
                    ]);
            });

            return;
        }

        DB::transaction(function () use ($buyerId, $jadwalLamaId, $kursiId): void {
            $penumpangId = DB::table('penumpang')->insertGetId([
                'nama_penumpang' => 'Zayn Malik',
                'nomor_telepon' => '081234567801',
                'email' => 'zayn@example.com',
                'status_penumpang' => 'aktif',
            ]);

            DB::table('kursi')
                ->where('id_kursi', $kursiId)
                ->update(['status_kursi' => 'terpesan']);

            $pemesananId = DB::table('pemesanan_travel')->insertGetId([
                'kode_booking' => 'TRV-RS001',
                'id_akun_buyer' => $buyerId,
                'id_penumpang' => $penumpangId,
                'id_jadwal' => $jadwalLamaId,
                'id_kursi' => $kursiId,
                'titik_jemput' => 'Terminal Purabaya, Surabaya',
                'titik_antar' => 'Terminal Arjosari, Malang',
                'total_harga' => 125000,
                'status_pemesanan' => 'dikonfirmasi',
                'tanggal_pemesanan' => now()->toDateTimeString(),
            ]);

            DB::table('pembayaran')->insert([
                'id_pemesanan' => $pemesananId,
                'metode_pembayaran' => 'E-Wallet & QRIS',
                'harga_tiket' => 125000,
                'biaya_layanan' => 5000,
                'total_pembayaran' => 130000,
                'status_pembayaran' => 'lunas',
                'waktu_pembayaran' => now()->toDateTimeString(),
            ]);
        });
    }
}
