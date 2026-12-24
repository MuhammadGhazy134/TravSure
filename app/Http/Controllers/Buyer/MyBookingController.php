<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\PemesananTravel;
use Illuminate\View\View;

## Dikerjakan oleh Muhammad Ghazy (134)
class MyBookingController extends Controller
{
    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menampilkan daftar pesanan milik buyer yang sedang login.
     */
    public function index(): View
    {
        $bookings = PemesananTravel::query()
            ->milikBuyer((int) auth('buyer')->id())
            ->with(['jadwal.armada', 'kursi', 'penumpang', 'pembayaran'])
            ->orderByDesc('tanggal_pemesanan')
            ->get();

        return view('buyer.booking.my-bookings', [
            'pesananAktif' => $bookings->filter(
                fn (PemesananTravel $pemesanan): bool => in_array(
                    $pemesanan->status_pemesanan,
                    [PemesananTravel::STATUS_PENDING, PemesananTravel::STATUS_DIKONFIRMASI],
                    true,
                ),
            )->values(),
            'pesananRiwayat' => $bookings->filter(
                fn (PemesananTravel $pemesanan): bool => in_array(
                    $pemesanan->status_pemesanan,
                    [PemesananTravel::STATUS_DIBATALKAN, PemesananTravel::STATUS_SELESAI],
                    true,
                ),
            )->values(),
        ]);
    }
}
