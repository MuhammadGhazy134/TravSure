<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

## Dikerjakan oleh Muhammad Ghazy (134)
class JadwalTravel extends Model
{
    protected $table = 'jadwal_travel';

    protected $primaryKey = 'id_jadwal';

    public $timestamps = false;

    protected $fillable = [
        'id_akun_seller',
        'id_armada',
        'kota_asal',
        'kota_tujuan',
        'titik_keberangkatan',
        'tanggal_berangkat',
        'jam_berangkat',
        'jam_tiba',
        'harga_tiket',
    ];

    ## Dikerjakan oleh Muhammad Ghazy (134)
    protected function casts(): array
    {
        return [
            'tanggal_berangkat' => 'date',
            'harga_tiket' => 'decimal:2',
        ];
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function armada(): BelongsTo
    {
        return $this->belongsTo(Armada::class, 'id_armada', 'id_armada');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function kursi(): HasMany
    {
        return $this->hasMany(Kursi::class, 'id_jadwal', 'id_jadwal');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function kursiTersedia(): HasMany
    {
        return $this->hasMany(Kursi::class, 'id_jadwal', 'id_jadwal')
            ->where('status_kursi', Kursi::STATUS_TERSEDIA);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function pemesanans(): HasMany
    {
        return $this->hasMany(PemesananTravel::class, 'id_jadwal', 'id_jadwal');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Jadwal yang belum berangkat atau berangkat hari ini.
     */
    public function scopeAkanBerangkat(Builder $query): Builder
    {
        $today = now()->toDateString();
        $now = now()->format('H:i:s');

        return $query->where(function (Builder $query) use ($today, $now): void {
            $query->where('tanggal_berangkat', '>', $today)
                ->orWhere(function (Builder $query) use ($today, $now): void {
                    $query->where('tanggal_berangkat', $today)
                        ->where('jam_berangkat', '>=', $now);
                });
        });
    }
}
