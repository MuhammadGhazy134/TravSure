<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan harga tiket pada jadwal travel.
     *
     * Harga dibutuhkan pada alur pencarian, detail jadwal, dan pembuatan
     * pemesanan. Migration lama tidak diubah agar riwayat tetap konsisten.
     */
    public function up(): void
    {
        Schema::table('jadwal_travel', function (Blueprint $table) {
            $table->decimal('harga_tiket', 12, 2)
                ->default(0.00)
                ->after('jam_tiba');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_travel', function (Blueprint $table) {
            $table->dropColumn('harga_tiket');
        });
    }
};
