<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Dikerjakan oleh Muhammad Ghazy (134)
class TripTracking extends Model
{
    protected $table = 'trip_tracking';

    protected $primaryKey = 'id_tracking';

    public $timestamps = false;

    protected $fillable = [
        'id_perjalanan',
        'id_driver',
        'lokasi',
        'waktu_update',
    ];

    // Dikerjakan oleh Muhammad Ghazy (134)
    protected function casts(): array
    {
        return [
            'waktu_update' => 'datetime',
        ];
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    public function perjalanan(): BelongsTo
    {
        return $this->belongsTo(Perjalanan::class, 'id_perjalanan', 'id_perjalanan');
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class, 'id_driver', 'id_driver');
    }
}
