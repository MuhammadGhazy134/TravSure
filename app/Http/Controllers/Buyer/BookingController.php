<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Buyer\StoreBookingRequest;
use App\Models\JadwalTravel;
use App\Models\Kursi;
use App\Models\Pembayaran;
use App\Models\PemesananTravel;
use App\Models\Penumpang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Menampilkan detail jadwal yang dipilih buyer.
     */
    public function detail(JadwalTravel $jadwal): View
    {
        $this->pastikanJadwalAkanBerangkat($jadwal);

        $jadwal->load('armada');

        return view('buyer.booking.detail', [
            'jadwal' => $jadwal,
            'namaSeller' => $this->namaSeller($jadwal->id_akun_seller),
            'jumlahKursiTersedia' => $jadwal->kursiTersedia()->count(),
        ]);
    }

    /**
     * Menampilkan pilihan kursi pada jadwal.
     */
    public function seats(JadwalTravel $jadwal): View
    {
        $this->pastikanJadwalAkanBerangkat($jadwal);

        $jadwal->load('armada');

        return view('buyer.booking.seats', [
            'jadwal' => $jadwal,
            'seats' => $jadwal->kursi()->orderBy('nomor_kursi')->get(),
            'jumlahKursiTersedia' => $jadwal->kursiTersedia()->count(),
        ]);
    }

    /**
     * Menampilkan formulir data penumpang untuk kursi terpilih.
     */
    public function passenger(Request $request, JadwalTravel $jadwal): View|RedirectResponse
    {
        $this->pastikanJadwalAkanBerangkat($jadwal);

        $kursi = $jadwal->kursi()->find($request->integer('id_kursi'));

        if (! $kursi || $kursi->status_kursi !== Kursi::STATUS_TERSEDIA) {
            return redirect()
                ->route('buyer.booking.seats', $jadwal)
                ->withErrors(['id_kursi' => 'Kursi yang dipilih sudah tidak tersedia.']);
        }

        $jadwal->load('armada');
        $buyer = auth('buyer')->user();

        return view('buyer.booking.form', [
            'jadwal' => $jadwal,
            'kursi' => $kursi,
            'namaBuyer' => $buyer->nama_lengkap ?? '',
            'emailBuyer' => $buyer->email ?? '',
            'nomorHpBuyer' => $buyer->nomor_hp ?? '',
        ]);
    }

    /**
     * Menyimpan pemesanan baru beserta data pembayaran awal.
     */
    public function store(StoreBookingRequest $request, JadwalTravel $jadwal): RedirectResponse
    {
        $this->pastikanJadwalAkanBerangkat($jadwal);

        $buyerId = (int) auth('buyer')->id();
        $validated = $request->validated();
        $hargaTiket = (float) $jadwal->harga_tiket;

        $pemesanan = DB::transaction(function () use ($buyerId, $hargaTiket, $jadwal, $validated): PemesananTravel {
            $kursi = $jadwal->kursi()
                ->lockForUpdate()
                ->findOrFail($validated['id_kursi']);

            if ($kursi->status_kursi !== Kursi::STATUS_TERSEDIA) {
                throw ValidationException::withMessages([
                    'id_kursi' => 'Kursi yang dipilih sudah tidak tersedia.',
                ]);
            }

            $penumpang = Penumpang::create([
                'nama_penumpang' => $validated['nama_penumpang'],
                'nomor_telepon' => $validated['nomor_telepon'],
                'email' => $validated['email'],
                'status_penumpang' => 'aktif',
            ]);

            $kursi->update(['status_kursi' => Kursi::STATUS_TERPESAN]);

            $pemesanan = PemesananTravel::create([
                'kode_booking' => $this->buatKodeBooking(),
                'id_akun_buyer' => $buyerId,
                'id_penumpang' => $penumpang->id_penumpang,
                'id_jadwal' => $jadwal->id_jadwal,
                'id_kursi' => $kursi->id_kursi,
                'titik_jemput' => $validated['titik_jemput'],
                'titik_antar' => $validated['titik_antar'],
                'catatan' => $validated['catatan'] ?? null,
                'total_harga' => $hargaTiket,
                'status_pemesanan' => PemesananTravel::STATUS_PENDING,
                'tanggal_pemesanan' => now(),
            ]);

            Pembayaran::create([
                'id_pemesanan' => $pemesanan->id_pemesanan,
                'metode_pembayaran' => 'Belum dipilih',
                'harga_tiket' => $hargaTiket,
                'biaya_layanan' => Pembayaran::BIAYA_LAYANAN,
                'total_pembayaran' => $hargaTiket + Pembayaran::BIAYA_LAYANAN,
                'status_pembayaran' => Pembayaran::STATUS_PENDING,
            ]);

            return $pemesanan;
        });

        return redirect()->route('buyer.booking.payment', $pemesanan);
    }

    /**
     * Menampilkan bukti pemesanan setelah pembayaran.
     */
    public function success(PemesananTravel $pemesanan): View
    {
        Gate::authorize('view', $pemesanan);

        $pemesanan->load(['jadwal.armada', 'kursi', 'penumpang', 'pembayaran']);

        return view('buyer.booking.payment-success', [
            'pemesanan' => $pemesanan,
        ]);
    }

    /**
     * Jadwal yang sudah lewat tidak boleh dipesan.
     */
    private function pastikanJadwalAkanBerangkat(JadwalTravel $jadwal): void
    {
        abort_if($jadwal->tanggal_berangkat->lt(today()), 404);
    }

    private function namaSeller(int $sellerId): string
    {
        return (string) DB::table('akun_seller')
            ->where('id_akun_seller', $sellerId)
            ->value('nama_seller');
    }

    /**
     * Membuat kode booking unik dengan format TRV-XXXXX.
     */
    private function buatKodeBooking(): string
    {
        do {
            $kode = 'TRV-'.random_int(10000, 99999);
        } while (PemesananTravel::where('kode_booking', $kode)->exists());

        return $kode;
    }
}
