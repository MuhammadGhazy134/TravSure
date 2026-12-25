<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Dikerjakan oleh Muhammad Ghazy (134)
class Perjalanan extends Model
{
    public const STATUS_BELUM_DIMULAI = 'belum_dimulai';

    public const STATUS_MENUJU_LOKASI = 'menuju_lokasi';

    public const STATUS_PENUMPANG_DIJEMPUT = 'penumpang_dijemput';

    public const STATUS_DALAM_PERJALANAN = 'dalam_perjalanan';

    public const STATUS_SELESAI = 'selesai';

    protected $table = 'perjalanan';

    protected $primaryKey = 'id_perjalanan';

    public $timestamps = false;

    protected $fillable = [
        'id_jadwal',
        'status_perjalanan',
    ];

    // Dikerjakan oleh Muhammad Ghazy (134)
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalTravel::class, 'id_jadwal', 'id_jadwal');
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    public function pemesanans(): HasMany
    {
        return $this->hasMany(PemesananTravel::class, 'id_perjalanan', 'id_perjalanan');
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    public function tripTracking(): HasMany
    {
        return $this->hasMany(TripTracking::class, 'id_perjalanan', 'id_perjalanan')
            ->orderByDesc('waktu_update')
            ->orderByDesc('id_tracking');
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Label status perjalanan untuk ditampilkan ke buyer.
     */
    public function labelStatus(): string
    {
        return match ($this->status_perjalanan) {
            self::STATUS_BELUM_DIMULAI => 'Belum dimulai',
            self::STATUS_MENUJU_LOKASI => 'Driver menuju lokasi',
            self::STATUS_PENUMPANG_DIJEMPUT => 'Penumpang dijemput',
            self::STATUS_DALAM_PERJALANAN => 'Dalam perjalanan',
            self::STATUS_SELESAI => 'Perjalanan selesai',
            default => ucfirst(str_replace('_', ' ', (string) $this->status_perjalanan)),
        };
    }
}
