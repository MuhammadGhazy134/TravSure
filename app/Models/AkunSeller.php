<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class AkunSeller extends Authenticatable
{
    protected $table = 'akun_seller';

    protected $primaryKey = 'id_akun_seller';

    protected $fillable = [
        'nama_seller',
        'email',
        'kata_sandi',
    ];

    protected $hidden = [
        'kata_sandi',
    ];

    protected $rememberTokenName = null;

    public $timestamps = true;

    public function getAuthPasswordName(): string
    {
        return 'kata_sandi';
    }
}