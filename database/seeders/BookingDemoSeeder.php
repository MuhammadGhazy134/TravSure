<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Data contoh untuk demo use case "Melakukan Pemesanan Travel".
 *
 * Jalankan dengan:
 * php artisan db:seed --class=BookingDemoSeeder
 */
class BookingDemoSeeder extends Seeder
{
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
    }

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
