<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Dikerjakan oleh Muhammad Ghazy (134)
class Driver extends Model
{
    protected $table = 'driver';

    protected $primaryKey = 'id_driver';

    public $timestamps = false;

    protected $fillable = [
        'id_akun_seller',
        'kode_driver',
        'nama_driver',
        'nomor_telepon',
        'rating',
        'status_ketersediaan',
        'lokasi_terkini',
        'masa_kerja',
    ];

    // Dikerjakan oleh Muhammad Ghazy (134)
    protected function casts(): array
    {
        return [
            'rating' => 'decimal:2',
        ];
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    public function seller(): BelongsTo
    {
        return $this->belongsTo(AkunSeller::class, 'id_akun_seller', 'id_akun_seller');
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    public function penugasan(): HasMany
    {
        return $this->hasMany(PenugasanDriver::class, 'id_driver', 'id_driver');
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Label ketersediaan driver untuk ditampilkan ke buyer.
     */
    public function labelKetersediaan(): string
    {
        return match ((string) $this->status_ketersediaan) {
            'tersedia' => 'Tersedia',
            'bertugas' => 'Bertugas',
            'tidak_tersedia' => 'Tidak tersedia',
            default => ucfirst(str_replace('_', ' ', (string) $this->status_ketersediaan)),
        };
    }
}
