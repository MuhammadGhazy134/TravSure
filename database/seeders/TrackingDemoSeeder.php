<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Dikerjakan oleh Muhammad Ghazy (134)
/**
 * Data contoh untuk demo use case "Melacak Perjalanan" dan
 * "Menghubungi Driver" (Buyer).
 *
 * Jalankan dengan:
 * php artisan db:seed --class=TrackingDemoSeeder
 */
class TrackingDemoSeeder extends Seeder
{
    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menyiapkan pesanan demo yang sudah dikonfirmasi, memiliki perjalanan,
     * driver yang ditugaskan, data kendaraan, serta notifikasi perjalanan
     * aktif untuk Halaman Pantau Driver.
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

        if ($sellerId === 0 || $buyerId === 0) {
            return;
        }

        $jadwal = DB::table('jadwal_travel')
            ->where('id_akun_seller', $sellerId)
            ->where('kota_asal', 'Surabaya')
            ->where('kota_tujuan', 'Malang')
            ->orderBy('tanggal_berangkat')
            ->orderBy('jam_berangkat')
            ->first();

        if (! $jadwal) {
            return;
        }

        $kursi = DB::table('kursi')
            ->where('id_jadwal', $jadwal->id_jadwal)
            ->orderByRaw("CASE WHEN nomor_kursi = 'A1' THEN 0 ELSE 1 END")
            ->orderBy('id_kursi')
            ->first();

        if (! $kursi) {
            return;
        }

        $driverId = $this->pastikanDriverDemo($sellerId);
        $pemesananId = $this->pastikanPesananDemo($buyerId, $jadwal, $kursi);
        $perjalananId = $this->pastikanPerjalananDemo($pemesananId, $jadwal->id_jadwal);

        $this->pastikanPenugasanDriver(
            $sellerId,
            $jadwal,
            $pemesananId,
            $driverId,
        );

        if ($perjalananId !== null) {
            $this->pastikanLokasiTracking($perjalananId, $driverId);
        }

        $this->pastikanNotifikasiPerjalananAktif($buyerId, $pemesananId);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat atau mengambil driver demo.
     */
    private function pastikanDriverDemo(int $sellerId): int
    {
        $driver = DB::table('driver')->where('kode_driver', 'DRV-001')->first();

        if ($driver) {
            DB::table('driver')
                ->where('id_driver', $driver->id_driver)
                ->update([
                    'nama_driver' => 'Budi Santoso',
                    'nomor_telepon' => '081298765432',
                    'rating' => 4.90,
                    'status_ketersediaan' => 'bertugas',
                    'lokasi_terkini' => 'Surabaya, Jawa Timur',
                    'masa_kerja' => '3 tahun',
                ]);

            return (int) $driver->id_driver;
        }

        return (int) DB::table('driver')->insertGetId([
            'id_akun_seller' => $sellerId,
            'kode_driver' => 'DRV-001',
            'nama_driver' => 'Budi Santoso',
            'nomor_telepon' => '081298765432',
            'rating' => 4.90,
            'status_ketersediaan' => 'bertugas',
            'lokasi_terkini' => 'Surabaya, Jawa Timur',
            'masa_kerja' => '3 tahun',
        ]);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat pesanan demo TRV-88291 jika belum ada dan mengembalikan ID-nya.
     */
    private function pastikanPesananDemo(int $buyerId, object $jadwal, object $kursi): int
    {
        $pemesanan = DB::table('pemesanan_travel')
            ->where('kode_booking', 'TRV-88291')
            ->first();

        if ($pemesanan) {
            DB::table('kursi')
                ->where('id_kursi', $pemesanan->id_kursi)
                ->update(['status_kursi' => 'terpesan']);

            return (int) $pemesanan->id_pemesanan;
        }

        return DB::transaction(function () use ($buyerId, $jadwal, $kursi): int {
            $penumpangId = DB::table('penumpang')->insertGetId([
                'nama_penumpang' => 'Zayn Malik',
                'nomor_telepon' => '081234567801',
                'email' => 'zayn@example.com',
                'status_penumpang' => 'aktif',
            ]);

            DB::table('kursi')
                ->where('id_kursi', $kursi->id_kursi)
                ->update(['status_kursi' => 'terpesan']);

            $pemesananId = DB::table('pemesanan_travel')->insertGetId([
                'kode_booking' => 'TRV-88291',
                'id_akun_buyer' => $buyerId,
                'id_penumpang' => $penumpangId,
                'id_jadwal' => $jadwal->id_jadwal,
                'id_kursi' => $kursi->id_kursi,
                'titik_jemput' => $jadwal->titik_keberangkatan ?: 'Terminal Purabaya, Surabaya',
                'titik_antar' => 'Terminal Arjosari, Malang',
                'total_harga' => $jadwal->harga_tiket,
                'status_pemesanan' => 'dikonfirmasi',
                'tanggal_pemesanan' => now()->subDay()->toDateTimeString(),
            ]);

            DB::table('pembayaran')->insert([
                'id_pemesanan' => $pemesananId,
                'metode_pembayaran' => 'E-Wallet & QRIS',
                'harga_tiket' => $jadwal->harga_tiket,
                'biaya_layanan' => 5000,
                'total_pembayaran' => (float) $jadwal->harga_tiket + 5000,
                'status_pembayaran' => 'lunas',
                'waktu_pembayaran' => now()->subDay()->addMinutes(10)->toDateTimeString(),
            ]);

            return $pemesananId;
        });
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Memastikan pesanan memiliki data perjalanan untuk status tracking.
     */
    private function pastikanPerjalananDemo(int $pemesananId, int $jadwalId): ?int
    {
        $pemesanan = DB::table('pemesanan_travel')
            ->where('id_pemesanan', $pemesananId)
            ->first();

        if (! $pemesanan) {
            return null;
        }

        if ($pemesanan->id_perjalanan) {
            return (int) $pemesanan->id_perjalanan;
        }

        $perjalananId = (int) DB::table('perjalanan')->insertGetId([
            'id_jadwal' => $jadwalId,
            'status_perjalanan' => 'menuju_lokasi',
        ]);

        DB::table('pemesanan_travel')
            ->where('id_pemesanan', $pemesananId)
            ->update(['id_perjalanan' => $perjalananId]);

        return $perjalananId;
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Memastikan driver sudah ditugaskan pada pesanan demo.
     */
    private function pastikanPenugasanDriver(
        int $sellerId,
        object $jadwal,
        int $pemesananId,
        int $driverId,
    ): void {
        $sudahAda = DB::table('penugasan_driver')
            ->where('id_pemesanan', $pemesananId)
            ->exists();

        if ($sudahAda) {
            return;
        }

        DB::table('penugasan_driver')->insert([
            'id_akun_seller' => $sellerId,
            'id_jadwal' => $jadwal->id_jadwal,
            'id_pemesanan' => $pemesananId,
            'id_driver' => $driverId,
            'id_armada' => $jadwal->id_armada,
            'status_penugasan' => 'ditugaskan',
        ]);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Mencatat lokasi tracking terakhir untuk demo peta perjalanan.
     */
    private function pastikanLokasiTracking(int $perjalananId, int $driverId): void
    {
        $sudahAda = DB::table('trip_tracking')
            ->where('id_perjalanan', $perjalananId)
            ->exists();

        if ($sudahAda) {
            return;
        }

        DB::table('trip_tracking')->insert([
            'id_perjalanan' => $perjalananId,
            'id_driver' => $driverId,
            'lokasi' => 'Surabaya, Jawa Timur',
            'waktu_update' => now()->toDateTimeString(),
        ]);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat notifikasi perjalanan aktif yang menjadi pintu masuk
     * Halaman Pantau Driver.
     */
    private function pastikanNotifikasiPerjalananAktif(int $buyerId, int $pemesananId): void
    {
        $pemesanan = DB::table('pemesanan_travel')
            ->where('id_pemesanan', $pemesananId)
            ->first();

        if (! $pemesanan) {
            return;
        }

        $data = [
            'id_akun_buyer' => $buyerId,
            'id_pemesanan' => $pemesananId,
            'judul' => 'Driver sedang menuju lokasi',
            'isi_pesan' => sprintf(
                'Pesanan %s sedang diproses. Driver Anda akan tiba dalam 5 menit.',
                $pemesanan->kode_booking,
            ),
            'estimasi_kedatangan' => '5 menit',
        ];

        $notifikasi = DB::table('notifikasi')
            ->where('id_pemesanan', $pemesananId)
            ->where('judul', $data['judul'])
            ->first();

        if ($notifikasi) {
            DB::table('notifikasi')
                ->where('id_notifikasi', $notifikasi->id_notifikasi)
                ->update($data);

            return;
        }

        DB::table('notifikasi')->insert($data);
    }
}
