<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestimoniPelanggan extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';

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

    public function testimoni(): BelongsTo
    {
        return $this->belongsTo(Testimoni::class, 'id_testimoni', 'id_testimoni');
    }

    /**
     * Class CSS pill sesuai status verifikasi.
     */
    public function pillClass(): string
    {
        return match ($this->status_verifikasi) {
            self::STATUS_DISETUJUI => 'success',
            self::STATUS_DITOLAK => 'danger',
            default => 'warning',
        };
    }
}