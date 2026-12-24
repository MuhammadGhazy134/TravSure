<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

## Dikerjakan oleh Muhammad Ghazy (134)
/**
 * Model Notifikasi.
 *
 * Digunakan pada use case:
 * - Melihat Notifikasi Buyer
 * - Melihat Notifikasi Seller
 *
 * Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
 */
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

    public function akunBuyer(): BelongsTo
    {
        return $this->belongsTo(AkunBuyer::class, 'id_akun_buyer', 'id_akun_buyer');
    }

    public function akunSeller(): BelongsTo
    {
        return $this->belongsTo(AkunSeller::class, 'id_akun_seller', 'id_akun_seller');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(PemesananTravel::class, 'id_pemesanan', 'id_pemesanan');
    }
}