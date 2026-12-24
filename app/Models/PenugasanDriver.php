<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

## Dikerjakan oleh Muhammad Ghazy (134)
class PenugasanDriver extends Model
{
    protected $table = 'penugasan_driver';

    protected $primaryKey = 'id_penugasan';

    public $timestamps = false;

    protected $fillable = [
        'id_akun_seller',
        'id_jadwal',
        'id_pemesanan',
        'id_driver',
        'id_armada',
        'status_penugasan',
    ];

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function seller(): BelongsTo
    {
        return $this->belongsTo(AkunSeller::class, 'id_akun_seller', 'id_akun_seller');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalTravel::class, 'id_jadwal', 'id_jadwal');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(PemesananTravel::class, 'id_pemesanan', 'id_pemesanan');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class, 'id_driver', 'id_driver');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function armada(): BelongsTo
    {
        return $this->belongsTo(Armada::class, 'id_armada', 'id_armada');
    }
}
