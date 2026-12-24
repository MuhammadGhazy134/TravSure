<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\PemesananTravel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

## Dikerjakan oleh Muhammad Ghazy (134)
class PaymentController extends Controller
{
    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Sequence step 45: prosesPembayaran().
     * Menyimpan data pembayaran (46-47), memperbarui status pemesanan (48-49),
     * lalu mengirim notifikasi e-ticket (50-51).
     */
    public function prosesPembayaran(Request $request, PemesananTravel $pemesanan): RedirectResponse
    {
        Gate::authorize('view', $pemesanan);

        if ($pemesanan->status_pemesanan !== PemesananTravel::STATUS_PENDING) {
            return redirect()->route('buyer.booking.success', $pemesanan);
        }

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
            $pemesanan = PemesananTravel::query()
                ->lockForUpdate()
                ->findOrFail($pemesanan->getKey());

            if ($pemesanan->status_pemesanan !== PemesananTravel::STATUS_PENDING) {
                return;
            }

            $hargaTiket = (float) $pemesanan->total_harga;

            // Step 46-47: simpan data pembayaran.
            Pembayaran::create([
                'id_pemesanan' => $pemesanan->id_pemesanan,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'harga_tiket' => $hargaTiket,
                'biaya_layanan' => Pembayaran::BIAYA_LAYANAN,
                'total_pembayaran' => $hargaTiket + Pembayaran::BIAYA_LAYANAN,
                'status_pembayaran' => Pembayaran::STATUS_LUNAS,
                'waktu_pembayaran' => now(),
            ]);

            // Step 48-49: perbarui status pemesanan.
            $pemesanan->update([
                'status_pemesanan' => PemesananTravel::STATUS_DIKONFIRMASI,
            ]);

            // Step 50-51: kirim notifikasi e-ticket.
            $this->kirimNotifikasiETicket($pemesanan);
        });

        return redirect()->route('buyer.booking.success', $pemesanan);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Sequence step 52-53: menampilkan halaman pembayaran berhasil
     * (ID booking, rute, kursi, total pembayaran, dan e-ticket).
     */
    public function success(PemesananTravel $pemesanan): View
    {
        Gate::authorize('view', $pemesanan);

        $pemesanan->load(['jadwal.armada', 'kursi', 'penumpang', 'pembayaran']);

        return view('buyer.booking.payment-success', [
            'pemesanan' => $pemesanan,
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    private function kirimNotifikasiETicket(PemesananTravel $pemesanan): void
    {
        $pemesanan->load(['jadwal', 'kursi']);

        Notifikasi::create([
            'id_akun_buyer' => $pemesanan->id_akun_buyer,
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'judul' => 'E-ticket '.$pemesanan->kode_booking,
            'isi_pesan' => sprintf(
                'Pembayaran berhasil. E-ticket untuk perjalanan %s - %s pada %s pukul %s, kursi %s, telah diterbitkan dengan kode booking %s.',
                $pemesanan->jadwal->kota_asal,
                $pemesanan->jadwal->kota_tujuan,
                $pemesanan->jadwal->tanggal_berangkat->format('d/m/Y'),
                substr((string) $pemesanan->jadwal->jam_berangkat, 0, 5),
                $pemesanan->kursi->nomor_kursi,
                $pemesanan->kode_booking,
            ),
        ]);
    }
}
