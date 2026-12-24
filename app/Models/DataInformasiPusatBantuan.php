<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataInformasiPusatBantuan extends Model
{
    protected $table = 'faq';

    protected $primaryKey = 'id_faq';

    public $timestamps = false;

    protected $fillable = [
        'id_pusat_bantuan',
        'kategori',
        'judul',
        'deskripsi',
        'langkah_langkah',
    ];

    public function informasiKontakCustomerService()
    {
        return $this->belongsTo(
            InformasiKontakCustomerService::class,
            'id_pusat_bantuan',
            'id_pusat_bantuan'
        );
    }
}