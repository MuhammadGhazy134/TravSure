<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

## Dikerjakan oleh Muhammad Ghazy (134)
class Armada extends Model
{
    protected $table = 'armada';

    protected $primaryKey = 'id_armada';

    public $timestamps = false;

    protected $fillable = [
        'id_akun_seller',
        'nama_kendaraan',
        'jenis_kendaraan',
        'plat_nomor',
        'kapasitas',
        'fasilitas',
    ];

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function jadwal(): HasMany
    {
        return $this->hasMany(JadwalTravel::class, 'id_armada', 'id_armada');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * @return array<int, string>
     */
    public function daftarFasilitas(): array
    {
        return collect(explode(',', (string) $this->fasilitas))
            ->map(fn (string $fasilitas): string => trim($fasilitas))
            ->filter()
            ->values()
            ->all();
    }
}
