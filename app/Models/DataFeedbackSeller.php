<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model "DataFeedbackSeller" sesuai Class Diagram TravSure v1.0.
 *
 * 5026241150_Muhammad Rafi Aryandono_Mengelola Testimoni
 */
class DataFeedbackSeller extends Model
{
    protected $table = 'feedback_seller';

    protected $primaryKey = 'id_feedback';

    public $timestamps = false;

    protected $fillable = [
        'id_testimoni',
        'id_akun_seller',
        'isi_feedback',
        'status_feedback',
        'waktu_feedback',
    ];

    protected function casts(): array
    {
        return [
            'waktu_feedback' => 'datetime',
        ];
    }

    public function dataTestimoni(): BelongsTo
    {
        return $this->belongsTo(DataTestimoni::class, 'id_testimoni', 'id_testimoni');
    }

    /**
     * saveFeedback(id, feedback) pada sequence diagram "Mengelola Testimoni".
     */
    public static function saveFeedback(int $idTestimoni, int $idSeller, string $feedback): self
    {
        return static::create([
            'id_testimoni' => $idTestimoni,
            'id_akun_seller' => $idSeller,
            'isi_feedback' => $feedback,
            'status_feedback' => 'aktif',
            'waktu_feedback' => now(),
        ]);
    }
}