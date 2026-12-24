<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\JadwalTravel;
use App\Models\Kursi;
use App\Models\PemesananTravel;
use App\Models\PengajuanReschedule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

## Dikerjakan oleh Muhammad Ghazy (134)
/**
 * UC Melakukan Reschedule (Buyer) sesuai Robustness & Sequence Diagram CDR:
 * Halaman Tiket -> Halaman Reschedule -> Proses Pencarian Availability Reschedule
 * -> Halaman Availability Reschedule -> Proses Perhitungan Biaya Reschedule
 * -> Halaman Confirm Reschedule -> Proses Validasi Reschedule
 * -> Halaman Reschedule Success / Halaman Reschedule Denied.
 */
class RescheduleController extends Controller
{
    public const BIAYA_ADMIN_RESCHEDULE = 50000.00;

    public const BATAS_JAM_RESCHEDULE = 12;

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Membuka formulir reschedule untuk pesanan aktif milik buyer.
     */
    public function bukaFormulirReschedule(PemesananTravel $pemesanan): View
    {
        $pemesanan = $this->ambilPesananMilikBuyer($pemesanan);
        $jadwalLama = $pemesanan->jadwal;

        $jadwalAlternatif = $this->queryJadwalPengganti($pemesanan)
            ->reorder()
            ->get(['id_jadwal', 'id_armada', 'tanggal_berangkat', 'jam_berangkat']);

        return view('buyer.reschedule.choose-date', [
            'pemesanan' => $pemesanan,
            'pilihanTanggal' => $jadwalAlternatif
                ->map(fn (JadwalTravel $jadwal): string => $jadwal->tanggal_berangkat->toDateString())
                ->unique()
                ->values(),
            'pilihanJam' => $jadwalAlternatif
                ->map(fn (JadwalTravel $jadwal): string => substr($jadwal->jam_berangkat, 0, 5))
                ->unique()
                ->values(),
            'batasWaktu' => $this->batasWaktuReschedule($jadwalLama),
            'memenuhiBatasWaktu' => $this->memenuhiBatasWaktu($jadwalLama),
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menerima kriteria jadwal baru (tanggal, jam, alasan) lalu mencari
     * jadwal keberangkatan lain yang masih memiliki kursi tersedia.
     */
    public function kirimKriteriaJadwalBaru(Request $request, PemesananTravel $pemesanan): View
    {
        $pemesanan = $this->ambilPesananMilikBuyer($pemesanan);

        $validated = $request->validate([
            'tanggal_baru' => ['required', 'date', 'after_or_equal:today'],
            'jam_baru' => ['nullable', 'date_format:H:i'],
            'alasan' => ['required', 'string', 'max:1000'],
        ], [
            'tanggal_baru.required' => 'Pilih tanggal keberangkatan baru terlebih dahulu.',
            'tanggal_baru.after_or_equal' => 'Tanggal keberangkatan baru tidak boleh di masa lalu.',
            'jam_baru.date_format' => 'Format jam keberangkatan tidak valid.',
            'alasan.required' => 'Alasan reschedule wajib diisi.',
            'alasan.max' => 'Alasan reschedule maksimal 1000 karakter.',
        ]);

        $jamBaru = isset($validated['jam_baru'])
            ? Carbon::parse($validated['jam_baru'])->format('H:i:s')
            : null;

        $jadwalTersedia = $this->queryJadwalPengganti($pemesanan)
            ->whereDate('tanggal_berangkat', $validated['tanggal_baru'])
            ->when($jamBaru !== null, fn (Builder $query): Builder => $query->where('jam_berangkat', $jamBaru))
            ->get()
            ->filter(fn (JadwalTravel $jadwal): bool => (int) $jadwal->kursi_tersedia_count > 0)
            ->each(function (JadwalTravel $jadwal) use ($pemesanan): void {
                $rincian = $this->hitungRincianBiaya($pemesanan->jadwal, $jadwal);
                $jadwal->setAttribute('biaya_tambahan', $rincian['total']);
            })
            ->values();

        return view('buyer.reschedule.select-schedule', [
            'pemesanan' => $pemesanan,
            'jadwalTersedia' => $jadwalTersedia,
            'tanggalBaru' => $validated['tanggal_baru'],
            'jamBaru' => $validated['jam_baru'] ?? null,
            'alasan' => trim($validated['alasan']),
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menampilkan rincian biaya reschedule untuk jadwal baru yang dipilih.
     */
    public function tampilkanDetailBiayaReschedule(Request $request, PemesananTravel $pemesanan): View
    {
        $pemesanan = $this->ambilPesananMilikBuyer($pemesanan);

        $validated = $request->validate([
            'id_jadwal_baru' => ['required', 'integer', 'exists:jadwal_travel,id_jadwal'],
            'alasan' => ['required', 'string', 'max:1000'],
        ], [
            'id_jadwal_baru.required' => 'Pilih jadwal pengganti terlebih dahulu.',
            'id_jadwal_baru.exists' => 'Jadwal pengganti tidak ditemukan.',
            'alasan.required' => 'Alasan reschedule wajib diisi.',
        ]);

        $jadwalBaru = $this->ambilJadwalPengganti($pemesanan, (int) $validated['id_jadwal_baru']);

        return view('buyer.reschedule.price-detail', [
            'pemesanan' => $pemesanan,
            'jadwalBaru' => $jadwalBaru,
            'alasan' => trim($validated['alasan']),
            'rincian' => $this->hitungRincianBiaya($pemesanan->jadwal, $jadwalBaru),
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menampilkan halaman konfirmasi berisi perbandingan jadwal lama dan baru.
     */
    public function tampilkanKonfirmasiReschedule(Request $request, PemesananTravel $pemesanan): View
    {
        $pemesanan = $this->ambilPesananMilikBuyer($pemesanan);

        $validated = $request->validate([
            'id_jadwal_baru' => ['required', 'integer', 'exists:jadwal_travel,id_jadwal'],
            'alasan' => ['required', 'string', 'max:1000'],
        ], [
            'id_jadwal_baru.required' => 'Pilih jadwal pengganti terlebih dahulu.',
            'id_jadwal_baru.exists' => 'Jadwal pengganti tidak ditemukan.',
            'alasan.required' => 'Alasan reschedule wajib diisi.',
        ]);

        $jadwalBaru = $this->ambilJadwalPengganti($pemesanan, (int) $validated['id_jadwal_baru']);

        return view('buyer.reschedule.confirmation', [
            'pemesanan' => $pemesanan,
            'jadwalBaru' => $jadwalBaru,
            'alasan' => trim($validated['alasan']),
            'rincian' => $this->hitungRincianBiaya($pemesanan->jadwal, $jadwalBaru),
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Memproses pengajuan reschedule: memeriksa ketentuan dan batas waktu,
     * lalu memperbarui jadwal pesanan jika memenuhi ketentuan atau mencatat
     * penolakan beserta alasannya jika tidak memenuhi ketentuan.
     */
    public function simpanPengajuanReschedule(Request $request, PemesananTravel $pemesanan): RedirectResponse
    {
        $pemesanan = $this->ambilPesananMilikBuyer($pemesanan);

        $validated = $request->validate([
            'id_jadwal_baru' => ['required', 'integer', 'exists:jadwal_travel,id_jadwal'],
            'alasan' => ['required', 'string', 'max:1000'],
        ], [
            'id_jadwal_baru.required' => 'Pilih jadwal pengganti terlebih dahulu.',
            'id_jadwal_baru.exists' => 'Jadwal pengganti tidak ditemukan.',
            'alasan.required' => 'Alasan reschedule wajib diisi.',
            'alasan.max' => 'Alasan reschedule maksimal 1000 karakter.',
        ]);

        $jadwalBaru = JadwalTravel::query()->with('armada')->findOrFail((int) $validated['id_jadwal_baru']);
        $alasan = trim($validated['alasan']);
        $rincian = $this->hitungRincianBiaya($pemesanan->jadwal, $jadwalBaru);
        $alasanPenolakan = $this->periksaKetentuanReschedule($pemesanan, $jadwalBaru);

        if ($alasanPenolakan !== null) {
            $reschedule = $this->catatPengajuanReschedule(
                $pemesanan,
                $jadwalBaru,
                $alasan,
                $rincian['total'],
                PengajuanReschedule::STATUS_DITOLAK,
                $alasanPenolakan,
            );

            return redirect()->route('buyer.reschedule.rejected', $reschedule);
        }

        $hasil = DB::transaction(function () use ($pemesanan, $jadwalBaru, $alasan, $rincian): array {
            $pemesananTerkunci = PemesananTravel::query()
                ->whereKey($pemesanan->id_pemesanan)
                ->lockForUpdate()
                ->firstOrFail();

            $jadwalTerkunci = JadwalTravel::query()
                ->whereKey($jadwalBaru->id_jadwal)
                ->lockForUpdate()
                ->firstOrFail();

            $kursiLama = Kursi::query()
                ->whereKey($pemesananTerkunci->id_kursi)
                ->lockForUpdate()
                ->first();

            $kursiBaru = $jadwalTerkunci->kursi()
                ->where('status_kursi', Kursi::STATUS_TERSEDIA)
                ->orderByRaw('CASE WHEN nomor_kursi = ? THEN 0 ELSE 1 END', [$kursiLama?->nomor_kursi ?? ''])
                ->orderBy('nomor_kursi')
                ->lockForUpdate()
                ->first();

            if (! $kursiBaru) {
                $reschedule = $this->catatPengajuanReschedule(
                    $pemesananTerkunci,
                    $jadwalTerkunci,
                    $alasan,
                    $rincian['total'],
                    PengajuanReschedule::STATUS_DITOLAK,
                    'Kursi pada jadwal baru sudah tidak tersedia.',
                );

                return ['status' => PengajuanReschedule::STATUS_DITOLAK, 'reschedule' => $reschedule];
            }

            if ($kursiLama) {
                $kursiLama->update(['status_kursi' => Kursi::STATUS_TERSEDIA]);
            }

            $kursiBaru->update(['status_kursi' => Kursi::STATUS_TERPESAN]);

            $pemesananTerkunci->update([
                'id_jadwal' => $jadwalTerkunci->id_jadwal,
                'id_kursi' => $kursiBaru->id_kursi,
                'total_harga' => $jadwalTerkunci->harga_tiket,
            ]);

            $reschedule = $this->catatPengajuanReschedule(
                $pemesananTerkunci,
                $jadwalTerkunci,
                $alasan,
                $rincian['total'],
                PengajuanReschedule::STATUS_DISETUJUI,
            );

            return ['status' => PengajuanReschedule::STATUS_DISETUJUI, 'reschedule' => $reschedule];
        });

        if ($hasil['status'] === PengajuanReschedule::STATUS_DISETUJUI) {
            return redirect()->route('buyer.reschedule.success', $hasil['reschedule']);
        }

        return redirect()->route('buyer.reschedule.rejected', $hasil['reschedule']);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menampilkan halaman Reschedule Success dengan e-tiket terbaru.
     */
    public function tampilkanRescheduleBerhasil(PengajuanReschedule $reschedule): View
    {
        $reschedule = $this->ambilRescheduleMilikBuyer($reschedule);

        abort_unless(
            $reschedule->status_reschedule === PengajuanReschedule::STATUS_DISETUJUI,
            404,
        );

        return view('buyer.reschedule.success', [
            'reschedule' => $reschedule,
            'pemesanan' => $reschedule->pemesanan,
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menampilkan halaman Reschedule Denied beserta alasan penolakan.
     */
    public function tampilkanRescheduleDitolak(PengajuanReschedule $reschedule): View
    {
        $reschedule = $this->ambilRescheduleMilikBuyer($reschedule);

        abort_unless(
            $reschedule->status_reschedule === PengajuanReschedule::STATUS_DITOLAK,
            404,
        );

        return view('buyer.reschedule.rejected', [
            'reschedule' => $reschedule,
            'pemesanan' => $reschedule->pemesanan,
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Mengambil pesanan milik buyer yang sedang login beserta relasi yang dibutuhkan.
     */
    private function ambilPesananMilikBuyer(PemesananTravel $pemesanan): PemesananTravel
    {
        return PemesananTravel::query()
            ->milikBuyer((int) auth('buyer')->id())
            ->with(['jadwal.armada', 'kursi', 'penumpang', 'pembayaran'])
            ->findOrFail($pemesanan->getKey());
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Mengambil pengajuan reschedule milik buyer yang sedang login.
     */
    private function ambilRescheduleMilikBuyer(PengajuanReschedule $reschedule): PengajuanReschedule
    {
        return PengajuanReschedule::query()
            ->where('id_akun_buyer', (int) auth('buyer')->id())
            ->with([
                'pemesanan.jadwal.armada',
                'pemesanan.kursi',
                'pemesanan.penumpang',
                'pemesanan.pembayaran',
                'jadwalBaru.armada',
            ])
            ->findOrFail($reschedule->getKey());
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Query jadwal pengganti dengan rute yang sama, bukan jadwal lama,
     * belum berangkat, serta menyertakan jumlah kursi tersedia.
     */
    private function queryJadwalPengganti(PemesananTravel $pemesanan): Builder
    {
        return JadwalTravel::query()
            ->where('kota_asal', $pemesanan->jadwal->kota_asal)
            ->where('kota_tujuan', $pemesanan->jadwal->kota_tujuan)
            ->whereKeyNot($pemesanan->id_jadwal)
            ->akanBerangkat()
            ->with('armada')
            ->withCount([
                'kursi as kursi_tersedia_count' => function (Builder $query): void {
                    $query->where('status_kursi', Kursi::STATUS_TERSEDIA);
                },
            ])
            ->orderBy('tanggal_berangkat')
            ->orderBy('jam_berangkat');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Mengambil satu jadwal pengganti yang valid untuk pesanan.
     */
    private function ambilJadwalPengganti(PemesananTravel $pemesanan, int $idJadwalBaru): JadwalTravel
    {
        return $this->queryJadwalPengganti($pemesanan)
            ->whereKey($idJadwalBaru)
            ->firstOrFail();
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menghitung rincian biaya reschedule:
     * biaya administrasi + selisih harga tiket baru (jika lebih mahal) + pajak.
     *
     * @return array{biaya_admin: float, selisih_harga: float, pajak: float, total: float}
     */
    private function hitungRincianBiaya(JadwalTravel $jadwalLama, JadwalTravel $jadwalBaru): array
    {
        $biayaAdmin = self::BIAYA_ADMIN_RESCHEDULE;
        $selisihHarga = max(0.0, (float) $jadwalBaru->harga_tiket - (float) $jadwalLama->harga_tiket);
        $pajak = 0.0;
        $total = $biayaAdmin + $selisihHarga + $pajak;

        return [
            'biaya_admin' => $biayaAdmin,
            'selisih_harga' => $selisihHarga,
            'pajak' => $pajak,
            'total' => $total,
        ];
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Memeriksa ketentuan reschedule. Mengembalikan alasan penolakan
     * atau null jika pengajuan memenuhi ketentuan.
     */
    private function periksaKetentuanReschedule(PemesananTravel $pemesanan, JadwalTravel $jadwalBaru): ?string
    {
        if (! in_array($pemesanan->status_pemesanan, [
            PemesananTravel::STATUS_PENDING,
            PemesananTravel::STATUS_DIKONFIRMASI,
        ], true)) {
            return 'Pesanan tidak aktif sehingga tidak dapat di-reschedule.';
        }

        if (! $this->memenuhiBatasWaktu($pemesanan->jadwal)) {
            return 'Pengajuan reschedule harus dilakukan paling lambat 12 jam sebelum jadwal keberangkatan awal.';
        }

        if ((int) $pemesanan->id_jadwal === (int) $jadwalBaru->id_jadwal) {
            return 'Jadwal baru harus berbeda dari jadwal yang sedang digunakan.';
        }

        if ($this->waktuKeberangkatan($jadwalBaru)->lessThanOrEqualTo(now())) {
            return 'Jadwal baru sudah tidak tersedia untuk keberangkatan.';
        }

        if (
            strcasecmp((string) $pemesanan->jadwal->kota_asal, (string) $jadwalBaru->kota_asal) !== 0
            || strcasecmp((string) $pemesanan->jadwal->kota_tujuan, (string) $jadwalBaru->kota_tujuan) !== 0
        ) {
            return 'Rute jadwal baru tidak sesuai dengan rute pesanan awal.';
        }

        return null;
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Waktu keberangkatan jadwal dalam bentuk Carbon.
     */
    private function waktuKeberangkatan(JadwalTravel $jadwal): Carbon
    {
        return $jadwal->tanggal_berangkat->copy()->setTimeFromTimeString($jadwal->jam_berangkat);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Batas akhir pengajuan reschedule (12 jam sebelum keberangkatan awal).
     */
    private function batasWaktuReschedule(JadwalTravel $jadwalLama): Carbon
    {
        return $this->waktuKeberangkatan($jadwalLama)->subHours(self::BATAS_JAM_RESCHEDULE);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Apakah pengajuan masih memenuhi batas waktu reschedule.
     */
    private function memenuhiBatasWaktu(JadwalTravel $jadwalLama): bool
    {
        return now()->lessThanOrEqualTo($this->batasWaktuReschedule($jadwalLama));
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Mencatat pengajuan reschedule beserta hasil validasinya.
     */
    private function catatPengajuanReschedule(
        PemesananTravel $pemesanan,
        JadwalTravel $jadwalBaru,
        string $alasan,
        float $biayaTambahan,
        string $status,
        ?string $alasanPenolakan = null,
    ): PengajuanReschedule {
        return PengajuanReschedule::query()->create([
            'id_akun_buyer' => $pemesanan->id_akun_buyer,
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'id_jadwal_baru' => $jadwalBaru->id_jadwal,
            'tanggal_baru' => $jadwalBaru->tanggal_berangkat->toDateString(),
            'jam_baru' => $jadwalBaru->jam_berangkat,
            'alasan' => $alasan,
            'biaya_tambahan' => $biayaTambahan,
            'status_reschedule' => $status,
            'alasan_penolakan' => $alasanPenolakan,
        ]);
    }
}
