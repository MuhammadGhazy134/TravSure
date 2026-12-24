<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

## Dikerjakan oleh Muhammad Ghazy (134)
/**
 * Data contoh untuk demo use case "Melakukan Pemesanan Travel".
 *
 * Jalankan dengan:
 * php artisan db:seed --class=BookingDemoSeeder
 */
class BookingDemoSeeder extends Seeder
{
    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat akun seller, armada, jadwal, dan kursi contoh.
     */
    public function run(): void
    {
        $sellerId = $this->buatAkunSeller();

        $armadaIds = [
            $this->buatArmada($sellerId, 'Toyota Hiace', 'Minibus', 'L 1001 TS', 12, 'AC, USB Charger, Reclining Seat'),
            $this->buatArmada($sellerId, 'Mercedes Sprinter', 'Minibus', 'L 1002 TS', 14, 'AC, USB Charger, Wi-Fi, Toilet'),
        ];

        $jadwal = [
            ['kota_asal' => 'Surabaya', 'kota_tujuan' => 'Malang', 'jam_berangkat' => '08:00:00', 'jam_tiba' => '11:00:00', 'harga_tiket' => 125000, 'hari' => 1],
            ['kota_asal' => 'Surabaya', 'kota_tujuan' => 'Malang', 'jam_berangkat' => '13:00:00', 'jam_tiba' => '16:00:00', 'harga_tiket' => 125000, 'hari' => 1],
            ['kota_asal' => 'Surabaya', 'kota_tujuan' => 'Yogyakarta', 'jam_berangkat' => '19:00:00', 'jam_tiba' => '00:30:00', 'harga_tiket' => 250000, 'hari' => 2],
            ['kota_asal' => 'Malang', 'kota_tujuan' => 'Jakarta', 'jam_berangkat' => '09:00:00', 'jam_tiba' => '19:00:00', 'harga_tiket' => 350000, 'hari' => 3],
        ];

        foreach ($jadwal as $index => $data) {
            $jadwalId = $this->buatJadwal($sellerId, $armadaIds[$index % 2], $data);

            $this->buatKursi($jadwalId, 10);
        }

        $this->buatAkunBuyer();
        $this->buatPesananDemo($sellerId);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat contoh pesanan untuk demo halaman Kelola Pesanan Seller.
     */
    private function buatPesananDemo(int $sellerId): void
    {
        $buyerId = (int) DB::table('akun_buyer')
            ->where('email', 'demo.buyer@travsure.test')
            ->value('id_akun_buyer');

        $daftarJadwal = DB::table('jadwal_travel')
            ->where('id_akun_seller', $sellerId)
            ->orderBy('id_jadwal')
            ->get();

        if ($buyerId === 0 || $daftarJadwal->isEmpty()) {
            return;
        }

        $daftarPesanan = [
            [
                'kode_booking' => 'TRV-88291',
                'nama_penumpang' => 'Zayn Malik',
                'nomor_telepon' => '081234567801',
                'email' => 'zayn@example.com',
                'status_pemesanan' => 'dikonfirmasi',
                'metode_pembayaran' => 'E-Wallet & QRIS',
                'hari_lalu' => 1,
            ],
            [
                'kode_booking' => 'TRV-88301',
                'nama_penumpang' => 'Nadia Putri',
                'nomor_telepon' => '081234567802',
                'email' => 'nadia@example.com',
                'status_pemesanan' => 'pending',
                'metode_pembayaran' => null,
                'hari_lalu' => 0,
            ],
            [
                'kode_booking' => 'TRV-88322',
                'nama_penumpang' => 'Budi Santoso',
                'nomor_telepon' => '081234567803',
                'email' => 'budi@example.com',
                'status_pemesanan' => 'selesai',
                'metode_pembayaran' => 'Transfer Bank',
                'hari_lalu' => 5,
            ],
        ];

        foreach ($daftarPesanan as $index => $data) {
            if (DB::table('pemesanan_travel')->where('kode_booking', $data['kode_booking'])->exists()) {
                continue;
            }

            $jadwal = $daftarJadwal[$index % $daftarJadwal->count()];

            $kursi = DB::table('kursi')
                ->where('id_jadwal', $jadwal->id_jadwal)
                ->where('status_kursi', 'tersedia')
                ->orderBy('id_kursi')
                ->first();

            if (! $kursi) {
                continue;
            }

            DB::transaction(function () use ($buyerId, $data, $jadwal, $kursi, $sellerId): void {
                $penumpangId = DB::table('penumpang')->insertGetId([
                    'nama_penumpang' => $data['nama_penumpang'],
                    'nomor_telepon' => $data['nomor_telepon'],
                    'email' => $data['email'],
                    'status_penumpang' => 'aktif',
                ]);

                DB::table('kursi')
                    ->where('id_kursi', $kursi->id_kursi)
                    ->update(['status_kursi' => 'terpesan']);

                $tanggalPemesanan = now()->subDays($data['hari_lalu']);

                $pemesananId = DB::table('pemesanan_travel')->insertGetId([
                    'kode_booking' => $data['kode_booking'],
                    'id_akun_buyer' => $buyerId,
                    'id_penumpang' => $penumpangId,
                    'id_jadwal' => $jadwal->id_jadwal,
                    'id_kursi' => $kursi->id_kursi,
                    'titik_jemput' => $jadwal->titik_keberangkatan ?: 'Terminal '.$jadwal->kota_asal,
                    'titik_antar' => 'Terminal '.$jadwal->kota_tujuan,
                    'total_harga' => $jadwal->harga_tiket,
                    'status_pemesanan' => $data['status_pemesanan'],
                    'tanggal_pemesanan' => $tanggalPemesanan->toDateTimeString(),
                ]);

                if ($data['metode_pembayaran'] !== null) {
                    $hargaTiket = (float) $jadwal->harga_tiket;

                    DB::table('pembayaran')->insert([
                        'id_pemesanan' => $pemesananId,
                        'metode_pembayaran' => $data['metode_pembayaran'],
                        'harga_tiket' => $hargaTiket,
                        'biaya_layanan' => 5000,
                        'total_pembayaran' => $hargaTiket + 5000,
                        'status_pembayaran' => 'lunas',
                        'waktu_pembayaran' => $tanggalPemesanan->copy()->addMinutes(10)->toDateTimeString(),
                    ]);
                }

                if ($data['status_pemesanan'] === 'dikonfirmasi') {
                    $driverId = $this->pastikanDriverDemo($sellerId);

                    if (! DB::table('penugasan_driver')->where('id_pemesanan', $pemesananId)->exists()) {
                        DB::table('penugasan_driver')->insert([
                            'id_akun_seller' => $sellerId,
                            'id_jadwal' => $jadwal->id_jadwal,
                            'id_pemesanan' => $pemesananId,
                            'id_driver' => $driverId,
                            'id_armada' => $jadwal->id_armada,
                            'status_penugasan' => 'ditugaskan',
                        ]);
                    }
                }
            });
        }
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat driver demo jika belum tersedia.
     */
    private function pastikanDriverDemo(int $sellerId): int
    {
        $id = DB::table('driver')->where('kode_driver', 'DRV-001')->value('id_driver');

        if ($id) {
            return (int) $id;
        }

        return (int) DB::table('driver')->insertGetId([
            'id_akun_seller' => $sellerId,
            'kode_driver' => 'DRV-001',
            'nama_driver' => 'Agus Wijaya',
            'nomor_telepon' => '081298765432',
            'rating' => 4.80,
            'status_ketersediaan' => 'tersedia',
            'lokasi_terkini' => 'Surabaya',
            'masa_kerja' => '3 tahun',
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat akun seller demo.
     */
    private function buatAkunSeller(): int
    {
        $email = 'demo.seller@travsure.test';

        $id = DB::table('akun_seller')->where('email', $email)->value('id_akun_seller');

        if ($id) {
            return (int) $id;
        }

        return (int) DB::table('akun_seller')->insertGetId([
            'nama_seller' => 'TravSure Mitra',
            'email' => $email,
            'kata_sandi' => Hash::make('password'),
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat akun buyer demo.
     */
    private function buatAkunBuyer(): void
    {
        $email = 'demo.buyer@travsure.test';

        if (DB::table('akun_buyer')->where('email', $email)->exists()) {
            return;
        }

        DB::table('akun_buyer')->insert([
            'nama_lengkap' => 'Ghazy Demo',
            'email' => $email,
            'nomor_hp' => '081234567890',
            'kata_sandi' => Hash::make('password'),
            'persetujuan_syarat_ketentuan' => true,
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat armada milik seller demo.
     */
    private function buatArmada(int $sellerId, string $nama, string $jenis, string $plat, int $kapasitas, string $fasilitas): int
    {
        $id = DB::table('armada')->where('plat_nomor', $plat)->value('id_armada');

        if ($id) {
            return (int) $id;
        }

        return (int) DB::table('armada')->insertGetId([
            'id_akun_seller' => $sellerId,
            'nama_kendaraan' => $nama,
            'jenis_kendaraan' => $jenis,
            'plat_nomor' => $plat,
            'kapasitas' => $kapasitas,
            'fasilitas' => $fasilitas,
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat jadwal travel pada tanggal yang akan datang.
     *
     * @param  array{kota_asal: string, kota_tujuan: string, jam_berangkat: string, jam_tiba: string, harga_tiket: int, hari: int}  $data
     */
    private function buatJadwal(int $sellerId, int $armadaId, array $data): int
    {
        $tanggal = Carbon::today()->addDays($data['hari'])->toDateString();

        $id = DB::table('jadwal_travel')
            ->where('id_akun_seller', $sellerId)
            ->where('id_armada', $armadaId)
            ->where('kota_asal', $data['kota_asal'])
            ->where('kota_tujuan', $data['kota_tujuan'])
            ->where('tanggal_berangkat', $tanggal)
            ->where('jam_berangkat', $data['jam_berangkat'])
            ->value('id_jadwal');

        if ($id) {
            return (int) $id;
        }

        return (int) DB::table('jadwal_travel')->insertGetId([
            'id_akun_seller' => $sellerId,
            'id_armada' => $armadaId,
            'kota_asal' => $data['kota_asal'],
            'kota_tujuan' => $data['kota_tujuan'],
            'titik_keberangkatan' => 'Terminal Purabaya, Surabaya',
            'tanggal_berangkat' => $tanggal,
            'jam_berangkat' => $data['jam_berangkat'],
            'jam_tiba' => $data['jam_tiba'],
            'harga_tiket' => $data['harga_tiket'],
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuat kursi untuk sebuah jadwal.
     */
    private function buatKursi(int $jadwalId, int $jumlah): void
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
}
