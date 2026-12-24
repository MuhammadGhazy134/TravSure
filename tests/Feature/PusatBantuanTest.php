<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Feature test untuk use case Mengakses Pusat Bantuan dan
 * Menghubungi Customer Service.
 *
 * Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
 */
beforeEach(function (): void {
    Schema::dropIfExists('faq');
    Schema::dropIfExists('pusat_bantuan');

    Schema::create('pusat_bantuan', function (Blueprint $table): void {
        $table->bigIncrements('id_pusat_bantuan');
        $table->string('jenis_saluran', 100);
        $table->string('detail_kontak', 150)->nullable();
        $table->string('jam_operasional', 150)->nullable();
    });

    Schema::create('faq', function (Blueprint $table): void {
        $table->bigIncrements('id_faq');
        $table->unsignedBigInteger('id_pusat_bantuan')->nullable();
        $table->string('kategori', 50)->nullable();
        $table->string('judul', 200);
        $table->text('deskripsi')->nullable();
        $table->text('langkah_langkah')->nullable();
    });
});

test('semua route pusat bantuan dan customer service terdaftar', function (): void {
    expect(route('buyer.faq'))->toContain('/buyer/faq');
    expect(route('buyer.faq.pemesanan'))->toContain('/buyer/faq/pemesanan');
    expect(route('buyer.faq.reschedule'))->toContain('/buyer/faq/reschedule');
    expect(route('buyer.faq.pembayaran'))->toContain('/buyer/faq/pembayaran');
    expect(route('buyer.help.whatsapp'))->toContain('/buyer/help/whatsapp');
    expect(route('buyer.help.email'))->toContain('/buyer/help/email');
    expect(route('buyer.help.telepon'))->toContain('/buyer/help/telepon');
});

test('halaman pusat bantuan menampilkan faq sesuai pencarian', function (): void {
    DB::table('faq')->insert([
        ['kategori' => 'umum', 'judul' => 'Bagaimana cara memilih kursi?', 'deskripsi' => 'Pilih kursi yang tersedia.'],
        ['kategori' => 'umum', 'judul' => 'Apakah bisa refund?', 'deskripsi' => 'Refund mengikuti ketentuan berlaku.'],
    ]);

    $response = $this->get('/buyer/faq?cari=kursi');

    $response->assertOk();
    $response->assertSee('Bagaimana cara memilih kursi?');
    $response->assertDontSee('Apakah bisa refund?');
});

test('halaman cara pemesanan menampilkan panduan dari database', function (): void {
    DB::table('faq')->insert([
        'kategori' => 'pemesanan',
        'judul' => 'Cara Pemesanan',
        'deskripsi' => 'Langkah mudah memesan.',
        'langkah_langkah' => "Pilih rute\nPilih jadwal",
    ]);

    $response = $this->get('/buyer/faq/pemesanan');

    $response->assertOk();
    $response->assertSee('Pilih rute');
    $response->assertSee('Pilih jadwal');
});

test('halaman cara reschedule menampilkan panduan dari database', function (): void {
    DB::table('faq')->insert([
        'kategori' => 'reschedule',
        'judul' => 'Cara Reschedule',
        'deskripsi' => 'Panduan reschedule.',
        'langkah_langkah' => "Buka menu pesanan\nPilih jadwal baru",
    ]);

    $response = $this->get('/buyer/faq/reschedule');

    $response->assertOk();
    $response->assertSee('Buka menu pesanan');
    $response->assertSee('Pilih jadwal baru');
});

test('halaman cara pembayaran menampilkan panduan dari database', function (): void {
    DB::table('faq')->insert([
        'kategori' => 'pembayaran',
        'judul' => 'Cara Pembayaran',
        'deskripsi' => 'Panduan pembayaran.',
        'langkah_langkah' => "Pilih metode pembayaran\nKonfirmasi otomatis",
    ]);

    $response = $this->get('/buyer/faq/pembayaran');

    $response->assertOk();
    $response->assertSee('Pilih metode pembayaran');
});

test('tombol whatsapp redirect ke wa.me sesuai data database', function (): void {
    DB::table('pusat_bantuan')->insert([
        'jenis_saluran' => 'WhatsApp',
        'detail_kontak' => '0812-3456',
        'jam_operasional' => 'Setiap hari',
    ]);

    $response = $this->get('/buyer/help/whatsapp');

    $response->assertRedirect('https://wa.me/628123456');
});

test('tombol email redirect ke mailto sesuai data database', function (): void {
    DB::table('pusat_bantuan')->insert([
        'jenis_saluran' => 'Email',
        'detail_kontak' => 'cs@travsure.test',
        'jam_operasional' => 'Setiap hari',
    ]);

    $response = $this->get('/buyer/help/email');

    $response->assertRedirect('mailto:cs@travsure.test');
});

test('tombol telepon redirect ke tel sesuai data database', function (): void {
    DB::table('pusat_bantuan')->insert([
        'jenis_saluran' => 'Telepon',
        'detail_kontak' => '0215050',
        'jam_operasional' => 'Setiap hari',
    ]);

    $response = $this->get('/buyer/help/telepon');

    $response->assertRedirect('tel:62215050');
});

test('tombol whatsapp menampilkan halaman error jika kontak kosong', function (): void {
    $response = $this->get('/buyer/help/whatsapp');

    $response->assertOk();
    $response->assertSee('Gagal memuat tampilan');
});