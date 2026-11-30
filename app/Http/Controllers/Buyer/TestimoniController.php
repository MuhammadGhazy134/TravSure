<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use App\Models\TestimoniPelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TestimoniController extends Controller
{
    /**
     * Status pemesanan yang boleh diberi testimoni.
     * Sesuaikan dengan nilai status_pemesanan yang dipakai tim booking.
     */
    private const STATUS_BOLEH_TESTIMONI = ['selesai'];

    /**
     * Use case: Melihat Testimoni.
     */
    public function index(): View
    {
        $testimoni = Testimoni::with('pelanggan')
            ->whereHas('pelanggan', fn ($q) => $q->where('status_verifikasi', TestimoniPelanggan::STATUS_DISETUJUI))
            ->orderByDesc('tanggal_testimoni')
            ->get();

        $total = $testimoni->count();
        $rataRata = $total > 0 ? round($testimoni->avg('rating'), 1) : 0;

        // Persentase tiap bintang (5 sampai 1)
        $distribusi = collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($bintang) => [
            $bintang => $total > 0
                ? (int) round($testimoni->where('rating', $bintang)->count() / $total * 100)
                : 0,
        ]);

        // Testimoni milik buyer yang sedang login (semua status)
        $idBuyer = $this->idBuyer();
        $testimoniSaya = $idBuyer
            ? Testimoni::with('pelanggan')
                ->where('id_akun_buyer', $idBuyer)
                ->orderByDesc('tanggal_testimoni')
                ->get()
            : collect();

        return view('buyer.reviews.index', compact(
            'testimoni',
            'total',
            'rataRata',
            'distribusi',
            'testimoniSaya'
        ));
    }

    /**
     * Use case: Memberikan Testimoni (form).
     */
    public function create(Request $request): View|RedirectResponse
    {
        $idBuyer = $this->idBuyer();

        if (! $idBuyer) {
            return redirect()->route('buyer.login')
                ->with('error', 'Silakan login terlebih dahulu untuk memberikan testimoni.');
        }

        $pemesanan = $this->pemesananBisaDiulas($idBuyer);
        $dipilih = $request->integer('pemesanan') ?: $pemesanan->first()?->id_pemesanan;

        return view('buyer.reviews.write', compact('pemesanan', 'dipilih'));
    }

    /**
     * Use case: Memberikan Testimoni (simpan).
     */
    public function store(Request $request): RedirectResponse
    {
        $idBuyer = $this->idBuyer();

        if (! $idBuyer) {
            return redirect()->route('buyer.login')
                ->with('error', 'Silakan login terlebih dahulu untuk memberikan testimoni.');
        }

        $pemesanan = $this->pemesananBisaDiulas($idBuyer);

        $data = $request->validate([
            'id_pemesanan' => ['required', 'integer', Rule::in($pemesanan->pluck('id_pemesanan')->all())],
            'rating' => ['required', 'integer', 'between:1,5'],
            'teks_testimoni' => ['nullable', 'string', 'max:1000'],
            'foto_perjalanan' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'id_pemesanan.required' => 'Pilih perjalanan yang ingin diulas.',
            'id_pemesanan.in' => 'Perjalanan ini tidak bisa diulas atau sudah pernah diulas.',
            'rating.required' => 'Pilih rating 1 sampai 5 bintang.',
            'rating.between' => 'Rating harus antara 1 sampai 5.',
            'teks_testimoni.max' => 'Ulasan maksimal 1000 karakter.',
            'foto_perjalanan.image' => 'File harus berupa gambar.',
            'foto_perjalanan.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $perjalanan = $pemesanan->firstWhere('id_pemesanan', $data['id_pemesanan']);

        $pathFoto = $request->hasFile('foto_perjalanan')
            ? $request->file('foto_perjalanan')->store('testimoni', 'public')
            : null;

        DB::transaction(function () use ($data, $idBuyer, $perjalanan, $pathFoto) {
            $testimoni = Testimoni::create([
                'id_pemesanan' => $data['id_pemesanan'],
                'id_akun_buyer' => $idBuyer,
                'rating' => $data['rating'],
                'teks_testimoni' => $data['teks_testimoni'] ?? null,
                'foto_perjalanan' => $pathFoto,
                'tanggal_testimoni' => now(),
            ]);

            $testimoni->pelanggan()->create([
                'nama_pelanggan' => DB::table('akun_buyer')
                    ->where('id_akun_buyer', $idBuyer)
                    ->value('nama_lengkap') ?? 'Pelanggan',
                'status_verifikasi' => TestimoniPelanggan::STATUS_MENUNGGU,
                'rute_perjalanan' => $perjalanan->kota_asal . ' → ' . $perjalanan->kota_tujuan,
                'tanggal_perjalanan' => $perjalanan->tanggal_berangkat,
            ]);
        });

        return redirect()->route('buyer.testimoni.index')
            ->with('success', 'Terima kasih! Testimoni kamu terkirim dan menunggu verifikasi seller.');
    }

    /**
     * Pemesanan milik buyer yang sudah selesai dan belum punya testimoni.
     */
    private function pemesananBisaDiulas(int $idBuyer): Collection
    {
        return DB::table('pemesanan_travel as p')
            ->join('jadwal_travel as j', 'j.id_jadwal', '=', 'p.id_jadwal')
            ->leftJoin('testimoni as t', 't.id_pemesanan', '=', 'p.id_pemesanan')
            ->where('p.id_akun_buyer', $idBuyer)
            ->whereIn('p.status_pemesanan', self::STATUS_BOLEH_TESTIMONI)
            ->whereNull('t.id_testimoni')
            ->orderByDesc('j.tanggal_berangkat')
            ->get([
                'p.id_pemesanan',
                'p.kode_booking',
                'p.status_pemesanan',
                'j.kota_asal',
                'j.kota_tujuan',
                'j.tanggal_berangkat',
            ]);
    }

    /**
     * SEMENTARA: ambil id buyer yang login.
     * Ganti isi method ini kalau tim auth sudah selesai (misalnya auth('buyer')->id()).
     */
    private function idBuyer(): ?int
    {
        $id = session('id_akun_buyer');

        // Mode development: pakai buyer pertama di database supaya bisa dites tanpa login
        if (! $id && app()->environment('local')) {
            $id = DB::table('akun_buyer')->orderBy('id_akun_buyer')->value('id_akun_buyer');
        }

        return $id ? (int) $id : null;
    }
}