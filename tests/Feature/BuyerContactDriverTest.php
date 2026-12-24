<?php

use App\Models\AkunBuyer;
use App\Models\Driver;
use App\Models\PemesananTravel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

## Dikerjakan oleh Muhammad Ghazy (134)
beforeEach(function (): void {
    Schema::dropIfExists('trip_tracking');
    Schema::dropIfExists('penugasan_driver');
    Schema::dropIfExists('perjalanan');
    Schema::dropIfExists('pengajuan_reschedule');
    Schema::dropIfExists('pembayaran');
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

    Schema::create('pembayaran', function (Blueprint $table): void {
        $table->bigIncrements('id_pembayaran');
        $table->unsignedBigInteger('id_pemesanan');
        $table->string('metode_pembayaran', 100);
        $table->decimal('harga_tiket', 12, 2);
        $table->decimal('biaya_layanan', 12, 2)->default(0);
        $table->decimal('total_pembayaran', 12, 2);
        $table->string('status_pembayaran', 50)->default('pending');
        $table->dateTime('waktu_pembayaran')->nullable();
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
});

## Dikerjakan oleh Muhammad Ghazy (134)
function pastikanAkunBuyerDriverTest(int $buyerId = 1): void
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

## Dikerjakan oleh Muhammad Ghazy (134)
function masukSebagaiBuyerDriverTest(int $buyerId = 1): void
{
    pastikanAkunBuyerDriverTest($buyerId);

    $buyer = new AkunBuyer;
    $buyer->forceFill([
        'id_akun_buyer' => $buyerId,
        'nama_lengkap' => 'Buyer '.$buyerId,
        'email' => 'buyer'.$buyerId.'@example.com',
    ]);

    ## Dikerjakan oleh Muhammad Ghazy (134)
    test()->actingAs($buyer, 'buyer');
}

## Dikerjakan oleh Muhammad Ghazy (134)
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
function buatPesananDriverTest(array $overrides = []): array
{
    $buyerId = (int) ($overrides['buyer_id'] ?? 1);
    pastikanAkunBuyerDriverTest($buyerId);

    $sellerId = DB::table('akun_seller')->insertGetId([
        'nama_seller' => 'TravSure Mitra',
        'email' => 'seller'.uniqid().'@example.com',
        'kata_sandi' => bcrypt('password'),
    ]);

    $armadaId = DB::table('armada')->insertGetId([
        'id_akun_seller' => $sellerId,
        'nama_kendaraan' => 'Toyota Hiace',
        'jenis_kendaraan' => 'Minibus',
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

    DB::table('pembayaran')->insert([
        'id_pemesanan' => $pemesananId,
        'metode_pembayaran' => 'E-Wallet & QRIS',
        'harga_tiket' => 125000,
        'biaya_layanan' => 5000,
        'total_pembayaran' => 130000,
        'status_pembayaran' => 'lunas',
        'waktu_pembayaran' => now()->subDay()->toDateTimeString(),
    ]);

    $driverId = null;
    $penugasanId = null;

    if (($overrides['with_driver'] ?? true) === true) {
        $nomorTelepon = array_key_exists('nomor_telepon_driver', $overrides)
            ? $overrides['nomor_telepon_driver']
            : '081298765432';

        $driverId = DB::table('driver')->insertGetId([
            'id_akun_seller' => $sellerId,
            'kode_driver' => $overrides['kode_driver'] ?? 'DRV-001',
            'nama_driver' => $overrides['nama_driver'] ?? 'Budi Santoso',
            'nomor_telepon' => $nomorTelepon,
            'rating' => $overrides['rating'] ?? 4.90,
            'status_ketersediaan' => 'tersedia',
            'lokasi_terkini' => 'Surabaya',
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

## Dikerjakan oleh Muhammad Ghazy (134)
test('route alur tracking dan menghubungi driver buyer terdaftar', function (): void {
    expect(route('buyer.tracking.index'))->toContain('/buyer/tracking');
    expect(route('buyer.tracking.show', 1))->toContain('/buyer/tracking/1');
    expect(route('buyer.tracking.hubungi', 1))->toContain('/buyer/tracking/1/hubungi');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('guest diarahkan ke halaman login buyer saat mengakses tracking dan menghubungi driver', function (): void {
    $pesanan = buatPesananDriverTest();

    $this->get(route('buyer.tracking.index'))
        ->assertRedirect(route('buyer.login'));

    $this->get(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertRedirect(route('buyer.login'));

    $this->post(route('buyer.tracking.hubungi', $pesanan['pemesanan_id']))
        ->assertRedirect(route('buyer.login'));
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('buyer dapat melihat daftar perjalanan aktif miliknya', function (): void {
    $pesananAktif = buatPesananDriverTest(['kode_booking' => 'TRV-AKTIF-01']);
    buatPesananDriverTest([
        'kode_booking' => 'TRV-SELESAI-01',
        'status_pemesanan' => PemesananTravel::STATUS_SELESAI,
    ]);
    buatPesananDriverTest([
        'buyer_id' => 2,
        'kode_booking' => 'TRV-BUYER-LAIN',
    ]);

    masukSebagaiBuyerDriverTest(1);

    $this->get(route('buyer.tracking.index'))
        ->assertOk()
        ->assertViewIs('buyer.tracking.index')
        ->assertSeeText('Tracking Perjalanan')
        ->assertSeeText('TRV-AKTIF-01')
        ->assertSeeText('Budi Santoso')
        ->assertSeeText('Surabaya')
        ->assertSeeText('Malang')
        ->assertSeeText('Pantau Driver')
        ->assertSee(route('buyer.tracking.show', $pesananAktif['pemesanan_id']), false)
        ->assertDontSeeText('TRV-SELESAI-01')
        ->assertDontSeeText('TRV-BUYER-LAIN');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('buyer dapat membuka Halaman Pantau Driver dengan informasi perjalanan dan opsi kontak', function (): void {
    $pesanan = buatPesananDriverTest();

    masukSebagaiBuyerDriverTest(1);

    $response = $this->get(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertOk()
        ->assertViewIs('buyer.tracking.show')
        ->assertViewHas('bisaMenghubungiDriver', true)
        ->assertViewHas('driver', fn (?Driver $driver): bool => $driver?->nama_driver === 'Budi Santoso')
        ->assertViewHas('armada', fn ($armada): bool => $armada?->plat_nomor === 'L 1234 TS')
        ->assertSeeText('Tracking Perjalanan')
        ->assertSeeText('TRV-88291')
        ->assertSeeText('Driver menuju lokasi')
        ->assertSeeText('Surabaya')
        ->assertSeeText('Malang')
        ->assertSeeText('Budi Santoso')
        ->assertSeeText('4,9')
        ->assertSeeText('Driver Utama')
        ->assertSeeText('Toyota Hiace')
        ->assertSeeText('L 1234 TS')
        ->assertSeeText('081298765432')
        ->assertSeeText('Kursi')
        ->assertSeeText('Pesanan Diterima')
        ->assertSeeText('Dikonfirmasi')
        ->assertSeeText('Driver Ditugaskan')
        ->assertSeeText('Penumpang Dijemput')
        ->assertSeeText('Dalam Perjalanan')
        ->assertSeeText('Selesai')
        ->assertSeeText('Chat')
        ->assertSeeText('Hubungi Driver')
        ->assertSee(route('buyer.tracking.hubungi', $pesanan['pemesanan_id']), false)
        ->assertSee('https://wa.me/6281298765432', false);

    expect($response->viewData('langkahPerjalanan'))->toHaveCount(7);
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('buyer tidak dapat mengakses atau menghubungi driver pada pesanan milik buyer lain', function (): void {
    $pesanan = buatPesananDriverTest(['buyer_id' => 1]);

    masukSebagaiBuyerDriverTest(2);

    $this->get(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertNotFound();

    $this->post(route('buyer.tracking.hubungi', $pesanan['pemesanan_id']))
        ->assertNotFound();

    $this->get(route('buyer.tracking.index'))
        ->assertOk()
        ->assertSeeText('Belum ada perjalanan aktif')
        ->assertDontSeeText('TRV-88291');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('Halaman Pantau Driver menampilkan pesan saat driver belum ditugaskan dan menolak aksi Hubungi', function (): void {
    $pesanan = buatPesananDriverTest(['with_driver' => false]);

    masukSebagaiBuyerDriverTest(1);

    $this->get(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertOk()
        ->assertViewHas('bisaMenghubungiDriver', false)
        ->assertSeeText('Driver belum ditugaskan')
        ->assertSeeText('Menunggu driver')
        ->assertDontSee(route('buyer.tracking.hubungi', $pesanan['pemesanan_id']), false);

    $this->post(route('buyer.tracking.hubungi', $pesanan['pemesanan_id']))
        ->assertRedirect(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertSessionHas(
            'error_aksi_hubungi',
            fn (string $pesan): bool => str_contains($pesan, 'driver belum ditugaskan'),
        )
        ->assertSessionMissing('status_aksi_hubungi');

    $this->get(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertOk()
        ->assertSeeText('Aksi Hubungi gagal diproses karena driver belum ditugaskan');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('aksi klik tombol Hubungi diproses dan menampilkan status aksi Hubungi telah diproses', function (): void {
    $pesanan = buatPesananDriverTest();

    masukSebagaiBuyerDriverTest(1);

    $this->post(route('buyer.tracking.hubungi', $pesanan['pemesanan_id']))
        ->assertRedirect(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertSessionHas(
            'status_aksi_hubungi',
            fn (string $pesan): bool => str_contains($pesan, 'Aksi Hubungi telah diproses')
                && str_contains($pesan, 'Budi Santoso')
                && str_contains($pesan, 'DRV-001')
                && str_contains($pesan, '081298765432')
                && str_contains($pesan, 'TRV-88291'),
        );

    $this->get(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertOk()
        ->assertSeeText('Aksi Hubungi telah diproses')
        ->assertSeeText('Budi Santoso')
        ->assertSeeText('081298765432')
        ->assertSee('tel:081298765432', false);
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('aksi Hubungi ditolak untuk pesanan yang sudah tidak aktif', function (): void {
    $pesanan = buatPesananDriverTest([
        'status_pemesanan' => PemesananTravel::STATUS_SELESAI,
        'status_perjalanan' => 'selesai',
    ]);

    masukSebagaiBuyerDriverTest(1);

    $this->get(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertOk()
        ->assertViewHas('bisaMenghubungiDriver', false)
        ->assertSeeText('Perjalanan selesai')
        ->assertSeeText('Pesanan sudah tidak aktif')
        ->assertSeeText('Hubungi Driver');

    $this->post(route('buyer.tracking.hubungi', $pesanan['pemesanan_id']))
        ->assertRedirect(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertSessionHas(
            'error_aksi_hubungi',
            fn (string $pesan): bool => str_contains($pesan, 'pesanan sudah tidak aktif'),
        );
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('aksi Hubungi ditolak saat nomor telepon driver belum tersedia', function (): void {
    $pesanan = buatPesananDriverTest(['nomor_telepon_driver' => null]);

    masukSebagaiBuyerDriverTest(1);

    $this->get(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertOk()
        ->assertViewHas('bisaMenghubungiDriver', false)
        ->assertViewHas('tautanWhatsapp', null)
        ->assertSeeText('Nomor telepon driver belum tersedia.')
        ->assertDontSee('https://wa.me/', false)
        ->assertDontSee(route('buyer.tracking.hubungi', $pesanan['pemesanan_id']), false);

    $this->post(route('buyer.tracking.hubungi', $pesanan['pemesanan_id']))
        ->assertRedirect(route('buyer.tracking.show', $pesanan['pemesanan_id']))
        ->assertSessionHas(
            'error_aksi_hubungi',
            fn (string $pesan): bool => str_contains($pesan, 'nomor telepon driver belum tersedia'),
        );
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('halaman detail tiket pesanan aktif menampilkan tautan menuju Halaman Pantau Driver', function (): void {
    $pesananAktif = buatPesananDriverTest(['kode_booking' => 'TRV-AKTIF-02']);
    $pesananSelesai = buatPesananDriverTest([
        'kode_booking' => 'TRV-SELESAI-02',
        'status_pemesanan' => PemesananTravel::STATUS_SELESAI,
    ]);

    masukSebagaiBuyerDriverTest(1);

    $this->get(route('buyer.booking.success', $pesananAktif['pemesanan_id']))
        ->assertOk()
        ->assertSeeText('Pantau Driver')
        ->assertSee(route('buyer.tracking.show', $pesananAktif['pemesanan_id']), false);

    $this->get(route('buyer.booking.success', $pesananSelesai['pemesanan_id']))
        ->assertOk()
        ->assertDontSee(route('buyer.tracking.show', $pesananSelesai['pemesanan_id']), false);
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('halaman Pesanan Saya menampilkan tautan Pantau Driver untuk pesanan aktif', function (): void {
    $pesananAktif = buatPesananDriverTest(['kode_booking' => 'TRV-AKTIF-03']);
    $pesananSelesai = buatPesananDriverTest([
        'kode_booking' => 'TRV-SELESAI-03',
        'status_pemesanan' => PemesananTravel::STATUS_SELESAI,
    ]);

    masukSebagaiBuyerDriverTest(1);

    $this->get(route('buyer.bookings.index'))
        ->assertOk()
        ->assertSeeText('TRV-AKTIF-03')
        ->assertSeeText('Pantau Driver')
        ->assertSee(route('buyer.tracking.show', $pesananAktif['pemesanan_id']), false)
        ->assertDontSee(route('buyer.tracking.show', $pesananSelesai['pemesanan_id']), false);
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('link preview lama tracking diarahkan ke halaman tracking dinamis', function (): void {
    $this->get('/preview/buyer/tracking/index')
        ->assertRedirect('/buyer/tracking');
});
