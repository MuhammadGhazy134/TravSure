<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\PemesananTravel;
use App\Models\Perjalanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

// Dikerjakan oleh Muhammad Ghazy (134)
/**
 * Melacak Perjalanan dan Menghubungi Driver sesuai robustness & sequence
 * diagram CDR:
 * - Notifikasi perjalanan aktif -> GET /buyer/tracking/{idPesanan}
 * - Menampilkan rute, identitas & rating driver, ketersediaan driver, lokasi
 *   saat ini, jenis kendaraan & plat nomor, opsi Chat/Hubungi, serta timeline.
 * - Menekan tombol Hubungi -> Proses Menghubungi Driver.
 */
class TripTrackingController extends Controller
{
    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menampilkan daftar perjalanan aktif milik buyer untuk dipantau.
     */
    public function tampilkanDaftarPerjalanan(): View
    {
        $buyerId = (int) Auth::guard('buyer')->id();

        $daftarPerjalanan = PemesananTravel::query()
            ->milikBuyer($buyerId)
            ->aktif()
            ->with([
                'jadwal.armada',
                'kursi',
                'penumpang',
                'perjalanan.tripTracking',
                'penugasanDriver.driver',
                'penugasanDriver.armada',
            ])
            ->orderByDesc('tanggal_pemesanan')
            ->orderByDesc('id_pemesanan')
            ->get();

        return view('buyer.tracking.index', [
            'daftarPerjalanan' => $daftarPerjalanan,
        ]);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Sequence step 4.1: meneruskan permintaan tracking perjalanan dan
     * menggabungkan data pemesanan, penugasan, driver, kendaraan, serta
     * status perjalanan untuk Halaman Pantau Driver.
     */
    public function teruskanPermintaanTrackingPerjalanan(PemesananTravel $pemesanan): View
    {
        $pemesanan = $this->ambilPesananMilikBuyer($pemesanan);
        $penugasan = $pemesanan->penugasanDriver;
        $driver = $penugasan?->driver;
        $armada = $penugasan?->armada ?? $pemesanan->jadwal?->armada;
        $perjalanan = $pemesanan->perjalanan;
        $trackingTerakhir = $perjalanan?->tripTracking?->first();
        $lokasiDriver = $trackingTerakhir?->lokasi ?: $driver?->lokasi_terkini;
        $bisaMenghubungiDriver = $this->bisaMenghubungiDriver($pemesanan, $driver);

        return view('buyer.tracking.show', [
            'pemesanan' => $pemesanan,
            'penugasan' => $penugasan,
            'driver' => $driver,
            'armada' => $armada,
            'perjalanan' => $perjalanan,
            'trackingTerakhir' => $trackingTerakhir,
            'lokasiDriver' => $lokasiDriver,
            'bisaMenghubungiDriver' => $bisaMenghubungiDriver,
            'labelStatusPerjalanan' => $this->labelStatusPerjalanan($pemesanan, $driver, $perjalanan),
            'kelasStatusPerjalanan' => $this->kelasStatusPerjalanan($pemesanan, $driver),
            'inisialDriver' => $this->inisialNama($driver?->nama_driver),
            'tautanWhatsapp' => $bisaMenghubungiDriver
                ? $this->tautanWhatsapp($pemesanan, $driver)
                : null,
            'langkahPerjalanan' => $this->langkahPerjalanan(
                $pemesanan,
                $penugasan !== null,
                $perjalanan,
            ),
        ]);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Memproses aksi klik tombol Hubungi: memeriksa kepemilikan pesanan,
     * status pesanan aktif, penugasan driver, dan ketersediaan nomor telepon,
     * lalu mengembalikan status bahwa aksi Hubungi telah diproses.
     */
    public function prosesMenghubungiDriver(PemesananTravel $pemesanan): RedirectResponse
    {
        $pemesanan = $this->ambilPesananMilikBuyer($pemesanan);
        $driver = $pemesanan->penugasanDriver?->driver;

        if (! $this->pesananAktif($pemesanan)) {
            return redirect()
                ->route('buyer.tracking.show', $pemesanan)
                ->with(
                    'error_aksi_hubungi',
                    'Aksi Hubungi gagal diproses karena pesanan sudah tidak aktif.',
                );
        }

        if (! $driver) {
            return redirect()
                ->route('buyer.tracking.show', $pemesanan)
                ->with(
                    'error_aksi_hubungi',
                    'Aksi Hubungi gagal diproses karena driver belum ditugaskan pada perjalanan ini.',
                );
        }

        $nomorTelepon = trim((string) $driver->nomor_telepon);

        if ($nomorTelepon === '') {
            return redirect()
                ->route('buyer.tracking.show', $pemesanan)
                ->with(
                    'error_aksi_hubungi',
                    'Aksi Hubungi gagal diproses karena nomor telepon driver belum tersedia.',
                );
        }

        return redirect()
            ->route('buyer.tracking.show', $pemesanan)
            ->with('status_aksi_hubungi', sprintf(
                'Aksi Hubungi telah diproses. Silakan hubungi %s (%s) di %s untuk pesanan %s.',
                $driver->nama_driver,
                $driver->kode_driver,
                $nomorTelepon,
                $pemesanan->kode_booking,
            ));
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Mengambil pesanan milik buyer yang sedang login beserta relasi yang dibutuhkan.
     */
    private function ambilPesananMilikBuyer(PemesananTravel $pemesanan): PemesananTravel
    {
        return PemesananTravel::query()
            ->milikBuyer((int) Auth::guard('buyer')->id())
            ->with([
                'jadwal.armada',
                'kursi',
                'penumpang',
                'perjalanan.tripTracking',
                'penugasanDriver.driver',
                'penugasanDriver.armada',
            ])
            ->findOrFail($pemesanan->getKey());
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Pesanan dianggap aktif jika masih menunggu pembayaran atau sudah dikonfirmasi.
     */
    private function pesananAktif(PemesananTravel $pemesanan): bool
    {
        return in_array($pemesanan->status_pemesanan, [
            PemesananTravel::STATUS_PENDING,
            PemesananTravel::STATUS_DIKONFIRMASI,
        ], true);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Kontak driver hanya dapat diproses untuk pesanan aktif yang sudah
     * memiliki driver dengan nomor telepon.
     */
    private function bisaMenghubungiDriver(PemesananTravel $pemesanan, ?Driver $driver): bool
    {
        return $this->pesananAktif($pemesanan)
            && $driver !== null
            && trim((string) $driver->nomor_telepon) !== '';
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Label status perjalanan terkini untuk pill pada Halaman Pantau Driver.
     */
    private function labelStatusPerjalanan(
        PemesananTravel $pemesanan,
        ?Driver $driver,
        ?Perjalanan $perjalanan,
    ): string {
        if ($pemesanan->status_pemesanan === PemesananTravel::STATUS_DIBATALKAN) {
            return 'Perjalanan dibatalkan';
        }

        if (
            $pemesanan->status_pemesanan === PemesananTravel::STATUS_SELESAI
            || $perjalanan?->status_perjalanan === Perjalanan::STATUS_SELESAI
        ) {
            return 'Perjalanan selesai';
        }

        if (! $driver) {
            return 'Menunggu driver';
        }

        if (
            $perjalanan
            && $perjalanan->status_perjalanan !== Perjalanan::STATUS_BELUM_DIMULAI
        ) {
            return $perjalanan->labelStatus();
        }

        return 'Driver ditugaskan';
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Kelas warna pill status perjalanan.
     */
    private function kelasStatusPerjalanan(PemesananTravel $pemesanan, ?Driver $driver): string
    {
        if ($pemesanan->status_pemesanan === PemesananTravel::STATUS_DIBATALKAN) {
            return 'danger';
        }

        if ($driver) {
            return 'success';
        }

        return 'warning';
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Inisial nama driver untuk avatar.
     */
    private function inisialNama(?string $nama): string
    {
        $kata = preg_split('/\s+/u', trim((string) $nama), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $inisial = collect($kata)
            ->take(2)
            ->map(fn (string $bagian): string => mb_strtoupper(mb_substr($bagian, 0, 1)))
            ->implode('');

        return $inisial !== '' ? $inisial : 'DR';
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Tautan chat WhatsApp ke driver beserta konteks pesanan buyer.
     */
    private function tautanWhatsapp(PemesananTravel $pemesanan, Driver $driver): ?string
    {
        $nomor = preg_replace('/[^0-9]/', '', (string) $driver->nomor_telepon) ?? '';

        if ($nomor === '') {
            return null;
        }

        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        } elseif (str_starts_with($nomor, '8')) {
            $nomor = '62'.$nomor;
        }

        $pesan = sprintf(
            'Halo %s, saya buyer dengan kode booking %s ingin menanyakan perjalanan %s - %s.',
            $driver->nama_driver,
            $pemesanan->kode_booking,
            $pemesanan->jadwal->kota_asal,
            $pemesanan->jadwal->kota_tujuan,
        );

        return 'https://wa.me/'.$nomor.'?text='.rawurlencode($pesan);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Daftar langkah status perjalanan yang ditampilkan pada halaman tracking.
     *
     * @return array<int, array{judul: string, keterangan: string, selesai: bool}>
     */
    private function langkahPerjalanan(
        PemesananTravel $pemesanan,
        bool $adaPenugasan,
        ?Perjalanan $perjalanan,
    ): array {
        $statusPerjalanan = $perjalanan?->status_perjalanan ?? Perjalanan::STATUS_BELUM_DIMULAI;

        $urutanStatus = [
            Perjalanan::STATUS_BELUM_DIMULAI => 0,
            Perjalanan::STATUS_MENUJU_LOKASI => 1,
            Perjalanan::STATUS_PENUMPANG_DIJEMPUT => 2,
            Perjalanan::STATUS_DALAM_PERJALANAN => 3,
            Perjalanan::STATUS_SELESAI => 4,
        ];

        $level = $adaPenugasan
            ? ($urutanStatus[$statusPerjalanan] ?? 0)
            : 0;
        $sudahDikonfirmasi = in_array($pemesanan->status_pemesanan, [
            PemesananTravel::STATUS_DIKONFIRMASI,
            PemesananTravel::STATUS_SELESAI,
        ], true);

        if ($pemesanan->status_pemesanan === PemesananTravel::STATUS_SELESAI) {
            $level = 4;
        }

        return [
            [
                'judul' => 'Pesanan Diterima',
                'keterangan' => 'Booking berhasil dicatat oleh TravSure.',
                'selesai' => true,
            ],
            [
                'judul' => 'Dikonfirmasi',
                'keterangan' => $sudahDikonfirmasi
                    ? 'Pembayaran dan pemesanan telah dikonfirmasi.'
                    : 'Menunggu pembayaran dan konfirmasi pesanan.',
                'selesai' => $sudahDikonfirmasi,
            ],
            [
                'judul' => 'Driver Ditugaskan',
                'keterangan' => $adaPenugasan
                    ? 'Operator travel telah menugaskan driver.'
                    : 'Menunggu penugasan driver dari operator travel.',
                'selesai' => $adaPenugasan,
            ],
            [
                'judul' => 'Driver Menuju Lokasi',
                'keterangan' => 'Driver dalam perjalanan ke titik jemput.',
                'selesai' => $level >= 1,
            ],
            [
                'judul' => 'Penumpang Dijemput',
                'keterangan' => 'Penumpang dijemput di titik keberangkatan.',
                'selesai' => $level >= 2,
            ],
            [
                'judul' => 'Dalam Perjalanan',
                'keterangan' => 'Perjalanan menuju kota tujuan sedang berlangsung.',
                'selesai' => $level >= 3,
            ],
            [
                'judul' => 'Selesai',
                'keterangan' => 'Perjalanan telah selesai.',
                'selesai' => $level >= 4,
            ],
        ];
    }
}
