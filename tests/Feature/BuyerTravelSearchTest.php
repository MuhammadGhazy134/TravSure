<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Dikerjakan oleh Muhammad Ghazy (134)
beforeEach(function (): void {
    Schema::dropIfExists('kursi');
    Schema::dropIfExists('jadwal_travel');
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
    });

    Schema::create('jadwal_travel', function (Blueprint $table): void {
        $table->bigIncrements('id_jadwal');
        $table->unsignedBigInteger('id_akun_seller');
        $table->unsignedBigInteger('id_armada');
        $table->string('kota_asal', 100);
        $table->string('kota_tujuan', 100);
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
});

// Dikerjakan oleh Muhammad Ghazy (134)
afterEach(function (): void {
    Carbon::setTestNow();
});

// Dikerjakan oleh Muhammad Ghazy (134)
function createTravelScheduleFixture(
    string $origin,
    string $destination,
    string $departureDate,
    string $departureTime = '08:00:00',
    int $availableSeats = 2,
    int $bookedSeats = 0,
): void {
    $sellerId = DB::table('akun_seller')->insertGetId([
        'nama_seller' => 'TravSure Travel',
    ]);

    $vehicleId = DB::table('armada')->insertGetId([
        'id_akun_seller' => $sellerId,
        'nama_kendaraan' => 'Toyota Hiace',
        'jenis_kendaraan' => 'Minibus',
    ]);

    $scheduleId = DB::table('jadwal_travel')->insertGetId([
        'id_akun_seller' => $sellerId,
        'id_armada' => $vehicleId,
        'kota_asal' => $origin,
        'kota_tujuan' => $destination,
        'tanggal_berangkat' => $departureDate,
        'jam_berangkat' => $departureTime,
        'jam_tiba' => '11:00:00',
        'harga_tiket' => 125000,
    ]);

    for ($seat = 1; $seat <= $availableSeats; $seat++) {
        DB::table('kursi')->insert([
            'id_jadwal' => $scheduleId,
            'nomor_kursi' => 'A'.$seat,
            'status_kursi' => 'tersedia',
        ]);
    }

    for ($seat = 1; $seat <= $bookedSeats; $seat++) {
        DB::table('kursi')->insert([
            'id_jadwal' => $scheduleId,
            'nomor_kursi' => 'B'.$seat,
            'status_kursi' => 'terpesan',
        ]);
    }
}

// Dikerjakan oleh Muhammad Ghazy (134)
test('buyer can view upcoming schedules that still have available seats', function (): void {
    createTravelScheduleFixture(
        'Surabaya',
        'Malang',
        today()->addDays(2)->toDateString(),
        '08:00:00',
        availableSeats: 3,
        bookedSeats: 1,
    );

    createTravelScheduleFixture(
        'Surabaya',
        'Batu',
        today()->addDays(3)->toDateString(),
        availableSeats: 0,
    );

    createTravelScheduleFixture(
        'Surabaya',
        'Sidoarjo',
        today()->subDay()->toDateString(),
        availableSeats: 2,
    );

    $this->get(route('buyer.travel.index'))
        ->assertOk()
        ->assertViewIs('buyer.booking.search')
        ->assertSee('Surabaya')
        ->assertSee('Malang')
        ->assertSee('3 kursi tersedia')
        ->assertSeeText('Rp 125.000')
        ->assertDontSee('Batu')
        ->assertDontSee('Sidoarjo');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('buyer can filter schedules by origin destination and departure date', function (): void {
    $departureDate = today()->addDays(4)->toDateString();

    createTravelScheduleFixture('Jakarta', 'Yogyakarta', $departureDate);
    createTravelScheduleFixture('Surabaya', 'Malang', $departureDate);

    $this->get(route('buyer.travel.index', [
        'asal' => 'Jakarta',
        'tujuan' => 'Yogyakarta',
        'tanggal' => $departureDate,
    ]))
        ->assertOk()
        ->assertSeeText('Jakarta → Yogyakarta')
        ->assertDontSeeText('Surabaya → Malang');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('buyer search validates the departure date format', function (): void {
    $this->get(route('buyer.travel.index', ['tanggal' => 'not-a-date']))
        ->assertRedirect()
        ->assertSessionHasErrors('tanggal');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('buyer dapat mencari jadwal berdasarkan jumlah penumpang', function (): void {
    $departureDate = today()->addDays(4)->toDateString();

    createTravelScheduleFixture('Jakarta', 'Bandung', $departureDate, availableSeats: 1);
    createTravelScheduleFixture('Jakarta', 'Semarang', $departureDate, availableSeats: 3);

    $this->get(route('buyer.travel.index', [
        'asal' => 'Jakarta',
        'tanggal' => $departureDate,
        'jumlah_penumpang' => 2,
    ]))
        ->assertOk()
        ->assertSeeText('Jakarta → Semarang')
        ->assertDontSeeText('Jakarta → Bandung');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('buyer search memvalidasi tanggal pulang dan jumlah penumpang', function (): void {
    $this->get(route('buyer.travel.index', [
        'tanggal' => today()->addDays(5)->toDateString(),
        'tanggal_pulang' => today()->addDays(2)->toDateString(),
        'jumlah_penumpang' => 0,
    ]))
        ->assertRedirect()
        ->assertSessionHasErrors(['tanggal_pulang', 'jumlah_penumpang']);
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('aplikasi memakai zona waktu Asia/Jakarta', function (): void {
    expect(config('app.timezone'))->toBe('Asia/Jakarta')
        ->and(now()->getTimezone()->getName())->toBe('Asia/Jakarta');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('jadwal hari ini yang jam berangkatnya sudah lewat tidak tampil di pencarian', function (): void {
    Carbon::setTestNow(Carbon::parse('2026-12-25 10:00:00', 'Asia/Jakarta'));

    createTravelScheduleFixture(
        'KotaAsalLampau',
        'KotaTujuanLampau',
        today()->toDateString(),
        '09:00:00',
    );
    createTravelScheduleFixture(
        'KotaAsalNanti',
        'KotaTujuanNanti',
        today()->toDateString(),
        '11:00:00',
    );
    createTravelScheduleFixture(
        'KotaAsalBesok',
        'KotaTujuanBesok',
        today()->addDay()->toDateString(),
        '08:00:00',
    );

    $this->get(route('buyer.travel.index'))
        ->assertOk()
        ->assertSeeText('KotaTujuanNanti')
        ->assertSeeText('KotaTujuanBesok')
        ->assertDontSeeText('KotaTujuanLampau');

    $this->get(route('buyer.travel.index', [
        'tanggal' => today()->toDateString(),
    ]))
        ->assertOk()
        ->assertSeeText('KotaTujuanNanti')
        ->assertDontSeeText('KotaTujuanLampau')
        ->assertDontSeeText('KotaTujuanBesok');
});
