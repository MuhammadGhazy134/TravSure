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

// Dikerjakan oleh Muhammad Ghazy (134)
class BookingController extends Controller
{
    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Sequence step 18: pilihKursi().
     * Menampilkan denah dan ketersediaan kursi pada jadwal.
     */
    public function pilihKursi(JadwalTravel $jadwal): View
    {
        $this->pastikanJadwalAkanBerangkat($jadwal);

        $jadwal->load('armada');

        $kursiTerpilih = $this->kursiTerpilihDariSesi($jadwal);

        return view('buyer.booking.seats', [
            'jadwal' => $jadwal,
            'seats' => $jadwal->kursi()->orderBy('nomor_kursi')->get(),
            'jumlahKursiTersedia' => $jadwal->kursiTersedia()->count(),
            'kursiTerpilih' => $kursiTerpilih,
        ]);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Sequence step 25: simpanKursiTerpilih().
     * Memvalidasi kursi (step 26-27) lalu menyimpannya sementara di sesi.
     */
    public function simpanKursiTerpilih(Request $request, JadwalTravel $jadwal): RedirectResponse
    {
        $this->pastikanJadwalAkanBerangkat($jadwal);

        $request->validate([
            'id_kursi' => ['required', 'integer'],
        ], [
            'id_kursi.required' => 'Pilih kursi terlebih dahulu.',
        ]);

        $kursi = $jadwal->kursi()->find($request->integer('id_kursi'));

        if (! $kursi || $kursi->status_kursi !== Kursi::STATUS_TERSEDIA) {
            $request->session()->forget($this->kunciSesiKursi($jadwal));

            return redirect()
                ->route('buyer.booking.seats', $jadwal)
                ->withErrors(['id_kursi' => 'Kursi yang dipilih sudah tidak tersedia.']);
        }

        $request->session()->put($this->kunciSesiKursi($jadwal), $kursi->id_kursi);

        return redirect()->route('buyer.booking.seats', $jadwal);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menampilkan formulir data penumpang untuk kursi terpilih.
     */
    public function passenger(JadwalTravel $jadwal): View|RedirectResponse
    {
        $this->pastikanJadwalAkanBerangkat($jadwal);

        $kursi = $this->kursiTerpilihDariSesi($jadwal);

        if (! $kursi) {
            return redirect()
                ->route('buyer.booking.seats', $jadwal)
                ->withErrors(['id_kursi' => 'Pilih kursi terlebih dahulu.']);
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

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Sequence step 37: simpanPemesanan().
     * Menyimpan data pemesanan (status pending), lalu menampilkan halaman
     * pembayaran (step 40). Data pembayaran baru dibuat saat prosesPembayaran().
     */
    public function simpanPemesanan(StoreBookingRequest $request, JadwalTravel $jadwal): RedirectResponse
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

            return $pemesanan;
        });

        $request->session()->forget($this->kunciSesiKursi($jadwal));

        return redirect()->route('buyer.booking.payment', $pemesanan);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Sequence step 40-41: menampilkan halaman pembayaran
     * (harga tiket, biaya layanan, total pembayaran, metode pembayaran).
     */
    public function halamanPembayaran(PemesananTravel $pemesanan): View|RedirectResponse
    {
        Gate::authorize('view', $pemesanan);

        if ($pemesanan->status_pemesanan !== PemesananTravel::STATUS_PENDING) {
            return redirect()->route('buyer.booking.success', $pemesanan);
        }

        $pemesanan->load(['jadwal.armada', 'kursi', 'penumpang']);

        $hargaTiket = (float) $pemesanan->total_harga;

        return view('buyer.booking.payment', [
            'pemesanan' => $pemesanan,
            'hargaTiket' => $hargaTiket,
            'biayaLayanan' => Pembayaran::BIAYA_LAYANAN,
            'totalPembayaran' => $hargaTiket + Pembayaran::BIAYA_LAYANAN,
            'metodePembayaran' => Pembayaran::daftarMetode(),
        ]);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Jadwal yang sudah lewat tidak boleh dibuka, dipilih, atau dipesan.
     */
    private function pastikanJadwalAkanBerangkat(JadwalTravel $jadwal): void
    {
        abort_unless(
            JadwalTravel::query()
                ->akanBerangkat()
                ->whereKey($jadwal->getKey())
                ->exists(),
            404,
        );
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    private function kunciSesiKursi(JadwalTravel $jadwal): string
    {
        return 'kursi_terpilih.'.$jadwal->id_jadwal;
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Kursi yang disimpan di sesi, hanya jika masih tersedia.
     */
    private function kursiTerpilihDariSesi(JadwalTravel $jadwal): ?Kursi
    {
        $idKursi = session($this->kunciSesiKursi($jadwal));

        if (! $idKursi) {
            return null;
        }

        $kursi = $jadwal->kursi()->find($idKursi);

        return $kursi && $kursi->status_kursi === Kursi::STATUS_TERSEDIA ? $kursi : null;
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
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
