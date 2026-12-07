<?php

namespace App\Policies;

use App\Models\PemesananTravel;
use Illuminate\Contracts\Auth\Authenticatable;

class PemesananTravelPolicy
{
    /**
     * Hanya buyer pemilik pemesanan yang boleh melihat detailnya.
     */
    public function view(Authenticatable $user, PemesananTravel $pemesanan): bool
    {
        return (int) $pemesanan->id_akun_buyer === (int) $user->getAuthIdentifier();
    }
}
