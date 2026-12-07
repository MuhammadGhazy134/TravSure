<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $primaryKey = 'id_notifikasi';

    public $timestamps = false;

    protected $fillable = [
        'id_akun_buyer',
        'id_akun_seller',
        'id_pemesanan',
        'judul',
        'isi_pesan',
        'estimasi_kedatangan',
    ];

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(PemesananTravel::class, 'id_pemesanan', 'id_pemesanan');
    }
}
