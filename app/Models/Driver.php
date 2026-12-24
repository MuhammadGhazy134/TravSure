<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    protected function casts(): array
    {
        return [
            'rating' => 'decimal:2',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(AkunSeller::class, 'id_akun_seller', 'id_akun_seller');
    }

    public function penugasan(): HasMany
    {
        return $this->hasMany(PenugasanDriver::class, 'id_driver', 'id_driver');
    }
}
