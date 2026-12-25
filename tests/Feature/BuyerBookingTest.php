<?php

use App\Models\AkunBuyer;
use App\Models\Pembayaran;
use App\Models\PemesananTravel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Dikerjakan oleh Muhammad Ghazy (134)
beforeEach(function (): void {
    Schema::dropIfExists('notifikasi');
    Schema::dropIfExists('pembayaran');
    Schema::dropIfExists('pemesanan_travel');
    Schema::dropIfExists('penumpang');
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
afterEach(function (): void {
    Carbon::setTestNow();
});

// Dikerjakan oleh Muhammad Ghazy (134)
function masukSebagaiBuyer(int $buyerId): void
{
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
 * @return array{jadwal_id: int, kursi_ids: array<int, int>}
 */
function buatJadwalTravel(array $overrides = []): array
{
    $sellerId = DB::table('akun_seller')->insertGetId([
        'nama_seller' => $overrides['nama_seller'] ?? 'TravSure Travel',
    ]);

    $armadaId = DB::table('armada')->insertGetId([
        'id_akun_seller' => $sellerId,
        'nama_kendaraan' => 'Toyota Hiace',
        'jenis_kendaraan' => 'Minibus',
        'fasilitas' => 'AC, USB Charger',
    ]);

    $jadwalId = DB::table('jadwal_travel')->insertGetId([
        'id_akun_seller' => $sellerId,
        'id_armada' => $armadaId,
        'kota_asal' => $overrides['kota_asal'] ?? 'Surabaya',
        'kota_tujuan' => $overrides['kota_tujuan'] ?? 'Malang',
        'titik_keberangkatan' => $overrides['titik_keberangkatan'] ?? 'Terminal Purabaya',
        'tanggal_berangkat' => $overrides['tanggal_berangkat'] ?? today()->addDays(2)->toDateString(),
        'jam_berangkat' => $overrides['jam_berangkat'] ?? '08:00:00',
        'jam_tiba' => '11:00:00',
        'harga_tiket' => $overrides['harga_tiket'] ?? 125000,
    ]);

    $kursiIds = [];

    foreach (['A1', 'A2', 'A3'] as $nomorKursi) {
        $kursiIds[] = DB::table('kursi')->insertGetId([
            'id_jadwal' => $jadwalId,
            'nomor_kursi' => $nomorKursi,
            'status_kursi' => 'tersedia',
        ]);
    }

    return ['jadwal_id' => $jadwalId, 'kursi_ids' => $kursiIds];
}

// Dikerjakan oleh Muhammad Ghazy (134)
/**
 * @return array<string, string>
 */
function dataPemesanan(int $kursiId, array $overrides = []): array
{
    return array_merge([
        'id_kursi' => (string) $kursiId,
        'nama_penumpang' => 'Zayn Malik',
        'nomor_telepon' => '081234567890',
        'email' => 'zayn@example.com',
        'titik_jemput' => 'Terminal Purabaya',
        'titik_antar' => 'Terminal Arjosari',
        'catatan' => 'Mohon jemput tepat waktu.',
        'setuju' => '1',
    ], $overrides);
}

// Dikerjakan oleh Muhammad Ghazy (134)
test('guest diarahkan ke halaman login saat membuka pemesanan', function (): void {
    $jadwal = buatJadwalTravel();

    $this->get(route('buyer.booking.detail', $jadwal['jadwal_id']))
        ->assertRedirect(route('buyer.login'));
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('buyer dapat melihat detail jadwal sebelum memesan', function (): void {
    masukSebagaiBuyer(1);
    $jadwal = buatJadwalTravel();

    $this->get(route('buyer.booking.detail', $jadwal['jadwal_id']))
        ->assertOk()
        ->assertViewIs('buyer.booking.detail')
        ->assertSeeText('Surabaya')
        ->assertSeeText('Malang')
        ->assertSeeText('Rp 125.000')
        ->assertSeeText('3 kursi tersedia')
        ->assertSeeText('Terminal Purabaya')
        ->assertSeeText('AC');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('buyer dapat melihat ketersediaan kursi pada jadwal', function (): void {
    masukSebagaiBuyer(1);
    $jadwal = buatJadwalTravel();

    DB::table('kursi')
        ->where('id_kursi', $jadwal['kursi_ids'][2])
        ->update(['status_kursi' => 'terpesan']);

    $this->get(route('buyer.booking.seats', $jadwal['jadwal_id']))
        ->assertOk()
        ->assertViewIs('buyer.booking.seats')
        ->assertViewHas('jumlahKursiTersedia', 2)
        ->assertViewHas(
            'seats',
            fn ($seats): bool => $seats->firstWhere('nomor_kursi', 'A3')->status_kursi === 'terpesan',
        )
        ->assertSeeText('A1')
        ->assertSeeText('A3');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('buyer dapat memilih kursi lalu kursi tersimpan di sesi', function (): void {
    masukSebagaiBuyer(1);
    $jadwal = buatJadwalTravel();

    $this->post(route('buyer.booking.seats.store', $jadwal['jadwal_id']), [
        'id_kursi' => $jadwal['kursi_ids'][0],
    ])->assertRedirect(route('buyer.booking.seats', $jadwal['jadwal_id']));

    $this->get(route('buyer.booking.seats', $jadwal['jadwal_id']))
        ->assertOk()
        ->assertViewHas('kursiTerpilih', fn ($kursi): bool => $kursi->nomor_kursi === 'A1')
        ->assertSeeText('Kursi A1 terpilih')
        ->assertSeeText('Lengkapi Pesanan');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('kursi yang sudah terpesan tidak dapat disimpan sebagai kursi terpilih', function (): void {
    masukSebagaiBuyer(1);
    $jadwal = buatJadwalTravel();

    DB::table('kursi')
        ->where('id_kursi', $jadwal['kursi_ids'][0])
        ->update(['status_kursi' => 'terpesan']);

    $this->post(route('buyer.booking.seats.store', $jadwal['jadwal_id']), [
        'id_kursi' => $jadwal['kursi_ids'][0],
    ])
        ->assertRedirect(route('buyer.booking.seats', $jadwal['jadwal_id']))
        ->assertSessionHasErrors('id_kursi');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('buyer dapat membuka formulir data penumpang untuk kursi terpilih', function (): void {
    masukSebagaiBuyer(1);
    $jadwal = buatJadwalTravel();

    $this->post(route('buyer.booking.seats.store', $jadwal['jadwal_id']), [
        'id_kursi' => $jadwal['kursi_ids'][0],
    ]);

    $this->get(route('buyer.booking.passenger', $jadwal['jadwal_id']))
        ->assertOk()
        ->assertViewIs('buyer.booking.form')
        ->assertSeeText('Data Pemesanan')
        ->assertSeeText('Kursi A1')
        ->assertSeeText('Rp 125.000');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('formulir penumpang dialihkan jika belum ada kursi terpilih', function (): void {
    masukSebagaiBuyer(1);
    $jadwal = buatJadwalTravel();

    $this->get(route('buyer.booking.passenger', $jadwal['jadwal_id']))
        ->assertRedirect(route('buyer.booking.seats', $jadwal['jadwal_id']))
        ->assertSessionHasErrors('id_kursi');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('formulir penumpang dialihkan jika kursi terpilih sudah terpesan', function (): void {
    masukSebagaiBuyer(1);
    $jadwal = buatJadwalTravel();

    $this->post(route('buyer.booking.seats.store', $jadwal['jadwal_id']), [
        'id_kursi' => $jadwal['kursi_ids'][0],
    ]);

    DB::table('kursi')
        ->where('id_kursi', $jadwal['kursi_ids'][0])
        ->update(['status_kursi' => 'terpesan']);

    $this->get(route('buyer.booking.passenger', $jadwal['jadwal_id']))
        ->assertRedirect(route('buyer.booking.seats', $jadwal['jadwal_id']))
        ->assertSessionHasErrors('id_kursi');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('buyer dapat menyimpan pemesanan dan kursi menjadi terpesan', function (): void {
    masukSebagaiBuyer(7);
    $jadwal = buatJadwalTravel();

    $response = $this->post(
        route('buyer.booking.store', $jadwal['jadwal_id']),
        dataPemesanan($jadwal['kursi_ids'][0], [
            'id_akun_buyer' => '999',
            'total_harga' => '1',
            'status_pemesanan' => PemesananTravel::STATUS_DIKONFIRMASI,
        ]),
    );

    $pemesanan = PemesananTravel::firstOrFail();

    $response->assertRedirect(route('buyer.booking.payment', $pemesanan));

    $this->assertDatabaseHas('penumpang', [
        'nama_penumpang' => 'Zayn Malik',
        'nomor_telepon' => '081234567890',
        'email' => 'zayn@example.com',
        'status_penumpang' => 'aktif',
    ]);

    $this->assertDatabaseHas('pemesanan_travel', [
        'id_pemesanan' => $pemesanan->id_pemesanan,
        'id_akun_buyer' => 7,
        'id_jadwal' => $jadwal['jadwal_id'],
        'id_kursi' => $jadwal['kursi_ids'][0],
        'total_harga' => 125000,
        'status_pemesanan' => PemesananTravel::STATUS_PENDING,
    ]);

    // Sesuai sequence diagram, data pembayaran baru dibuat saat prosesPembayaran().
    $this->assertDatabaseCount('pembayaran', 0);

    $this->assertDatabaseHas('kursi', [
        'id_kursi' => $jadwal['kursi_ids'][0],
        'status_kursi' => 'terpesan',
    ]);
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('kursi yang sudah terpesan tidak dapat dipesan lagi', function (): void {
    masukSebagaiBuyer(1);
    $jadwal = buatJadwalTravel();

    DB::table('kursi')
        ->where('id_kursi', $jadwal['kursi_ids'][1])
        ->update(['status_kursi' => 'terpesan']);

    $this->post(
        route('buyer.booking.store', $jadwal['jadwal_id']),
        dataPemesanan($jadwal['kursi_ids'][1]),
    )->assertSessionHasErrors('id_kursi');

    $this->assertDatabaseCount('pemesanan_travel', 0);
    $this->assertDatabaseCount('pembayaran', 0);
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('kursi dari jadwal lain ditolak', function (): void {
    masukSebagaiBuyer(1);
    $jadwalPertama = buatJadwalTravel();
    $jadwalKedua = buatJadwalTravel();

    $this->post(
        route('buyer.booking.store', $jadwalPertama['jadwal_id']),
        dataPemesanan($jadwalKedua['kursi_ids'][0]),
    )->assertSessionHasErrors('id_kursi');

    $this->assertDatabaseCount('pemesanan_travel', 0);
    $this->assertDatabaseHas('kursi', [
        'id_kursi' => $jadwalKedua['kursi_ids'][0],
        'status_kursi' => 'tersedia',
    ]);
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('data penumpang wajib diisi dengan benar', function (): void {
    masukSebagaiBuyer(1);
    $jadwal = buatJadwalTravel();

    $this->post(route('buyer.booking.store', $jadwal['jadwal_id']), [])
        ->assertSessionHasErrors([
            'id_kursi',
            'nama_penumpang',
            'nomor_telepon',
            'email',
            'titik_jemput',
            'titik_antar',
            'setuju',
        ]);

    $this->assertDatabaseCount('pemesanan_travel', 0);
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('pembayaran mengonfirmasi pemesanan dan mencatat waktu pembayaran', function (): void {
    masukSebagaiBuyer(3);
    $jadwal = buatJadwalTravel();

    $this->post(
        route('buyer.booking.store', $jadwal['jadwal_id']),
        dataPemesanan($jadwal['kursi_ids'][0]),
    );

    $pemesanan = PemesananTravel::firstOrFail();

    $this->get(route('buyer.booking.payment', $pemesanan))
        ->assertOk()
        ->assertViewIs('buyer.booking.payment')
        ->assertSeeText('Rp 130.000')
        ->assertSeeText(Pembayaran::METODE_EWALLET);

    $this->post(route('buyer.booking.pay', $pemesanan), [
        'metode_pembayaran' => Pembayaran::METODE_EWALLET,
    ])->assertRedirect(route('buyer.booking.success', $pemesanan));

    $this->assertDatabaseHas('pemesanan_travel', [
        'id_pemesanan' => $pemesanan->id_pemesanan,
        'status_pemesanan' => PemesananTravel::STATUS_DIKONFIRMASI,
    ]);

    $pembayaran = Pembayaran::firstOrFail();

    expect($pembayaran->harga_tiket)->toBe('125000.00')
        ->and($pembayaran->biaya_layanan)->toBe('5000.00')
        ->and($pembayaran->total_pembayaran)->toBe('130000.00')
        ->and($pembayaran->status_pembayaran)->toBe(Pembayaran::STATUS_LUNAS)
        ->and($pembayaran->metode_pembayaran)->toBe(Pembayaran::METODE_EWALLET)
        ->and($pembayaran->waktu_pembayaran)->not->toBeNull();

    $this->assertDatabaseHas('notifikasi', [
        'id_akun_buyer' => 3,
        'id_pemesanan' => $pemesanan->id_pemesanan,
        'judul' => 'E-ticket '.$pemesanan->kode_booking,
    ]);

    $this->get(route('buyer.booking.success', $pemesanan))
        ->assertOk()
        ->assertViewIs('buyer.booking.payment-success')
        ->assertSeeText($pemesanan->kode_booking)
        ->assertSeeText('Zayn Malik')
        ->assertSeeText('Dikonfirmasi');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('metode pembayaran yang tidak dikenal ditolak', function (): void {
    masukSebagaiBuyer(3);
    $jadwal = buatJadwalTravel();

    $this->post(
        route('buyer.booking.store', $jadwal['jadwal_id']),
        dataPemesanan($jadwal['kursi_ids'][0]),
    );

    $pemesanan = PemesananTravel::firstOrFail();

    $this->post(route('buyer.booking.pay', $pemesanan), [
        'metode_pembayaran' => 'Bitcoin',
    ])->assertSessionHasErrors('metode_pembayaran');

    $this->assertDatabaseHas('pemesanan_travel', [
        'id_pemesanan' => $pemesanan->id_pemesanan,
        'status_pemesanan' => PemesananTravel::STATUS_PENDING,
    ]);
    $this->assertDatabaseCount('pembayaran', 0);
    $this->assertDatabaseCount('notifikasi', 0);
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('pembayaran yang sama tidak diproses dua kali', function (): void {
    masukSebagaiBuyer(3);
    $jadwal = buatJadwalTravel();

    $this->post(
        route('buyer.booking.store', $jadwal['jadwal_id']),
        dataPemesanan($jadwal['kursi_ids'][0]),
    );

    $pemesanan = PemesananTravel::firstOrFail();

    foreach (range(1, 2) as $ignored) {
        $this->post(route('buyer.booking.pay', $pemesanan), [
            'metode_pembayaran' => Pembayaran::METODE_TRANSFER,
        ])->assertRedirect(route('buyer.booking.success', $pemesanan));
    }

    $this->assertDatabaseCount('pembayaran', 1);
    $this->assertDatabaseCount('notifikasi', 1);
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('buyer tidak dapat mengakses pesanan milik buyer lain', function (): void {
    masukSebagaiBuyer(7);
    $jadwal = buatJadwalTravel();

    $this->post(
        route('buyer.booking.store', $jadwal['jadwal_id']),
        dataPemesanan($jadwal['kursi_ids'][0]),
    );

    $pemesanan = PemesananTravel::firstOrFail();

    masukSebagaiBuyer(8);

    $this->get(route('buyer.booking.payment', $pemesanan))->assertForbidden();
    $this->get(route('buyer.booking.success', $pemesanan))->assertForbidden();
    $this->post(route('buyer.booking.pay', $pemesanan), [
        'metode_pembayaran' => Pembayaran::METODE_TRANSFER,
    ])->assertForbidden();
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('daftar pesanan hanya menampilkan pesanan milik buyer yang login', function (): void {
    masukSebagaiBuyer(7);
    $jadwalPertama = buatJadwalTravel();

    $this->post(
        route('buyer.booking.store', $jadwalPertama['jadwal_id']),
        dataPemesanan($jadwalPertama['kursi_ids'][0]),
    );

    masukSebagaiBuyer(8);
    $jadwalKedua = buatJadwalTravel();

    $this->post(
        route('buyer.booking.store', $jadwalKedua['jadwal_id']),
        dataPemesanan($jadwalKedua['kursi_ids'][0]),
    );

    $kodeBuyer7 = PemesananTravel::where('id_akun_buyer', 7)->value('kode_booking');
    $kodeBuyer8 = PemesananTravel::where('id_akun_buyer', 8)->value('kode_booking');

    masukSebagaiBuyer(7);

    $this->get(route('buyer.bookings.index'))
        ->assertOk()
        ->assertViewIs('buyer.booking.my-bookings')
        ->assertViewHas('pesananAktif', fn ($pesanan): bool => $pesanan->count() === 1)
        ->assertSeeText($kodeBuyer7)
        ->assertDontSeeText($kodeBuyer8);
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('jadwal yang sudah lewat tidak dapat dipesan', function (): void {
    masukSebagaiBuyer(1);
    $jadwal = buatJadwalTravel([
        'tanggal_berangkat' => today()->subDay()->toDateString(),
    ]);

    $this->get(route('buyer.booking.detail', $jadwal['jadwal_id']))->assertNotFound();

    $this->post(
        route('buyer.booking.store', $jadwal['jadwal_id']),
        dataPemesanan($jadwal['kursi_ids'][0]),
    )->assertNotFound();

    $this->assertDatabaseCount('pemesanan_travel', 0);
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('detail dan pilih kursi menolak jadwal hari ini yang jam berangkatnya sudah lewat', function (): void {
    Carbon::setTestNow(Carbon::parse('2026-12-25 10:00:00', 'Asia/Jakarta'));
    masukSebagaiBuyer(1);

    $jadwalLewat = buatJadwalTravel([
        'tanggal_berangkat' => today()->toDateString(),
        'jam_berangkat' => '09:00:00',
    ]);
    $jadwalNanti = buatJadwalTravel([
        'tanggal_berangkat' => today()->toDateString(),
        'jam_berangkat' => '11:00:00',
    ]);

    $this->get(route('buyer.booking.detail', $jadwalLewat['jadwal_id']))->assertNotFound();
    $this->get(route('buyer.booking.seats', $jadwalLewat['jadwal_id']))->assertNotFound();
    $this->post(route('buyer.booking.seats.store', $jadwalLewat['jadwal_id']), [
        'id_kursi' => $jadwalLewat['kursi_ids'][0],
    ])->assertNotFound();
    $this->get(route('buyer.booking.passenger', $jadwalLewat['jadwal_id']))->assertNotFound();

    $this->get(route('buyer.booking.detail', $jadwalNanti['jadwal_id']))
        ->assertOk()
        ->assertViewIs('buyer.booking.detail');
    $this->get(route('buyer.booking.seats', $jadwalNanti['jadwal_id']))
        ->assertOk()
        ->assertViewIs('buyer.booking.seats');
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('simpan pemesanan menolak jadwal hari ini yang jam berangkatnya sudah lewat', function (): void {
    Carbon::setTestNow(Carbon::parse('2026-12-25 10:00:00', 'Asia/Jakarta'));
    masukSebagaiBuyer(1);

    $jadwalLewat = buatJadwalTravel([
        'tanggal_berangkat' => today()->toDateString(),
        'jam_berangkat' => '09:00:00',
    ]);
    $jadwalNanti = buatJadwalTravel([
        'tanggal_berangkat' => today()->toDateString(),
        'jam_berangkat' => '11:00:00',
    ]);

    $this->post(
        route('buyer.booking.store', $jadwalLewat['jadwal_id']),
        dataPemesanan($jadwalLewat['kursi_ids'][0]),
    )->assertNotFound();

    $this->assertDatabaseCount('pemesanan_travel', 0);
    $this->assertDatabaseHas('kursi', [
        'id_kursi' => $jadwalLewat['kursi_ids'][0],
        'status_kursi' => 'tersedia',
    ]);

    $this->post(
        route('buyer.booking.store', $jadwalNanti['jadwal_id']),
        dataPemesanan($jadwalNanti['kursi_ids'][0]),
    )->assertRedirect(route('buyer.booking.payment', PemesananTravel::firstOrFail()));

    $this->assertDatabaseCount('pemesanan_travel', 1);
});
