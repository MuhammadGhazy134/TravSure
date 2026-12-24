<?php

use App\Models\AkunBuyer;
use App\Models\AkunSeller;
use App\Models\Notifikasi;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Feature test untuk use case Melihat Notifikasi Buyer dan Melihat
 * Notifikasi Seller.
 *
 * Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
 */
beforeEach(function (): void {
    Schema::dropIfExists('notifikasi');
    Schema::dropIfExists('akun_seller');
    Schema::dropIfExists('akun_buyer');

    Schema::create('akun_buyer', function (Blueprint $table): void {
        $table->bigIncrements('id_akun_buyer');
        $table->string('nama_lengkap');
        $table->string('email');
    });

    Schema::create('akun_seller', function (Blueprint $table): void {
        $table->bigIncrements('id_akun_seller');
        $table->string('nama_seller');
        $table->string('email');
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

function masukSebagaiBuyerNotifikasi(int $buyerId): void
{
    $buyer = new AkunBuyer;
    $buyer->forceFill([
        'id_akun_buyer' => $buyerId,
        'nama_lengkap' => 'Buyer '.$buyerId,
        'email' => 'buyer'.$buyerId.'@example.com',
    ]);

    test()->actingAs($buyer, 'buyer');
}

function masukSebagaiSellerNotifikasi(int $sellerId): void
{
    $seller = new AkunSeller;
    $seller->forceFill([
        'id_akun_seller' => $sellerId,
        'nama_seller' => 'Seller '.$sellerId,
        'email' => 'seller'.$sellerId.'@example.com',
    ]);

    test()->actingAs($seller, 'seller');
}

test('semua route notifikasi terdaftar', function (): void {
    expect(route('buyer.notifications'))->toContain('/buyer/notifications');
    expect(route('seller.notifications'))->toContain('/seller/notifications');
});

test('buyer tamu dibawa ke buyer.login, bukan seller.login', function (): void {
    $response = $this->get('/buyer/notifications');

    $response->assertRedirect(route('buyer.login'));
});

test('seller tamu dibawa ke seller.login, bukan buyer.login', function (): void {
    $response = $this->get('/seller/notifications');

    $response->assertRedirect(route('seller.login'));
    $response->assertRedirectToRoute('seller.login');
});

test('buyer hanya melihat notifikasi miliknya sendiri', function (): void {
    DB::table('notifikasi')->insert([
        ['id_akun_buyer' => 1, 'judul' => 'Punya Buyer 1', 'isi_pesan' => 'Pesan A'],
        ['id_akun_buyer' => 2, 'judul' => 'Punya Buyer 2', 'isi_pesan' => 'Pesan B'],
    ]);

    masukSebagaiBuyerNotifikasi(1);

    $response = $this->get('/buyer/notifications');

    $response->assertOk();
    $response->assertSee('Punya Buyer 1');
    $response->assertDontSee('Punya Buyer 2');
});

test('seller hanya melihat notifikasi miliknya sendiri', function (): void {
    DB::table('notifikasi')->insert([
        ['id_akun_seller' => 1, 'judul' => 'Punya Seller 1', 'isi_pesan' => 'Pesan A'],
        ['id_akun_seller' => 2, 'judul' => 'Punya Seller 2', 'isi_pesan' => 'Pesan B'],
    ]);

    masukSebagaiSellerNotifikasi(1);

    $response = $this->get('/seller/notifications');

    $response->assertOk();
    $response->assertSee('Punya Seller 1');
    $response->assertDontSee('Punya Seller 2');
});

test('filter transaksi hanya menampilkan notifikasi yang terkait pemesanan', function (): void {
    DB::table('notifikasi')->insert([
        ['id_akun_buyer' => 1, 'id_pemesanan' => 10, 'judul' => 'Pesanan Dikonfirmasi', 'isi_pesan' => 'Pesan A'],
        ['id_akun_buyer' => 1, 'id_pemesanan' => null, 'judul' => 'Driver Menuju Lokasi', 'isi_pesan' => 'Pesan B'],
    ]);

    masukSebagaiBuyerNotifikasi(1);

    $response = $this->get('/buyer/notifications?filter=transaksi');

    $response->assertOk();
    $response->assertSee('Pesanan Dikonfirmasi');
    $response->assertDontSee('Driver Menuju Lokasi');
});

test('filter perjalanan hanya menampilkan notifikasi yang tidak terkait pemesanan', function (): void {
    DB::table('notifikasi')->insert([
        ['id_akun_buyer' => 1, 'id_pemesanan' => 10, 'judul' => 'Pesanan Dikonfirmasi', 'isi_pesan' => 'Pesan A'],
        ['id_akun_buyer' => 1, 'id_pemesanan' => null, 'judul' => 'Driver Menuju Lokasi', 'isi_pesan' => 'Pesan B'],
    ]);

    masukSebagaiBuyerNotifikasi(1);

    $response = $this->get('/buyer/notifications?filter=perjalanan');

    $response->assertOk();
    $response->assertSee('Driver Menuju Lokasi');
    $response->assertDontSee('Pesanan Dikonfirmasi');
});

test('buyer tanpa notifikasi melihat pesan kosong', function (): void {
    masukSebagaiBuyerNotifikasi(99);

    $response = $this->get('/buyer/notifications');

    $response->assertOk();
    $response->assertSee('Belum ada notifikasi.');
});