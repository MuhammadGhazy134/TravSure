<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class AkunBuyer extends Authenticatable
{
    protected $table = 'akun_buyer';

    protected $primaryKey = 'id_akun_buyer';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'nomor_hp',
        'kata_sandi',
        'persetujuan_syarat_ketentuan',
    ];

    protected $hidden = [
        'kata_sandi',
    ];

    protected $rememberTokenName = null;

    public $timestamps = true;

    protected function casts(): array
    {
        return [
            'persetujuan_syarat_ketentuan' => 'boolean',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'kata_sandi';
    }
}