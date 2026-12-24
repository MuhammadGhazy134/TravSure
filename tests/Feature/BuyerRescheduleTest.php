<?php

use App\Models\AkunBuyer;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

## Dikerjakan oleh Muhammad Ghazy (134)
beforeEach(function (): void {
    Schema::dropIfExists('pengajuan_reschedule');
    Schema::dropIfExists('pembayaran');
    Schema::dropIfExists('pemesanan_travel');
    Schema::dropIfExists('penumpang');
    Schema::dropIfExists('kursi');
    Schema::dropIfExists('jadwal_travel');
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

    Schema::create('pengajuan_reschedule', function (Blueprint $table): void {
        $table->bigIncrements('id_reschedule');
        $table->unsignedBigInteger('id_akun_buyer');
        $table->unsignedBigInteger('id_pemesanan');
        $table->unsignedBigInteger('id_jadwal_baru');
        $table->date('tanggal_baru');
        $table->time('jam_baru');
        $table->text('alasan');
        $table->decimal('biaya_tambahan', 12, 2)->default(0);
        $table->string('status_reschedule', 50)->default('menunggu');
        $table->text('alasan_penolakan')->nullable();
    });
});

## Dikerjakan oleh Muhammad Ghazy (134)
function pastikanAkunBuyerReschedule(int $buyerId = 1): void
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
function masukSebagaiBuyerReschedule(int $buyerId = 1): void
{
    pastikanAkunBuyerReschedule($buyerId);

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
 * @param  array<int, array{0: string, 1: string}>  $kursi
 * @return array{jadwal_id: int, kursi_ids: array<string, int>}
 */
function buatJadwalReschedule(int $sellerId, int $armadaId, array $overrides = []): array
{
    $jadwalId = DB::table('jadwal_travel')->insertGetId([
        'id_akun_seller' => $sellerId,
        'id_armada' => $armadaId,
        'kota_asal' => $overrides['kota_asal'] ?? 'Surabaya',
        'kota_tujuan' => $overrides['kota_tujuan'] ?? 'Malang',
        'titik_keberangkatan' => 'Terminal Purabaya',
        'tanggal_berangkat' => $overrides['tanggal_berangkat'] ?? today()->addDays(4)->toDateString(),
        'jam_berangkat' => $overrides['jam_berangkat'] ?? '13:00:00',
        'jam_tiba' => $overrides['jam_tiba'] ?? '16:00:00',
        'harga_tiket' => $overrides['harga_tiket'] ?? 125000,
    ]);

    $kursi = $overrides['kursi'] ?? [
        ['A1', 'tersedia'],
        ['A2', 'tersedia'],
        ['A3', 'tersedia'],
    ];

    $kursiIds = [];

    foreach ($kursi as [$nomor, $status]) {
        $kursiIds[$nomor] = DB::table('kursi')->insertGetId([
            'id_jadwal' => $jadwalId,
            'nomor_kursi' => $nomor,
            'status_kursi' => $status,
        ]);
    }

    return ['jadwal_id' => $jadwalId, 'kursi_ids' => $kursiIds];
}

## Dikerjakan oleh Muhammad Ghazy (134)
/**
 * @return array{
 *     seller_id: int,
 *     armada_id: int,
 *     jadwal_id: int,
 *     kursi_id: int,
 *     pemesanan_id: int,
 *     penumpang_id: int,
 *     kode_booking: string
 * }
 */
function buatPesananReschedule(array $overrides = []): array
{
    pastikanAkunBuyerReschedule((int) ($overrides['buyer_id'] ?? 1));

    $sellerId = DB::table('akun_seller')->insertGetId([
        'nama_seller' => 'TravSure Mitra',
        'email' => 'seller'.uniqid().'@example.com',
        'kata_sandi' => bcrypt('password'),
    ]);

    $armadaId = DB::table('armada')->insertGetId([
        'id_akun_seller' => $sellerId,
        'nama_kendaraan' => 'Toyota Hiace',
        'jenis_kendaraan' => 'Minibus',
        'plat_nomor' => 'L '.random_int(1000, 9999).' TS',
        'kapasitas' => 12,
        'fasilitas' => 'AC, USB Charger',
    ]);

    $jadwalLama = buatJadwalReschedule($sellerId, $armadaId, [
        'tanggal_berangkat' => $overrides['tanggal_lama'] ?? today()->addDays(3)->toDateString(),
        'jam_berangkat' => $overrides['jam_lama'] ?? '08:00:00',
        'jam_tiba' => $overrides['jam_tiba_lama'] ?? '11:00:00',
        'harga_tiket' => $overrides['harga_lama'] ?? 125000,
        'kursi' => [
            ['A1', 'terpesan'],
            ['A2', 'tersedia'],
        ],
    ]);

    $penumpangId = DB::table('penumpang')->insertGetId([
        'nama_penumpang' => 'Zayn Malik',
        'nomor_telepon' => '081234567890',
        'email' => 'zayn@example.com',
        'status_penumpang' => 'aktif',
    ]);

    $kodeBooking = $overrides['kode_booking'] ?? 'TRV-RS001';

    $pemesananId = DB::table('pemesanan_travel')->insertGetId([
        'kode_booking' => $kodeBooking,
        'id_akun_buyer' => (int) ($overrides['buyer_id'] ?? 1),
        'id_penumpang' => $penumpangId,
        'id_jadwal' => $jadwalLama['jadwal_id'],
        'id_kursi' => $jadwalLama['kursi_ids']['A1'],
        'titik_jemput' => 'Terminal Purabaya',
        'titik_antar' => 'Terminal Arjosari',
        'total_harga' => $overrides['harga_lama'] ?? 125000,
        'status_pemesanan' => $overrides['status_pemesanan'] ?? 'dikonfirmasi',
        'tanggal_pemesanan' => now()->toDateTimeString(),
    ]);

    DB::table('pembayaran')->insert([
        'id_pemesanan' => $pemesananId,
        'metode_pembayaran' => 'E-Wallet & QRIS',
        'harga_tiket' => $overrides['harga_lama'] ?? 125000,
        'biaya_layanan' => 5000,
        'total_pembayaran' => ((float) ($overrides['harga_lama'] ?? 125000)) + 5000,
        'status_pembayaran' => 'lunas',
        'waktu_pembayaran' => now()->toDateTimeString(),
    ]);

    return [
        'seller_id' => $sellerId,
        'armada_id' => $armadaId,
        'jadwal_id' => $jadwalLama['jadwal_id'],
        'kursi_id' => $jadwalLama['kursi_ids']['A1'],
        'pemesanan_id' => $pemesananId,
        'penumpang_id' => $penumpangId,
        'kode_booking' => $kodeBooking,
    ];
}

## Dikerjakan oleh Muhammad Ghazy (134)
test('route alur reschedule buyer terdaftar', function (): void {
    expect(route('buyer.reschedule.create', 1))->toContain('/buyer/reschedule/1');
    expect(route('buyer.reschedule.search', 1))->toContain('/buyer/reschedule/1/ketersediaan');
    expect(route('buyer.reschedule.price', 1))->toContain('/buyer/reschedule/1/biaya');
    expect(route('buyer.reschedule.confirm', 1))->toContain('/buyer/reschedule/1/konfirmasi');
    expect(route('buyer.reschedule.store', 1))->toContain('/buyer/reschedule/1');
    expect(route('buyer.reschedule.success', 1))->toContain('/buyer/reschedule/hasil/1/berhasil');
    expect(route('buyer.reschedule.rejected', 1))->toContain('/buyer/reschedule/hasil/1/ditolak');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('guest diarahkan ke halaman login buyer saat membuka alur reschedule', function (): void {
    $pesanan = buatPesananReschedule();

    $this->get(route('buyer.reschedule.create', $pesanan['pemesanan_id']))
        ->assertRedirect(route('buyer.login'));

    $this->post(route('buyer.reschedule.search', $pesanan['pemesanan_id']), [
        'tanggal_baru' => today()->addDays(4)->toDateString(),
        'alasan' => 'Perubahan jadwal',
    ])->assertRedirect(route('buyer.login'));

    $this->post(route('buyer.reschedule.store', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $pesanan['jadwal_id'],
        'alasan' => 'Perubahan jadwal',
    ])->assertRedirect(route('buyer.login'));
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('buyer dapat membuka formulir reschedule untuk pesanan aktifnya', function (): void {
    $pesanan = buatPesananReschedule();
    $jadwalBaru = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'tanggal_berangkat' => today()->addDays(5)->toDateString(),
    ]);

    masukSebagaiBuyerReschedule(1);

    $this->get(route('buyer.reschedule.create', $pesanan['pemesanan_id']))
        ->assertOk()
        ->assertViewIs('buyer.reschedule.choose-date')
        ->assertViewHas('pilihanTanggal', fn ($pilihan): bool => $pilihan->contains(today()->addDays(5)->toDateString()))
        ->assertSeeText('Reschedule Trip')
        ->assertSeeText($pesanan['kode_booking'])
        ->assertSeeText('Surabaya')
        ->assertSeeText('Malang')
        ->assertSeeText('Kursi A1');

    expect($jadwalBaru['jadwal_id'])->toBeInt();
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('buyer tidak dapat mengakses pesanan milik buyer lain pada alur reschedule', function (): void {
    $pesanan = buatPesananReschedule(['buyer_id' => 1]);
    $jadwalBaru = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id']);

    masukSebagaiBuyerReschedule(2);

    $this->get(route('buyer.reschedule.create', $pesanan['pemesanan_id']))
        ->assertNotFound();

    $this->post(route('buyer.reschedule.search', $pesanan['pemesanan_id']), [
        'tanggal_baru' => today()->addDays(4)->toDateString(),
        'alasan' => 'Perubahan jadwal',
    ])->assertNotFound();

    $this->post(route('buyer.reschedule.price', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalBaru['jadwal_id'],
        'alasan' => 'Perubahan jadwal',
    ])->assertNotFound();

    $this->post(route('buyer.reschedule.confirm', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalBaru['jadwal_id'],
        'alasan' => 'Perubahan jadwal',
    ])->assertNotFound();

    $this->post(route('buyer.reschedule.store', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalBaru['jadwal_id'],
        'alasan' => 'Perubahan jadwal',
    ])->assertNotFound();

    expect(DB::table('pengajuan_reschedule')->count())->toBe(0);
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('formulir reschedule memvalidasi tanggal dan alasan', function (): void {
    $pesanan = buatPesananReschedule();
    masukSebagaiBuyerReschedule(1);

    $this->from(route('buyer.reschedule.create', $pesanan['pemesanan_id']))
        ->post(route('buyer.reschedule.search', $pesanan['pemesanan_id']), [])
        ->assertRedirect(route('buyer.reschedule.create', $pesanan['pemesanan_id']))
        ->assertSessionHasErrors(['tanggal_baru', 'alasan']);

    $this->from(route('buyer.reschedule.create', $pesanan['pemesanan_id']))
        ->post(route('buyer.reschedule.search', $pesanan['pemesanan_id']), [
            'tanggal_baru' => today()->subDay()->toDateString(),
            'alasan' => 'Perubahan jadwal',
        ])
        ->assertSessionHasErrors(['tanggal_baru']);

    $this->from(route('buyer.reschedule.create', $pesanan['pemesanan_id']))
        ->post(route('buyer.reschedule.store', $pesanan['pemesanan_id']), [
            'id_jadwal_baru' => $pesanan['jadwal_id'],
        ])
        ->assertSessionHasErrors(['alasan']);
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('buyer dapat mencari jadwal pengganti yang tersedia beserta biaya tambahan', function (): void {
    $pesanan = buatPesananReschedule();

    $tanggalBaru = today()->addDays(4)->toDateString();
    $jadwalTersedia = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'tanggal_berangkat' => $tanggalBaru,
        'jam_berangkat' => '13:00:00',
        'harga_tiket' => 150000,
        'kursi' => [
            ['A1', 'tersedia'],
            ['A2', 'tersedia'],
            ['A3', 'terpesan'],
        ],
    ]);

    // Jadwal tanpa kursi tersedia tidak boleh muncul.
    buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'tanggal_berangkat' => $tanggalBaru,
        'jam_berangkat' => '18:00:00',
        'kursi' => [
            ['A1', 'terpesan'],
            ['A2', 'terpesan'],
        ],
    ]);

    // Rute berbeda tidak boleh muncul.
    buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'kota_tujuan' => 'Jakarta',
        'tanggal_berangkat' => $tanggalBaru,
    ]);

    masukSebagaiBuyerReschedule(1);

    $this->post(route('buyer.reschedule.search', $pesanan['pemesanan_id']), [
        'tanggal_baru' => $tanggalBaru,
        'jam_baru' => '',
        'alasan' => 'Perubahan jadwal meeting',
    ])
        ->assertOk()
        ->assertViewIs('buyer.reschedule.select-schedule')
        ->assertViewHas(
            'jadwalTersedia',
            fn ($jadwal): bool => $jadwal->count() === 1
                && $jadwal->first()->id_jadwal === $jadwalTersedia['jadwal_id']
                && (int) $jadwal->first()->kursi_tersedia_count === 2
                && (float) $jadwal->first()->biaya_tambahan === 75000.0,
        )
        ->assertSeeText('2 Seats left')
        ->assertSeeText('Rp 150.000')
        ->assertSeeText('Rp 75.000')
        ->assertDontSeeText('18:00');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('pencarian jadwal pengganti dapat difilter berdasarkan jam keberangkatan', function (): void {
    $pesanan = buatPesananReschedule();
    $tanggalBaru = today()->addDays(4)->toDateString();

    $jadwalSiang = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'tanggal_berangkat' => $tanggalBaru,
        'jam_berangkat' => '13:00:00',
    ]);
    buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'tanggal_berangkat' => $tanggalBaru,
        'jam_berangkat' => '17:00:00',
    ]);

    masukSebagaiBuyerReschedule(1);

    $this->post(route('buyer.reschedule.search', $pesanan['pemesanan_id']), [
        'tanggal_baru' => $tanggalBaru,
        'jam_baru' => '13:00',
        'alasan' => 'Perubahan jadwal meeting',
    ])
        ->assertOk()
        ->assertViewHas(
            'jadwalTersedia',
            fn ($jadwal): bool => $jadwal->count() === 1
                && $jadwal->first()->id_jadwal === $jadwalSiang['jadwal_id'],
        );

    $this->post(route('buyer.reschedule.search', $pesanan['pemesanan_id']), [
        'tanggal_baru' => today()->addDays(9)->toDateString(),
        'alasan' => 'Perubahan jadwal meeting',
    ])
        ->assertOk()
        ->assertSeeText('Jadwal tidak tersedia');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('buyer dapat melihat detail biaya reschedule', function (): void {
    $pesanan = buatPesananReschedule();
    $jadwalBaru = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'jam_berangkat' => '13:00:00',
        'harga_tiket' => 150000,
    ]);

    masukSebagaiBuyerReschedule(1);

    $this->post(route('buyer.reschedule.price', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalBaru['jadwal_id'],
        'alasan' => 'Perubahan jadwal meeting',
    ])
        ->assertOk()
        ->assertViewIs('buyer.reschedule.price-detail')
        ->assertSeeText('Detail Harga')
        ->assertSeeText('Reschedule Fee')
        ->assertSeeText('Rp 50.000')
        ->assertSeeText('Selisih Harga Tiket')
        ->assertSeeText('Rp 25.000')
        ->assertSeeText('Rp 75.000')
        ->assertSeeText('13:00');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('buyer tidak dapat memilih jadwal lama atau jadwal rute berbeda pada detail biaya', function (): void {
    $pesanan = buatPesananReschedule();
    $jadwalBedaRute = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'kota_tujuan' => 'Jakarta',
    ]);

    masukSebagaiBuyerReschedule(1);

    $this->post(route('buyer.reschedule.price', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $pesanan['jadwal_id'],
        'alasan' => 'Perubahan jadwal meeting',
    ])->assertNotFound();

    $this->post(route('buyer.reschedule.price', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalBedaRute['jadwal_id'],
        'alasan' => 'Perubahan jadwal meeting',
    ])->assertNotFound();
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('buyer dapat melihat halaman konfirmasi reschedule', function (): void {
    $pesanan = buatPesananReschedule();
    $jadwalBaru = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'tanggal_berangkat' => today()->addDays(4)->toDateString(),
        'jam_berangkat' => '13:00:00',
        'harga_tiket' => 150000,
    ]);

    masukSebagaiBuyerReschedule(1);

    $this->post(route('buyer.reschedule.confirm', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalBaru['jadwal_id'],
        'alasan' => 'Perubahan jadwal meeting',
    ])
        ->assertOk()
        ->assertViewIs('buyer.reschedule.confirmation')
        ->assertSeeText('Konfirmasi Jadwal')
        ->assertSeeText('Jadwal Lama')
        ->assertSeeText('Jadwal Baru')
        ->assertSeeText('08:00')
        ->assertSeeText('13:00')
        ->assertSeeText('Perubahan jadwal meeting')
        ->assertSeeText('Total Pembayaran')
        ->assertSeeText('Rp 75.000');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('pengajuan reschedule yang memenuhi ketentuan memperbarui jadwal, kursi, dan menampilkan halaman berhasil', function (): void {
    $pesanan = buatPesananReschedule();
    $jadwalBaru = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'tanggal_berangkat' => today()->addDays(4)->toDateString(),
        'jam_berangkat' => '13:00:00',
        'jam_tiba' => '16:30:00',
        'harga_tiket' => 150000,
        'kursi' => [
            ['A1', 'tersedia'],
            ['A2', 'tersedia'],
        ],
    ]);

    masukSebagaiBuyerReschedule(1);

    $response = $this->post(route('buyer.reschedule.store', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalBaru['jadwal_id'],
        'alasan' => 'Perubahan jadwal meeting',
    ]);

    $reschedule = DB::table('pengajuan_reschedule')->first();

    expect($reschedule)->not->toBeNull();
    $response->assertRedirect(route('buyer.reschedule.success', $reschedule->id_reschedule));

    expect($reschedule->id_akun_buyer)->toBe(1);
    expect($reschedule->id_pemesanan)->toBe($pesanan['pemesanan_id']);
    expect($reschedule->id_jadwal_baru)->toBe($jadwalBaru['jadwal_id']);
    expect(Carbon::parse($reschedule->tanggal_baru)->toDateString())
        ->toBe(today()->addDays(4)->toDateString());
    expect($reschedule->jam_baru)->toBe('13:00:00');
    expect($reschedule->alasan)->toBe('Perubahan jadwal meeting');
    expect((float) $reschedule->biaya_tambahan)->toBe(75000.0);
    expect($reschedule->status_reschedule)->toBe('disetujui');
    expect($reschedule->alasan_penolakan)->toBeNull();

    $pemesanan = DB::table('pemesanan_travel')->where('id_pemesanan', $pesanan['pemesanan_id'])->first();

    expect((int) $pemesanan->id_jadwal)->toBe($jadwalBaru['jadwal_id']);
    expect((int) $pemesanan->id_kursi)->toBe($jadwalBaru['kursi_ids']['A1']);
    expect((float) $pemesanan->total_harga)->toBe(150000.0);
    expect(DB::table('kursi')->where('id_kursi', $pesanan['kursi_id'])->value('status_kursi'))->toBe('tersedia');
    expect(DB::table('kursi')->where('id_kursi', $jadwalBaru['kursi_ids']['A1'])->value('status_kursi'))->toBe('terpesan');

    $this->get(route('buyer.reschedule.success', $reschedule->id_reschedule))
        ->assertOk()
        ->assertViewIs('buyer.reschedule.success')
        ->assertSeeText('Reschedule Berhasil!')
        ->assertSeeText($pesanan['kode_booking'])
        ->assertSeeText('Surabaya')
        ->assertSeeText('Malang')
        ->assertSeeText('13:00')
        ->assertSeeText('16:30')
        ->assertSeeText('Kursi A1')
        ->assertSeeText('Zayn Malik')
        ->assertSeeText('Rp 150.000')
        ->assertSeeText('Rp 75.000')
        ->assertSeeText('Perubahan jadwal meeting');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('reschedule memilih kursi tersedia lain jika nomor kursi lama tidak tersedia pada jadwal baru', function (): void {
    $pesanan = buatPesananReschedule();
    $jadwalBaru = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'kursi' => [
            ['A1', 'terpesan'],
            ['A2', 'tersedia'],
            ['A3', 'tersedia'],
        ],
    ]);

    masukSebagaiBuyerReschedule(1);

    $this->post(route('buyer.reschedule.store', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalBaru['jadwal_id'],
        'alasan' => 'Perubahan jadwal meeting',
    ])->assertRedirect();

    $pemesanan = DB::table('pemesanan_travel')->where('id_pemesanan', $pesanan['pemesanan_id'])->first();

    expect((int) $pemesanan->id_kursi)->toBe($jadwalBaru['kursi_ids']['A2']);
    expect(DB::table('kursi')->where('id_kursi', $jadwalBaru['kursi_ids']['A1'])->value('status_kursi'))->toBe('terpesan');
    expect(DB::table('kursi')->where('id_kursi', $jadwalBaru['kursi_ids']['A2'])->value('status_kursi'))->toBe('terpesan');
    expect(DB::table('kursi')->where('id_kursi', $pesanan['kursi_id'])->value('status_kursi'))->toBe('tersedia');
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('pengajuan reschedule ditolak dan menampilkan halaman ditolak saat melewati batas 12 jam', function (): void {
    $waktuLama = now()->addHours(6);
    $pesanan = buatPesananReschedule([
        'tanggal_lama' => $waktuLama->toDateString(),
        'jam_lama' => $waktuLama->format('H:i:s'),
        'jam_tiba_lama' => $waktuLama->copy()->addHours(2)->format('H:i:s'),
    ]);
    $jadwalBaru = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id']);

    masukSebagaiBuyerReschedule(1);

    $response = $this->post(route('buyer.reschedule.store', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalBaru['jadwal_id'],
        'alasan' => 'Perubahan mendadak',
    ]);

    $reschedule = DB::table('pengajuan_reschedule')->first();

    expect($reschedule)->not->toBeNull();
    expect($reschedule->status_reschedule)->toBe('ditolak');
    expect($reschedule->alasan_penolakan)->toContain('12 jam');
    $response->assertRedirect(route('buyer.reschedule.rejected', $reschedule->id_reschedule));

    $pemesanan = DB::table('pemesanan_travel')->where('id_pemesanan', $pesanan['pemesanan_id'])->first();

    expect((int) $pemesanan->id_jadwal)->toBe($pesanan['jadwal_id']);
    expect((int) $pemesanan->id_kursi)->toBe($pesanan['kursi_id']);
    expect(DB::table('kursi')->where('id_kursi', $jadwalBaru['kursi_ids']['A1'])->value('status_kursi'))->toBe('tersedia');

    $this->get(route('buyer.reschedule.rejected', $reschedule->id_reschedule))
        ->assertOk()
        ->assertViewIs('buyer.reschedule.rejected')
        ->assertSeeText('Reschedule Ditolak')
        ->assertSeeText('12 jam')
        ->assertSeeText($pesanan['kode_booking'])
        ->assertSeeText('Surabaya')
        ->assertSeeText('Malang');

    $this->get(route('buyer.reschedule.success', $reschedule->id_reschedule))
        ->assertNotFound();
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('pengajuan reschedule ditolak saat pesanan tidak aktif', function (): void {
    $pesanan = buatPesananReschedule(['status_pemesanan' => 'selesai']);
    $jadwalBaru = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id']);

    masukSebagaiBuyerReschedule(1);

    $this->post(route('buyer.reschedule.store', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalBaru['jadwal_id'],
        'alasan' => 'Perubahan jadwal meeting',
    ])->assertRedirect();

    $reschedule = DB::table('pengajuan_reschedule')->first();

    expect($reschedule->status_reschedule)->toBe('ditolak');
    expect($reschedule->alasan_penolakan)->toContain('tidak aktif');
    expect((int) DB::table('pemesanan_travel')->where('id_pemesanan', $pesanan['pemesanan_id'])->value('id_jadwal'))
        ->toBe($pesanan['jadwal_id']);
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('pengajuan reschedule ditolak saat jadwal baru sama, rute berbeda, atau kursi habis', function (): void {
    $pesanan = buatPesananReschedule();
    $jadwalBedaRute = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'kota_tujuan' => 'Jakarta',
    ]);
    $jadwalKursiHabis = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id'], [
        'jam_berangkat' => '17:00:00',
        'kursi' => [
            ['A1', 'terpesan'],
            ['A2', 'terpesan'],
        ],
    ]);

    masukSebagaiBuyerReschedule(1);

    $this->post(route('buyer.reschedule.store', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $pesanan['jadwal_id'],
        'alasan' => 'Jadwal sama',
    ])->assertRedirect();

    $this->post(route('buyer.reschedule.store', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalBedaRute['jadwal_id'],
        'alasan' => 'Rute berbeda',
    ])->assertRedirect();

    $this->post(route('buyer.reschedule.store', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalKursiHabis['jadwal_id'],
        'alasan' => 'Kursi habis',
    ])->assertRedirect();

    $alasanPenolakan = DB::table('pengajuan_reschedule')
        ->orderBy('id_reschedule')
        ->pluck('alasan_penolakan')
        ->all();

    expect($alasanPenolakan)->toHaveCount(3);
    expect($alasanPenolakan[0])->toContain('berbeda');
    expect($alasanPenolakan[1])->toContain('Rute');
    expect($alasanPenolakan[2])->toContain('Kursi');
    expect(DB::table('pengajuan_reschedule')->where('status_reschedule', 'ditolak')->count())->toBe(3);

    $pemesanan = DB::table('pemesanan_travel')->where('id_pemesanan', $pesanan['pemesanan_id'])->first();

    expect((int) $pemesanan->id_jadwal)->toBe($pesanan['jadwal_id']);
    expect((int) $pemesanan->id_kursi)->toBe($pesanan['kursi_id']);
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('buyer tidak dapat melihat halaman hasil reschedule milik buyer lain', function (): void {
    $pesanan = buatPesananReschedule(['buyer_id' => 1]);
    $jadwalBaru = buatJadwalReschedule($pesanan['seller_id'], $pesanan['armada_id']);

    masukSebagaiBuyerReschedule(1);

    $this->post(route('buyer.reschedule.store', $pesanan['pemesanan_id']), [
        'id_jadwal_baru' => $jadwalBaru['jadwal_id'],
        'alasan' => 'Perubahan jadwal meeting',
    ]);

    $reschedule = DB::table('pengajuan_reschedule')->first();

    $this->get(route('buyer.reschedule.success', $reschedule->id_reschedule))
        ->assertOk();

    masukSebagaiBuyerReschedule(2);

    $this->get(route('buyer.reschedule.success', $reschedule->id_reschedule))
        ->assertNotFound();
});

## Dikerjakan oleh Muhammad Ghazy (134)
test('halaman pesanan saya menampilkan tombol reschedule untuk pesanan aktif', function (): void {
    $pesananAktif = buatPesananReschedule(['kode_booking' => 'TRV-AKTIF']);
    buatPesananReschedule([
        'kode_booking' => 'TRV-SELESAI',
        'buyer_id' => 1,
        'status_pemesanan' => 'selesai',
    ]);

    masukSebagaiBuyerReschedule(1);

    $this->get(route('buyer.bookings.index'))
        ->assertOk()
        ->assertSee(route('buyer.reschedule.create', $pesananAktif['pemesanan_id']), false)
        ->assertSeeText('Reschedule');
});
