<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PusatBantuan extends Model
{
    protected $table = 'pusat_bantuan';

    protected $primaryKey = 'id_pusat_bantuan';

    public $timestamps = false;

    protected $fillable = [
        'jenis_saluran',
        'detail_kontak',
        'jam_operasional',
    ];

    public function faqs()
    {
        return $this->hasMany(
            Faq::class,
            'id_pusat_bantuan',
            'id_pusat_bantuan'
        );
    }
}
