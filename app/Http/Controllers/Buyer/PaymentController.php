<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\PemesananTravel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Menampilkan halaman pembayaran untuk pemesanan milik buyer.
     */
    public function show(PemesananTravel $pemesanan): View|RedirectResponse
    {
        Gate::authorize('view', $pemesanan);

        if ($pemesanan->status_pemesanan !== PemesananTravel::STATUS_PENDING) {
            return redirect()->route('buyer.booking.success', $pemesanan);
        }

        $pemesanan->load(['jadwal.armada', 'kursi', 'penumpang', 'pembayaran']);

        $pembayaran = $pemesanan->pembayaran;

        abort_unless($pembayaran, 404);

        return view('buyer.booking.payment', [
            'pemesanan' => $pemesanan,
            'pembayaran' => $pembayaran,
            'metodePembayaran' => Pembayaran::daftarMetode(),
        ]);
    }

    /**
     * Memproses pembayaran simulasi dan mengonfirmasi pemesanan.
     */
    public function pay(Request $request, PemesananTravel $pemesanan): RedirectResponse
    {
        Gate::authorize('view', $pemesanan);

        if ($pemesanan->status_pemesanan !== PemesananTravel::STATUS_PENDING) {
            return redirect()->route('buyer.booking.success', $pemesanan);
        }

        abort_unless($pemesanan->pembayaran, 404);

        $validated = $request->validate([
            'metode_pembayaran' => [
                'required',
                'string',
                Rule::in(array_keys(Pembayaran::daftarMetode())),
            ],
        ], [
            'metode_pembayaran.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'metode_pembayaran.in' => 'Metode pembayaran tidak dikenali.',
        ]);

        DB::transaction(function () use ($pemesanan, $validated): void {
            $pembayaran = $pemesanan->pembayaran;

            if ($pembayaran) {
                $pembayaran->update([
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'status_pembayaran' => Pembayaran::STATUS_LUNAS,
                    'waktu_pembayaran' => now(),
                ]);
            }

            $pemesanan->update([
                'status_pemesanan' => PemesananTravel::STATUS_DIKONFIRMASI,
            ]);
        });

        return redirect()->route('buyer.booking.success', $pemesanan);
    }
}
