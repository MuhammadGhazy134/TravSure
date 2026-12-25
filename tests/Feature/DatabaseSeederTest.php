<?php

use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Dikerjakan oleh Muhammad Ghazy (134)
beforeEach(function (): void {
    Schema::dropIfExists('faq');
    Schema::dropIfExists('pusat_bantuan');
    Schema::dropIfExists('notifikasi');
    Schema::dropIfExists('trip_tracking');
    Schema::dropIfExists('penugasan_driver');
    Schema::dropIfExists('pembayaran');
    Schema::dropIfExists('perjalanan');
    Schema::dropIfExists('pemesanan_travel');
    Schema::dropIfExists('kursi');
    Schema::dropIfExists('jadwal_travel');
    Schema::dropIfExists('penumpang');
    Schema::dropIfExists('driver');
    Schema::dropIfExists('armada');
    Schema::dropIfExists('akun_seller');
    Schema::dropIfExists('akun_buyer');

    Schema::create('akun_buyer', function (Blueprint $table): void {
        $table->bigIncrements('id_akun_buyer');
        $table->string('nama_lengkap', 150);
        $table->string('email', 150)->unique();
        $table->string('nomor_hp', 25);
        $table->string('kata_sandi', 255);
        $table->boolean('persetujuan_syarat_ketentuan')->default(false);
        $table->timestamp('created_at')->nullable();
        $table->timestamp('updated_at')->nullable();
    });

    Schema::create('akun_seller', function (Blueprint $table): void {
        $table->bigIncrements('id_akun_seller');
        $table->string('nama_seller', 150);
        $table->string('email', 150)->unique();
        $table->string('kata_sandi', 255);
        $table->timestamp('created_at')->nullable();
        $table->timestamp('updated_at')->nullable();
    });

    Schema::create('armada', function (Blueprint $table): void {
        $table->bigIncrements('id_armada');
        $table->unsignedBigInteger('id_akun_seller');
        $table->string('nama_kendaraan', 150);
        $table->string('jenis_kendaraan', 100)->nullable();
        $table->string('plat_nomor', 20)->unique();
        $table->unsignedSmallInteger('kapasitas');
        $table->text('fasilitas')->nullable();
    });

    Schema::create('driver', function (Blueprint $table): void {
        $table->bigIncrements('id_driver');
        $table->unsignedBigInteger('id_akun_seller');
        $table->string('kode_driver', 50)->unique();
        $table->string('nama_driver', 150);
        $table->string('nomor_telepon', 25)->nullable();
        $table->decimal('rating', 3, 2)->nullable();
        $table->string('status_ketersediaan', 50)->default('tersedia');
        $table->string('lokasi_terkini', 255)->nullable();
        $table->string('masa_kerja', 100)->nullable();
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

        $table->unique(['id_jadwal', 'nomor_kursi'], 'uq_kursi_per_jadwal');
    });

    Schema::create('penumpang', function (Blueprint $table): void {
        $table->bigIncrements('id_penumpang');
        $table->string('nama_penumpang', 150);
        $table->string('nomor_telepon', 25)->nullable();
        $table->string('email', 150)->nullable();
        $table->string('status_penumpang', 50)->default('aktif');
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

    Schema::create('notifikasi', function (Blueprint $table): void {
        $table->bigIncrements('id_notifikasi');
        $table->unsignedBigInteger('id_akun_buyer')->nullable();
        $table->unsignedBigInteger('id_akun_seller')->nullable();
        $table->unsignedBigInteger('id_pemesanan')->nullable();
        $table->string('judul', 200);
        $table->text('isi_pesan');
        $table->string('estimasi_kedatangan', 100)->nullable();
    });

    Schema::create('pusat_bantuan', function (Blueprint $table): void {
        $table->bigIncrements('id_pusat_bantuan');
        $table->string('jenis_saluran', 100);
        $table->string('detail_kontak', 255);
        $table->string('jam_operasional', 150)->nullable();
    });

    Schema::create('faq', function (Blueprint $table): void {
        $table->bigIncrements('id_faq');
        $table->unsignedBigInteger('id_pusat_bantuan');
        $table->string('kategori', 100);
        $table->string('judul', 200);
        $table->text('deskripsi')->nullable();
        $table->text('langkah_langkah')->nullable();
    });
});

// Dikerjakan oleh Muhammad Ghazy (134)
test('DatabaseSeeder memanggil semua seeder demo dan aman dijalankan dua kali', function (): void {
    $this->seed(DatabaseSeeder::class);

    $jumlahTabel = [
        'akun_buyer' => 1,
        'akun_seller' => 1,
        'armada' => 2,
        'jadwal_travel' => 7,
        'kursi' => 70,
        'penumpang' => 4,
        'driver' => 1,
        'pemesanan_travel' => 4,
        'pembayaran' => 3,
        'penugasan_driver' => 1,
        'perjalanan' => 1,
        'trip_tracking' => 1,
        'notifikasi' => 1,
        'pusat_bantuan' => 3,
        'faq' => 3,
    ];

    foreach ($jumlahTabel as $tabel => $jumlah) {
        expect(DB::table($tabel)->count())->toBe($jumlah);
    }

    expect(DB::table('pemesanan_travel')->where('kode_booking', 'TRV-88291')->exists())->toBeTrue();
    expect(DB::table('pemesanan_travel')->where('kode_booking', 'TRV-RS001')->exists())->toBeTrue();
    expect(DB::table('driver')->where('kode_driver', 'DRV-001')->value('nama_driver'))
        ->toBe('Budi Santoso');
    expect(DB::table('notifikasi')->where('judul', 'Driver sedang menuju lokasi')->exists())->toBeTrue();
    expect(DB::table('pusat_bantuan')->where('jenis_saluran', 'WhatsApp')->exists())->toBeTrue();
    expect(DB::table('faq')->where('judul', 'Cara Pemesanan')->exists())->toBeTrue();

    $this->seed(DatabaseSeeder::class);

    foreach ($jumlahTabel as $tabel => $jumlah) {
        expect(DB::table($tabel)->count())->toBe($jumlah);
    }
});
