<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

## Dikerjakan oleh Muhammad Ghazy (134)
class Kursi extends Model
{
    public const STATUS_TERSEDIA = 'tersedia';

    public const STATUS_TERPESAN = 'terpesan';

    protected $table = 'kursi';

    protected $primaryKey = 'id_kursi';

    public $timestamps = false;

    protected $fillable = [
        'id_jadwal',
        'nomor_kursi',
        'status_kursi',
    ];

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalTravel::class, 'id_jadwal', 'id_jadwal');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function pemesanans(): HasMany
    {
        return $this->hasMany(PemesananTravel::class, 'id_kursi', 'id_kursi');
    }
}
