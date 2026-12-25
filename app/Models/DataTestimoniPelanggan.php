<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model "DataTestimoniPelanggan" sesuai Class Diagram TravSure v1.0.
 *
 * 5026241150_Muhammad Rafi Aryandono_Melihat Testimoni
 * 5026241150_Muhammad Rafi Aryandono_Memberikan Testimoni
 * 5026241150_Muhammad Rafi Aryandono_Mengelola Testimoni
 */
class DataTestimoniPelanggan extends Model
{
    protected $table = 'testimoni_pelanggan';

    protected $primaryKey = 'id_testimoni_pelanggan';

    public $timestamps = false;

    protected $fillable = [
        'id_testimoni',
        'nama_pelanggan',
        'status_verifikasi',
        'rute_perjalanan',
        'tanggal_perjalanan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_perjalanan' => 'date',
        ];
    }

    public function dataTestimoni(): BelongsTo
    {
        return $this->belongsTo(DataTestimoni::class, 'id_testimoni', 'id_testimoni');
    }

    /**
     * loadDataPelanggan(id) pada sequence diagram "Mengelola Testimoni".
     */
    public static function loadDataPelanggan(int $idTestimoni): ?self
    {
        return static::query()->where('id_testimoni', $idTestimoni)->first();
    }
}