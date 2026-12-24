<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformasiKontakCustomerService extends Model
{
    protected $table = 'pusat_bantuan';

    protected $primaryKey = 'id_pusat_bantuan';

    public $timestamps = false;

    protected $fillable = [
        'jenis_saluran',
        'detail_kontak',
        'jam_operasional',
    ];

    public function dataInformasiPusatBantuan()
    {
        return $this->hasMany(
            DataInformasiPusatBantuan::class,
            'id_pusat_bantuan',
            'id_pusat_bantuan'
        );
    }
}