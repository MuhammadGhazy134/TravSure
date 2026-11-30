<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedbackSeller extends Model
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

    public function testimoni(): BelongsTo
    {
        return $this->belongsTo(Testimoni::class, 'id_testimoni', 'id_testimoni');
    }
}