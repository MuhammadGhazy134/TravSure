<?php

namespace App\Policies;

use App\Models\PemesananTravel;
use Illuminate\Contracts\Auth\Authenticatable;

## Dikerjakan oleh Muhammad Ghazy (134)
class PemesananTravelPolicy
{
    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Hanya buyer pemilik pemesanan yang boleh melihat detailnya.
     */
    public function view(Authenticatable $user, PemesananTravel $pemesanan): bool
    {
        return (int) $pemesanan->id_akun_buyer === (int) $user->getAuthIdentifier();
    }
}
