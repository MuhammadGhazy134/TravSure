<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

## Dikerjakan oleh Muhammad Ghazy (134)
return new class extends Migration
{
    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menyimpan hasil validasi pengajuan reschedule (berhasil/ditolak)
     * beserta alasan penolakan.
     */
    public function up(): void
    {
        Schema::table('pengajuan_reschedule', function (Blueprint $table) {
            $table->string('status_reschedule', 50)->default('menunggu')->after('biaya_tambahan');
            $table->text('alasan_penolakan')->nullable()->after('status_reschedule');
        });
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_reschedule', function (Blueprint $table) {
            $table->dropColumn(['status_reschedule', 'alasan_penolakan']);
        });
    }
};
