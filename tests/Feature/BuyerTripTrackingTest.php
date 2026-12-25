<?php

use App\Http\Controllers\Buyer\TripTrackingController;
use App\Models\AkunBuyer;
use App\Models\Driver;
use App\Models\PemesananTravel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Dikerjakan oleh Muhammad Ghazy (134)
beforeEach(function (): void {
    Schema::dropIfExists('notifikasi');
    Schema::dropIfExists('trip_tracking');
    Schema::dropIfExists('penugasan_driver');
    Schema::dropIfExists('perjalanan');
    Schema::dropIfExists('pemesanan_travel');
    Schema::dropIfExists('penumpang');
    Schema::dropIfExists('kursi');
    Schema::dropIfExists('jadwal_travel');
    Schema::dropIfExists('driver');
    Schema::dropIfExists('armada');
    Schema::dropIfExists('akun_seller');
    Schema::dropIfExists('akun_buyer');

    Schema::create('akun_buyer', function (Blueprint $table): void {
        $table->bigIncrements('id_akun_buyer');
        $table->string('nama_lengkap');
        $table->string('email');
        $table->string('nomor_hp')->nullable();
        $table->string('kata_sandi')->nullable();
        $table->boolean('persetujuan_syarat_ketentuan')->default(true);
        $table->timestamp('created_at')->nullable();
        $table->timestamp('updated_at')->nullable();
    });

    Schema::create('akun_seller', function (Blueprint $table): void {
        $table->bigIncrements('id_akun_seller');
        $table->string('nama_seller');
        $table->string('email')->nullable();
        $table->string('kata_sandi')->nullable();
        $table->timestamp('created_at')->nullable();
        $table->timestamp('updated_at')->nullable();
    });

    Schema::create('armada', function (Blueprint $table): void {
        $table->bigIncrements('id_armada');
        $table->unsignedBigInteger('id_akun_seller');
        $table->string('nama_kendaraan');
        $table->string('jenis_kendaraan')->nullable();
        $table->string('plat_nomor')->default('');
        $table->unsignedSmallInteger('kapasitas')->default(12);
        $table->text('fasilitas')->nullable();
    });

    Schema::create('jadwal_travel', function (Blueprint $table): void {
        $table->bigIncrements('id_jadwal');
        $table->unsignedBigInteger('id_akun_seller');
        $table->unsignedBigInteger('id_armada');
        $table->string('kota_asal', 100);
        $table->string('kota_tujuan', 100);
        $table->text('titik_keberangkatan')->nullable();
        $table->date('tanggal_berangkat');
        $table->time('jam_berangkat');
        $table->time('jam_tiba')->nullable();
        $table->decimal('harga_tiket', 12, 2)->default(0);
    });

    Schema::create('kursi', function (Blueprint $table): void {
        $table->bigIncrements('id_kursi');
        $table->unsignedBigInteger('id_jadwal');
        $table->string('nomor_kursi', 10);
        $table->string('status_kursi', 40)->default('tersedia');
    });

    Schema::create('penumpang', function (Blueprint $table): void {
        $table->bigIncrements('id_penumpang');
        $table->string('nama_penumpang', 150);
        $table->string('nomor_telepon', 25)->nullable();
        $table->string('email', 150)->nullable();
        $table->string('status_penumpang', 50)->default('aktif');
    });

    Schema::create('driver', function (Blueprint $table): void {
        $table->bigIncrements('id_driver');
        $table->unsignedBigInteger('id_akun_seller');
        $table->string('kode_driver', 50);
        $table->string('nama_driver', 150);
        $table->string('nomor_telepon', 25)->nullable();
        $table->decimal('rating', 3, 2)->nullable();
        $table->string('status_ketersediaan', 50)->default('tersedia');
        $table->string('lokasi_terkini', 255)->nullable();
        $table->string('masa_kerja', 100)->nullable();
    });

    Schema::create('perjalanan', function (Blueprint $table): void {
        $table->bigIncrements('id_perjalanan');
        $table->unsignedBigInteger('id_jadwal');
        $table->string('status_perjalanan', 50)->default('belum_dimulai');
    });

    Schema::create('pemesanan_travel', function (Blueprint $table): void {
        $table->bigIncrements('id_pemesanan');
        $table->string('kode_booking', 50)->unique();
        $table->unsignedBigInteger('id_akun_buyer');
        $table->unsignedBigInteger('id_penumpang');
        $table->unsignedBigInteger('id_jadwal');
        $table->unsignedBigInteger('id_kursi');
        $table->unsignedBigInteger('id_perjalanan')->nullable();
        $table->text('titik_jemput')->nullable();
        $table->text('titik_antar')->nullable();
        $table->text('catatan')->nullable();
        $table->decimal('total_harga', 12, 2);
        $table->string('status_pemesanan', 50)->default('pending');
        $table->dateTime('tanggal_pemesanan');
    });

    Schema::create('penugasan_driver', function (Blueprint $table): void {
        $table->bigIncrements('id_penugasan');
        $table->unsignedBigInteger('id_akun_seller');
        $table->unsignedBigInteger('id_jadwal');
        $table->unsignedBigInteger('id_pemesanan');
        $table->unsignedBigInteger('id_driver');
        $table->unsignedBigInteger('id_armada');
        $table->string('status_penugasan', 50)->default('ditugaskan');
    });

    Schema::create('trip_tracking', function (Blueprint $table): void {
        $table->bigIncrements('id_tracking');
        $table->unsignedBigInteger('id_perjalanan');
        $table->unsignedBigInteger('id_driver');
        $table->string('lokasi', 255);
        $table->dateTime('waktu_update')->nullable();
    });

    Schema::create('notifikasi', function (Blueprint $table): void {
        $table->bigIncrements('id_notifikasi');
        $table->unsignedBigInteger('id_akun_buyer')->nullable();
        $table->unsignedBigInteger('id_akun_seller')->nullable();
        $table->unsignedBigInteger('id_pemesanan')->nullable();
        $table->string('judul', 200);
        $table->text('isi_pesan');
        $table->string('estimasi_kedatangan', 100)->nullable();
    });
});

// Dikerjakan oleh Muhammad Ghazy (134)
function pastikanAkunBuyerTrackingTest(int $buyerId = 1): void
{
    if (DB::table('akun_buyer')->where('id_akun_buyer', $buyerId)->exists()) {
        return;
    }

    DB::table('akun_buyer')->insert([
        'id_akun_buyer' => $buyerId,
        'nama_lengkap' => 'Buyer '.$buyerId,
        'email' => 'buyer'.$buyerId.'@example.com',
        'nomor_hp' => '081234567890',
        'kata_sandi' => bcrypt('password'),
        'persetujuan_syarat_ketentuan' => true,
    ]);
}

// Dikerjakan oleh Muhammad Ghazy (134)
function masukSebagaiBuyerTrackingTest(int $buyerId = 1): void
{
    pastikanAkunBuyerTrackingTest($buyerId);

    $buyer = new AkunBuyer;
    $buyer->forceFill([
        'id_akun_buyer' => $buyerId,
        'nama_lengkap' => 'Buyer '.$buyerId,
        'email' => 'buyer'.$buyerId.'@example.com',
    ]);

    // Dikerjakan oleh Muhammad Ghazy (134)
    test()->actingAs($buyer, 'buyer');
}

// Dikerjakan oleh Muhammad Ghazy (134)
/**
 * @return array{
 *     buyer_id: int,
 *     seller_id: int,
 *     armada_id: int,
 *     jadwal_id: int,
 *     kursi_id: int,
 *     pemesanan_id: int,
 *     driver_id: int|null,
 *     perjalanan_id: int|null,
 *     penugasan_id: int|null
 * }
 */
function buatPesananTrackingTest(array $overrides = []): array
{
    $buyerId = (int) ($overrides['buyer_id'] ?? 1);
    pastikanAkunBuyerTrackingTest($buyerId);

    $sellerId = DB::table('akun_seller')->insertGetId([
        'nama_seller' => 'TravSure Mitra',
        'email' => 'seller'.uniqid().'@example.com',
        'kata_sandi' => bcrypt('password'),
    ]);

    $armadaId = DB::table('armada')->insertGetId([
        'id_akun_seller' => $sellerId,
        'nama_kendaraan' => $overrides['nama_kendaraan'] ?? 'Toyota Hiace',
        'jenis_kendaraan' => $overrides['jenis_kendaraan'] ?? 'Minibus',
        'plat_nomor' => $overrides['plat_nomor'] ?? 'L 1234 TS',
        'kapasitas' => 12,
        'fasilitas' => 'AC, USB Charger',
    ]);

    $jadwalId = DB::table('jadwal_travel')->insertGetId([
        'id_akun_seller' => $sellerId,
        'id_armada' => $armadaId,
        'kota_asal' => $overrides['kota_asal'] ?? 'Surabaya',
        'kota_tujuan' => $overrides['kota_tujuan'] ?? 'Malang',
        'titik_keberangkatan' => 'Terminal Purabaya',
        'tanggal_berangkat' => today()->addDay()->toDateString(),
        'jam_berangkat' => '08:00:00',
        'jam_tiba' => '11:00:00',
        'harga_tiket' => 125000,
    ]);

    $kursiId = DB::table('kursi')->insertGetId([
        'id_jadwal' => $jadwalId,
        'nomor_kursi' => 'A1',
        'status_kursi' => 'terpesan',
    ]);

    $penumpangId = DB::table('penumpang')->insertGetId([
        'nama_penumpang' => 'Zayn Malik',
        'nomor_telepon' => '081234567801',
        'email' => 'zayn@example.com',
        'status_penumpang' => 'aktif',
    ]);

    $perjalananId = null;

    if (($overrides['with_perjalanan'] ?? true) === true) {
        $perjalananId = DB::table('perjalanan')->insertGetId([
            'id_jadwal' => $jadwalId,
            'status_perjalanan' => $overrides['status_perjalanan'] ?? 'menuju_lokasi',
        ]);
    }

    $pemesananId = DB::table('pemesanan_travel')->insertGetId([
        'kode_booking' => $overrides['kode_booking'] ?? 'TRV-88291',
        'id_akun_buyer' => $buyerId,
        'id_penumpang' => $penumpangId,
        'id_jadwal' => $jadwalId,
        'id_kursi' => $kursiId,
        'id_perjalanan' => $perjalananId,
        'titik_jemput' => 'Terminal Purabaya',
        'titik_antar' => 'Terminal Arjosari',
        'total_harga' => 125000,
        'status_pemesanan' => $overrides['status_pemesanan'] ?? PemesananTravel::STATUS_DIKONFIRMASI,
        'tanggal_pemesanan' => now()->subDay()->toDateTimeString(),
    ]);

    $driverId = null;
    $penugasanId = null;

    if (($overrides['with_driver'] ?? true) === true) {
        $driverId = DB::table('driver')->insertGetId([
            'id_akun_seller' => $sellerId,
            'kode_driver' => $overrides['kode_driver'] ?? 'DRV-001',
            'nama_driver' => $overrides['nama_driver'] ?? 'Budi Santoso',
            'nomor_telepon' => $overrides['nomor_telepon'] ?? '081298765432',
            'rating' => $overrides['rating'] ?? 4.90,
            'status_ketersediaan' => $overrides['status_ketersediaan'] ?? 'bertugas',
            'lokasi_terkini' => $overrides['lokasi_terkini'] ?? 'Surabaya, Jawa Timur',
            'masa_kerja' => '3 tahun',
        ]);

        $penugasanId = DB::table('penugasan_driver')->insertGetId([
            'id_akun_seller' => $sellerId,
            'id_jadwal' => $jadwalId,
            'id_pemesanan' => $pemesananId,
            'id_driver' => $driverId,
            'id_armada' => $armadaId,
            'status_penugasan' => 'ditugaskan',
        ]);
    }

    return [
        'buyer_id' => $buyerId,
        'seller_id' => $sellerId,
        'armada_id' => $armadaId,
        'jadwal_id' => $jadwalId,
        'kursi_id' => $kursiId,
        'pemesanan_id' => $pemesananId,
        'driver_id' => $driverId,
        'perjalanan_id' => $perjalananId,
        'penugasan_id' => $penugasanId,
    ];
}

// Dikerjakan oleh Muhammad Ghazy (134)
test('route tracking buyer diarahkan ke TripTrackingController sesuai sequence diagram', function (): void {
    $routeShow = app('router')->getRoutes()->getByName('buyer.tracking.show');
    $routeIndex = app('router')->getRoutes()->getByName('buyer.tracking.index');

    expect($routeShow->getActionName())
        ->toBe(TripTrackingController::class.'@teruskanPermintaanTrackingPerjalanan');
    expect($routeShow->uri())->toBe('buyer/tracking/{pemesanan}');
    expect($routeIndex->getActionName())
        ->toBe(TripTrackingController::class.'@tampilkanDaftarPerjalanan');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('notifikasi perjalanan aktif menampilkan estimasi, pratinjau driver, dan tautan tracking', function (): void {
    $pesanan = buatPesananTrackingTest();

    DB::table('notifikasi')->insert([
        'id_akun_buyer' => $pesanan['buyer_id'],
        'id_pemesanan' => $pesanan['pemesanan_id'],
        'judul' => 'Driver sedang menuju lokasi',
        'isi_pesan' => 'Pesanan TRV-88291 sedang diproses. Driver Anda akan tiba dalam 5 menit.',
        'estimasi_kedatangan' => '5 menit',
    ]);

    masukSebagaiBuyerTrackingTest($pesanan['buyer_id']);

    $this->get('/buyer/notifications')
        ->assertOk()
        ->assertViewIs('buyer.notifications.index')
        ->assertViewHas('pratinjauPerjalanan', fn ($pratinjau): bool => $pratinjau->count() === 1)
        ->assertSeeText('Perjalanan')
        ->assertSeeText('Driver sedang menuju lokasi')
        ->assertSeeText('Estimasi: 5 menit')
        ->assertSeeText('Budi Santoso')
        ->assertSeeText('4,9')
        ->assertSeeText('Minibus')
        ->assertSeeText('Toyota Hiace')
        ->assertSeeText('L 1234 TS')
        ->assertSeeText('Surabaya, Jawa Timur')
        ->assertSeeText('Pantau Perjalanan')
        ->assertSee(route('buyer.tracking.show', $pesanan['pemesanan_id']), false);

    $this->get('/buyer/notifications?filter=perjalanan')
        ->assertOk()
        ->assertSeeText('Driver sedang menuju lokasi');

    $this->get('/buyer/notifications?filter=transaksi')
        ->assertOk()
        ->assertDontSeeText('Driver sedang menuju lokasi');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('notifikasi transaksi tetap menaut ke halaman pesanan dan bukan halaman tracking', function (): void {
    $pesanan = buatPesananTrackingTest([
        'with_perjalanan' => false,
        'with_driver' => false,
    ]);

    DB::table('notifikasi')->insert([
        'id_akun_buyer' => $pesanan['buyer_id'],
        'id_pemesanan' => $pesanan['pemesanan_id'],
        'judul' => 'E-ticket TRV-88291',
        'isi_pesan' => 'Pembayaran berhasil dan e-ticket telah diterbitkan.',
    ]);

    masukSebagaiBuyerTrackingTest($pesanan['buyer_id']);

    $this->get('/buyer/notifications')
        ->assertOk()
        ->assertSeeText('E-ticket TRV-88291')
        ->assertSeeText('Lihat Pesanan')
        ->assertSee(route('buyer.bookings.index'), false)
        ->assertDontSee(route('buyer.tracking.show', $pesanan['pemesanan_id']), false);

    $this->get('/buyer/notifications?filter=transaksi')
        ->assertOk()
        ->assertSeeText('E-ticket TRV-88291');

    $this->get('/buyer/notifications?filter=perjalanan')
        ->assertOk()
        ->assertDontSeeText('E-ticket TRV-88291');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('Halaman Pantau Driver menampilkan data agregat rute, driver, kendaraan, dan lokasi terbaru', function (): void {
    $pesanan = buatPesananTrackingTest([
        'status_ketersediaan' => 'bertugas',
        'lokasi_terkini' => 'Surabaya',
    ]);

    DB::table('trip_tracking')->insert([
        [
            'id_perjalanan' => $pesanan['perjalanan_id'],
            'id_driver' => $pesanan['driver_id'],
            'lokasi' => 'Waru, Sidoarjo',
            'waktu_update' => now()->subMinutes(15)->toDateTimeString(),
        ],
        [
            'id_perjalanan' => $pesanan['perjalanan_id'],
            'id_driver' => $pesanan['driver_id'],
            'lokasi' => 'Malang, Jawa Timur',
            'waktu_update' => now()->subMinute()->toDateTimeString(),
        ],
    ]);

    masukSebagaiBuyerTrackingTest($pesanan['buyer_id']);

    $response = $this->get(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertOk()
        ->assertViewIs('buyer.tracking.show')
        ->assertViewHas('driver', fn (?Driver $driver): bool => $driver?->nama_driver === 'Budi Santoso')
        ->assertViewHas('armada', fn ($armada): bool => $armada?->jenis_kendaraan === 'Minibus'
            && $armada?->plat_nomor === 'L 1234 TS')
        ->assertViewHas('lokasiDriver', 'Malang, Jawa Timur')
        ->assertSeeText('Surabaya')
        ->assertSeeText('Malang')
        ->assertSeeText('Budi Santoso')
        ->assertSeeText('4,9')
        ->assertSeeText('Driver Utama')
        ->assertSeeText('Bertugas')
        ->assertSeeText('Minibus')
        ->assertSeeText('Toyota Hiace')
        ->assertSeeText('L 1234 TS')
        ->assertSeeText('Lokasi driver: Malang, Jawa Timur')
        ->assertDontSeeText('Waru, Sidoarjo')
        ->assertSeeText('Pesanan Diterima')
        ->assertSeeText('Dikonfirmasi')
        ->assertSeeText('Driver Ditugaskan')
        ->assertSeeText('Driver Menuju Lokasi')
        ->assertSeeText('Penumpang Dijemput')
        ->assertSeeText('Dalam Perjalanan')
        ->assertSeeText('Selesai')
        ->assertSeeText('Chat')
        ->assertSeeText('Hubungi Driver');

    expect($response->viewData('langkahPerjalanan'))->toHaveCount(7);
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('lokasi driver memakai lokasi_terkini saat belum ada data trip_tracking', function (): void {
    $pesanan = buatPesananTrackingTest([
        'lokasi_terkini' => 'Surabaya',
    ]);

    masukSebagaiBuyerTrackingTest($pesanan['buyer_id']);

    $this->get(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertOk()
        ->assertViewHas('lokasiDriver', 'Surabaya')
        ->assertViewHas('trackingTerakhir', null)
        ->assertSeeText('Lokasi driver: Surabaya');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('timeline progres perjalanan mengikuti status perjalanan terkini', function (): void {
    $pesanan = buatPesananTrackingTest([
        'status_perjalanan' => 'dalam_perjalanan',
    ]);

    masukSebagaiBuyerTrackingTest($pesanan['buyer_id']);

    $response = $this->get(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertOk();

    $langkah = collect($response->viewData('langkahPerjalanan'));

    expect($langkah->pluck('selesai')->all())->toBe([
        true,
        true,
        true,
        true,
        true,
        true,
        false,
    ]);
});
