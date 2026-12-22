<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penumpang extends Model
{
    protected $table = 'penumpang';

    protected $primaryKey = 'id_penumpang';

    public $timestamps = false;

    protected $fillable = [
        'nama_penumpang',
        'nomor_telepon',
        'email',
        'status_penumpang',
    ];

    public function pemesanans(): HasMany
    {
        return $this->hasMany(PemesananTravel::class, 'id_penumpang', 'id_penumpang');
    }
}
