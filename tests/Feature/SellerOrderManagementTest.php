<?php

use App\Models\AkunSeller;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

## Dikerjakan oleh Muhammad Ghazy (134)
beforeEach(function (): void {
    Schema::dropIfExists('penugasan_driver');
    Schema::dropIfExists('pembayaran');
    Schema::dropIfExists('pemesanan_travel');
    Schema::dropIfExists('penumpang');
    Schema::dropIfExists('kursi');
    Schema::dropIfExists('jadwal_travel');
    Schema::dropIfExists('driver');
    Schema::dropIfExists('armada');
    Schema::dropIfExists('akun_seller');

    Schema::create('akun_seller', function (Blueprint $table): void {
        $table->bigIncrements('id_akun_seller');
        $table->string('nama_seller');
    });

    Schema::create('armada', function (Blueprint $table): void {
        $table->bigIncrements('id_armada');
        $table->unsignedBigInteger('id_akun_seller');
        $table->string('nama_kendaraan');
        $table->string('jenis_kendaraan')->nullable();
        $table->string('plat_nomor')->default('');
        $table->unsignedSmallInteger('kapasitas')->default(0);
        $table->text('fasilitas')->nullable();
    });

    Schema::create('driver', function (Blueprint $table): void {
        $table->bigIncrements('id_driver');
        $table->unsignedBigInteger('id_akun_seller');
        $table->string('kode_driver');
        $table->string('nama_driver');
        $table->string('nomor_telepon')->nullable();
        $table->decimal('rating', 3, 2)->nullable();
        $table->string('status_ketersediaan')->default('tersedia');
        $table->string('lokasi_terkini')->nullable();
        $table->string('masa_kerja')->nullable();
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
});

## Dikerjakan oleh Muhammad Ghazy (134)
function masukSebagaiSellerPesanan(int $sellerId, string $namaSeller = 'Seller'): void
{
    $seller = new AkunSeller;
    $seller->forceFill([
        'id_akun_seller' => $sellerId,
        'nama_seller' => $namaSeller,
    ]);

    ## Dikerjakan oleh Muhammad Ghazy (134)
    test()->actingAs($seller, 'seller');
}

## Dikerjakan oleh Muhammad Ghazy (134)
/**
 * @param  array<string, mixed>  $overrides
 * @return array{penjual: int, armada: int, driver: int|null, jadwal: int, kursi: int, penumpang: int, pemesanan: int}
 */
function buatPesananSeller(array $overrides = []): array
{
    $sellerId = $overrides['seller_id'] ?? DB::table('akun_seller')->insertGetId([
        'nama_seller' => $overrides['nama_seller'] ?? 'TravSure Mitra',
    ]);

    $armadaId = DB::table('armada')->insertGetId([
        'id_akun_seller' => $sellerId,
        'nama_kendaraan' => $overrides['nama_kendaraan'] ?? 'Toyota Hiace',
        'jenis_kendaraan' => $overrides['jenis_kendaraan'] ?? 'Minibus',
        'plat_nomor' => $overrides['plat_nomor'] ?? 'L 1001 TS',
        'kapasitas' => 12,
        'fasilitas' => 'AC, USB Charger',
    ]);

    $jadwalId = DB::table('jadwal_travel')->insertGetId([
        'id_akun_seller' => $sellerId,
        'id_armada' => $armadaId,
        'kota_asal' => $overrides['kota_asal'] ?? 'Surabaya',
        'kota_tujuan' => $overrides['kota_tujuan'] ?? 'Malang',
        'titik_keberangkatan' => 'Terminal Purabaya',
        'tanggal_berangkat' => $overrides['tanggal_berangkat'] ?? today()->addDays(2)->toDateString(),
        'jam_berangkat' => '08:00:00',
        'jam_tiba' => '11:00:00',
        'harga_tiket' => $overrides['harga_tiket'] ?? 125000,
    ]);

    $kursiId = DB::table('kursi')->insertGetId([
        'id_jadwal' => $jadwalId,
        'nomor_kursi' => $overrides['nomor_kursi'] ?? 'A1',
        'status_kursi' => 'terpesan',
    ]);

    $penumpangId = DB::table('penumpang')->insertGetId([
        'nama_penumpang' => $overrides['nama_penumpang'] ?? 'Zayn Malik',
        'nomor_telepon' => $overrides['nomor_telepon'] ?? '081234567890',
        'email' => $overrides['email'] ?? 'zayn@example.com',
        'status_penumpang' => $overrides['status_penumpang'] ?? 'aktif',
    ]);

    $pemesananId = DB::table('pemesanan_travel')->insertGetId([
        'kode_booking' => $overrides['kode_booking'] ?? 'TRV-88291',
        'id_akun_buyer' => 1,
        'id_penumpang' => $penumpangId,
        'id_jadwal' => $jadwalId,
        'id_kursi' => $kursiId,
        'titik_jemput' => $overrides['titik_jemput'] ?? 'Terminal Purabaya',
        'titik_antar' => $overrides['titik_antar'] ?? 'Terminal Arjosari',
        'catatan' => $overrides['catatan'] ?? null,
        'total_harga' => $overrides['total_harga'] ?? 125000,
        'status_pemesanan' => $overrides['status_pemesanan'] ?? 'dikonfirmasi',
        'tanggal_pemesanan' => $overrides['tanggal_pemesanan'] ?? now()->toDateTimeString(),
    ]);

    if ($overrides['dengan_pembayaran'] ?? false) {
        DB::table('pembayaran')->insert([
            'id_pemesanan' => $pemesananId,
            'metode_pembayaran' => $overrides['metode_pembayaran'] ?? 'E-Wallet & QRIS',
            'harga_tiket' => $overrides['total_harga'] ?? 125000,
            'biaya_layanan' => 5000,
            'total_pembayaran' => ($overrides['total_harga'] ?? 125000) + 5000,
            'status_pembayaran' => 'lunas',
            'waktu_pembayaran' => now()->toDateTimeString(),
        ]);
    }

    $driverId = null;

    if ($overrides['dengan_driver'] ?? false) {
        $driverId = DB::table('driver')->insertGetId([
            'id_akun_seller' => $sellerId,
            'kode_driver' => $overrides['kode_driver'] ?? 'DRV-001',
            'nama_driver' => $overrides['nama_driver'] ?? 'Agus Wijaya',
            'nomor_telepon' => $overrides['nomor_telepon_driver'] ?? '081298765432',
            'rating' => 4.80,
            'status_ketersediaan' => 'tersedia',
            'lokasi_terkini' => 'Surabaya',
            'masa_kerja' => '3 tahun',
        ]);

        DB::table('penugasan_driver')->insert([
            'id_akun_seller' => $sellerId,
            'id_jadwal' => $jadwalId,
            'id_pemesanan' => $pemesananId,
            'id_driver' => $driverId,
            'id_armada' => $armadaId,
            'status_penugasan' => 'ditugaskan',
        ]);
    }

    return [
        'penjual' => $sellerId,
        'armada' => $armadaId,
        'driver' => $driverId,
        'jadwal' => $jadwalId,
        'kursi' => $kursiId,
        'penumpang' => $penumpangId,
        'pemesanan' => $pemesananId,
    ];
}

## Dikerjakan oleh Muhammad Ghazy (134)
test('route kelola pesanan seller terdaftar', function (): void {
    expect(route('seller.orders.index'))->toContain('/seller/orders');
    expect(route('seller.orders.show', 1))->toContain('/seller/orders/1');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('guest diarahkan ke halaman login seller saat membuka kelola pesanan', function (): void {
    $this->get(route('seller.orders.index'))
        ->assertRedirect(route('seller.login'));
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('guest diarahkan ke halaman login seller saat membuka detail pesanan', function (): void {
    $pesanan = buatPesananSeller();

    $this->get(route('seller.orders.show', $pesanan['pemesanan']))
        ->assertRedirect(route('seller.login'));
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('seller hanya melihat pesanan dari jadwal miliknya', function (): void {
    $pesananSendiri = buatPesananSeller([
        'kode_booking' => 'TRV-88291',
        'nama_penumpang' => 'Zayn Malik',
    ]);

    buatPesananSeller([
        'kode_booking' => 'TRV-99001',
        'nama_penumpang' => 'Penumpang Seller Lain',
    ]);

    masukSebagaiSellerPesanan($pesananSendiri['penjual'], 'Seller Pemilik');

    $this->get(route('seller.orders.index'))
        ->assertOk()
        ->assertViewIs('seller.orders.index')
        ->assertSeeText('TRV-88291')
        ->assertSeeText('Zayn Malik')
        ->assertDontSeeText('TRV-99001')
        ->assertDontSeeText('Penumpang Seller Lain');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('seller dapat mencari pesanan berdasarkan kode booking', function (): void {
    $pesanan = buatPesananSeller([
        'kode_booking' => 'TRV-88291',
        'nama_penumpang' => 'Zayn Malik',
    ]);

    buatPesananSeller([
        'seller_id' => $pesanan['penjual'],
        'kode_booking' => 'TRV-88301',
        'nama_penumpang' => 'Nadia Putri',
    ]);

    masukSebagaiSellerPesanan($pesanan['penjual']);

    $this->get(route('seller.orders.index', ['search' => '88291']))
        ->assertOk()
        ->assertViewHas('kataKunci', '88291')
        ->assertSeeText('TRV-88291')
        ->assertDontSeeText('TRV-88301');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('seller dapat mencari pesanan berdasarkan nama penumpang', function (): void {
    $pesanan = buatPesananSeller([
        'kode_booking' => 'TRV-88291',
        'nama_penumpang' => 'Zayn Malik',
    ]);

    buatPesananSeller([
        'seller_id' => $pesanan['penjual'],
        'kode_booking' => 'TRV-88301',
        'nama_penumpang' => 'Nadia Putri',
    ]);

    masukSebagaiSellerPesanan($pesanan['penjual']);

    $this->get(route('seller.orders.index', ['search' => 'Nadia']))
        ->assertOk()
        ->assertSeeText('TRV-88301')
        ->assertSeeText('Nadia Putri')
        ->assertDontSeeText('TRV-88291');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('pencarian pesanan tanpa hasil menampilkan pesan kosong', function (): void {
    $pesanan = buatPesananSeller();

    masukSebagaiSellerPesanan($pesanan['penjual']);

    $this->get(route('seller.orders.index', ['search' => 'tidak-ada']))
        ->assertOk()
        ->assertSeeText('Pesanan tidak ditemukan')
        ->assertSeeText('Tidak ada pesanan dengan kode booking atau nama penumpang tersebut.');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('filter aktif menampilkan pesanan pending dan dikonfirmasi', function (): void {
    $pending = buatPesananSeller([
        'kode_booking' => 'TRV-PENDING',
        'status_pemesanan' => 'pending',
    ]);

    buatPesananSeller([
        'seller_id' => $pending['penjual'],
        'kode_booking' => 'TRV-DIKONFIRMASI',
        'status_pemesanan' => 'dikonfirmasi',
    ]);

    buatPesananSeller([
        'seller_id' => $pending['penjual'],
        'kode_booking' => 'TRV-SELESAI',
        'status_pemesanan' => 'selesai',
    ]);

    masukSebagaiSellerPesanan($pending['penjual']);

    $this->get(route('seller.orders.index', ['status' => 'aktif']))
        ->assertOk()
        ->assertSeeText('TRV-PENDING')
        ->assertSeeText('TRV-DIKONFIRMASI')
        ->assertDontSeeText('TRV-SELESAI');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('filter pending hanya menampilkan pesanan yang belum dibayar', function (): void {
    $pending = buatPesananSeller([
        'kode_booking' => 'TRV-PENDING',
        'status_pemesanan' => 'pending',
    ]);

    buatPesananSeller([
        'seller_id' => $pending['penjual'],
        'kode_booking' => 'TRV-DIKONFIRMASI',
        'status_pemesanan' => 'dikonfirmasi',
    ]);

    masukSebagaiSellerPesanan($pending['penjual']);

    $this->get(route('seller.orders.index', ['status' => 'pending']))
        ->assertOk()
        ->assertSeeText('TRV-PENDING')
        ->assertDontSeeText('TRV-DIKONFIRMASI');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('seller dapat melihat detail pesanan lengkap dengan driver dan kendaraan', function (): void {
    $pesanan = buatPesananSeller([
        'kode_booking' => 'TRV-88291',
        'nama_penumpang' => 'Zayn Malik',
        'nomor_telepon' => '081234567890',
        'email' => 'zayn@example.com',
        'nomor_kursi' => '1B',
        'titik_jemput' => 'Terminal Purabaya',
        'titik_antar' => 'Terminal Arjosari',
        'total_harga' => 125000,
        'dengan_pembayaran' => true,
        'metode_pembayaran' => 'E-Wallet & QRIS',
        'dengan_driver' => true,
        'nama_driver' => 'Agus Wijaya',
        'kode_driver' => 'DRV-001',
        'nomor_telepon_driver' => '081298765432',
        'nama_kendaraan' => 'Toyota Hiace',
        'jenis_kendaraan' => 'Minibus',
        'plat_nomor' => 'L 1001 TS',
    ]);

    masukSebagaiSellerPesanan($pesanan['penjual']);

    $this->get(route('seller.orders.show', $pesanan['pemesanan']))
        ->assertOk()
        ->assertViewIs('seller.orders.detail')
        ->assertSeeText('TRV-88291')
        ->assertSeeText('Zayn Malik')
        ->assertSeeText('081234567890')
        ->assertSeeText('zayn@example.com')
        ->assertSeeText('Aktif')
        ->assertSeeText('1B')
        ->assertSeeText('Terminal Purabaya')
        ->assertSeeText('Terminal Arjosari')
        ->assertSeeText('E-Wallet & QRIS')
        ->assertSeeText('Lunas')
        ->assertSeeText('Rp 125.000')
        ->assertSeeText('Rp 130.000')
        ->assertSeeText('Agus Wijaya')
        ->assertSeeText('DRV-001')
        ->assertSeeText('081298765432')
        ->assertSeeText('Toyota Hiace')
        ->assertSeeText('L 1001 TS');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('detail pesanan tanpa penugasan menampilkan driver belum ditugaskan', function (): void {
    $pesanan = buatPesananSeller([
        'status_pemesanan' => 'pending',
    ]);

    masukSebagaiSellerPesanan($pesanan['penjual']);

    $this->get(route('seller.orders.show', $pesanan['pemesanan']))
        ->assertOk()
        ->assertSeeText('Driver belum ditugaskan')
        ->assertSeeText('Tugaskan Driver');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('seller tidak dapat melihat detail pesanan milik seller lain', function (): void {
    $pesananSellerLain = buatPesananSeller([
        'kode_booking' => 'TRV-99001',
        'nama_penumpang' => 'Rahasia Seller Lain',
    ]);

    masukSebagaiSellerPesanan($pesananSellerLain['penjual'] + 100);

    $this->get(route('seller.orders.show', $pesananSellerLain['pemesanan']))
        ->assertNotFound();
});
