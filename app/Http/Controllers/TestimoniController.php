<?php

namespace App\Http\Controllers;

use App\Models\DataTestimoni;
use App\Models\DataTestimoniPelanggan;
use App\Models\PemesananTravel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * TestimoniController sesuai Class Diagram TravSure v1.0:
 * + tampilkanTestimoni()
 * + aktifkanKolomPengisian()
 * + simpanTestimoni(teksTestimoni : string)
 * + getAllTestimoni()
 * + getDetailTestimoni(id : int)
 *
 * 5026241150_Muhammad Rafi Aryandono_Melihat Testimoni
 * 5026241150_Muhammad Rafi Aryandono_Memberikan Testimoni
 * 5026241150_Muhammad Rafi Aryandono_Mengelola Testimoni
 */
class TestimoniController extends Controller
{
    /**
     * UC Melihat Testimoni & UC Memberikan Testimoni (langkah 1).
     *
     * Sequence "Memberikan Testimoni":
     * 1. GET /testimoni -> 1.1 tampilkanTestimoni()
     */
    public function tampilkanTestimoni(Request $request): View
    {
        // Mengambil seluruh data testimoni dari Data Testimoni.
        $daftarTestimoni = DataTestimoni::with('dataPelanggan')
            ->orderByDesc('tanggal_testimoni')
            ->get();

        $total = $daftarTestimoni->count();
        $rataRata = $total > 0 ? round($daftarTestimoni->avg('rating'), 1) : 0;

        // Persentase tiap bintang (5 sampai 1).
        $distribusi = collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($bintang) => [
            $bintang => $total > 0
                ? (int) round($daftarTestimoni->where('rating', $bintang)->count() / $total * 100)
                : 0,
        ]);

        // 1.1.1 renderHalamanTestimoni()
        // 1.1.1.1 Menampilkan halaman testimoni.
        return view('buyer.reviews.index', [
            'daftarTestimoni' => $daftarTestimoni,
            'total' => $total,
            'rataRata' => $rataRata,
            'distribusi' => $distribusi,
            'idTestimoniBaru' => session('id_testimoni_baru'),
        ]);
    }

    /**
     * UC Memberikan Testimoni (langkah 2).
     *
     * 2. Klik ikon pensil -> 2.1 aktifkanKolomPengisian()
     */
    public function aktifkanKolomPengisian(Request $request): View
    {
        $buyer = Auth::guard('buyer')->user();

        $pemesananSelesai = $this->ambilPemesananSelesai($buyer->id_akun_buyer);

        // 2.2 tampilkanKolomTestimoni()
        // 2.2.1 Kolom pengisian testimoni aktif.
        return view('buyer.reviews.write', [
            'pemesananSelesai' => $pemesananSelesai,
            'dipilih' => $request->integer('pemesanan') ?: $pemesananSelesai->first()?->id_pemesanan,
        ]);
    }

    /**
     * UC Memberikan Testimoni (langkah 3).
     *
     * 3. Ketik testimoni -> 3.1 kirimDataTestimoni(teksTestimoni)
     * -> 3.1.1 POST /testimoni -> 3.1.1.1 simpanTestimoni(teksTestimoni)
     */
    public function simpanTestimoni(Request $request): RedirectResponse
    {
        $buyer = Auth::guard('buyer')->user();

        $pemesananSelesai = $this->ambilPemesananSelesai($buyer->id_akun_buyer);

        $validated = $request->validate([
            'teks_testimoni' => ['required', 'string', 'max:1000'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'id_pemesanan' => ['required', 'integer', Rule::in($pemesananSelesai->pluck('id_pemesanan')->all())],
            'foto_perjalanan' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'teks_testimoni.required' => 'Testimoni tidak boleh kosong.',
            'teks_testimoni.max' => 'Testimoni maksimal 1000 karakter.',
            'rating.required' => 'Pilih rating 1 sampai 5 bintang.',
            'rating.between' => 'Rating harus antara 1 sampai 5.',
            'id_pemesanan.required' => 'Pilih perjalanan yang ingin diulas.',
            'id_pemesanan.in' => 'Perjalanan ini belum selesai atau sudah pernah diulas.',
            'foto_perjalanan.image' => 'File harus berupa gambar.',
            'foto_perjalanan.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $perjalanan = $pemesananSelesai->firstWhere('id_pemesanan', $validated['id_pemesanan']);

        $pathFoto = $request->hasFile('foto_perjalanan')
            ? $request->file('foto_perjalanan')->store('testimoni', 'public')
            : null;

        // 3.1.1.1.1 storeTestimoni(teksTestimoni) ke Data Testimoni.
        $dataTestimoni = DB::transaction(function () use ($validated, $buyer, $perjalanan, $pathFoto) {
            $dataTestimoni = DataTestimoni::create([
                'id_pemesanan' => $validated['id_pemesanan'],
                'id_akun_buyer' => $buyer->id_akun_buyer,
                'rating' => $validated['rating'],
                'teks_testimoni' => $validated['teks_testimoni'],
                'foto_perjalanan' => $pathFoto,
                'tanggal_testimoni' => now(),
            ]);

            $dataTestimoni->dataPelanggan()->create([
                'nama_pelanggan' => $buyer->nama_lengkap,
                'rute_perjalanan' => $perjalanan->jadwal->kota_asal . ' → ' . $perjalanan->jadwal->kota_tujuan,
                'tanggal_perjalanan' => $perjalanan->jadwal->tanggal_berangkat,
            ]);

            return $dataTestimoni;
        });

        // Data testimoni berhasil disimpan.
        // tampilkanTestimoniBaru(dataTestimoni)
        // Testimoni baru berhasil ditampilkan.
        return redirect()
            ->route('buyer.testimoni.index')
            ->with('id_testimoni_baru', $dataTestimoni->id_testimoni)
            ->with('success', 'Testimoni baru berhasil ditampilkan.');
    }

    /**
     * UC Mengelola Testimoni (langkah 2).
     *
     * 2. Klik More Testimoni -> 2.1 navigate('/seller/testimoni')
     * -> 2.1.1 getAllTestimoni()
     */
        public function getAllTestimoni(): View|RedirectResponse
    {
        // Memeriksa autentikasi Seller.
        if (! Auth::guard('seller')->check()) {
            return redirect()->route('seller.login');
        }

        $seller = Auth::guard('seller')->user();

        // 2.1.1.1 findAll()
        // 2.1.1.2 daftarTestimoni
        $daftarTestimoni = DataTestimoni::findAll($seller->id_akun_seller);

        $rataRata = $daftarTestimoni->count() > 0
            ? round($daftarTestimoni->avg('rating'), 1)
            : 0;

        // Filter daftar: semua, positif, perlu perhatian, atau belum dibalas.
        $daftarFilter = [
            'semua' => 'Semua',
            'positif' => 'Positif',
            'perhatian' => 'Perlu Perhatian',
            'belum-dibalas' => 'Belum Dibalas',
        ];

        $hasilFilter = [
            'semua' => $daftarTestimoni,
            'positif' => $daftarTestimoni->where('rating', '>=', 4),
            'perhatian' => $daftarTestimoni->where('rating', '<=', 3),
            'belum-dibalas' => $daftarTestimoni->filter(fn ($item) => $item->dataFeedback->isEmpty()),
        ];

        $filter = request()->query('filter');
        $filter = is_string($filter) && isset($daftarFilter[$filter]) ? $filter : 'semua';

        // 2.1.1.2.1 tampilkanSeluruhTestimoni
        // 2.1.1.2.1.1 Daftar testimoni ditampilkan.
        return view('seller.reviews.index', [
            'daftarTestimoni' => $hasilFilter[$filter],
            'rataRata' => $rataRata,
            'daftarFilter' => $daftarFilter,
            'jumlahFilter' => array_map(fn ($daftar) => $daftar->count(), $hasilFilter),
            'filter' => $filter,
        ]);
    }

    /**
     * UC Mengelola Testimoni (langkah 3).
     *
     * 3. Klik salah satu testimoni -> 3.1 navigate('/seller/testimoni/{id}')
     * -> 3.1.1 getDetailTestimoni(id)
     */
    public function getDetailTestimoni(int $id): View|RedirectResponse
    {
        // Memeriksa autentikasi Seller.
        if (! Auth::guard('seller')->check()) {
            return redirect()->route('seller.login');
        }

        $seller = Auth::guard('seller')->user();

        // 3.1.1.1 findById(id)
        // 3.1.1.2 dataTestimoni
        $dataTestimoni = DataTestimoni::findById($id, $seller->id_akun_seller);

        // 3.1.1.2.1 loadDataPelanggan(id)
        // 3.1.1.2.2 dataTestimoniPelanggan
        $dataTestimoniPelanggan = DataTestimoniPelanggan::loadDataPelanggan($dataTestimoni->id_testimoni);

        // 3.1.1.2.2.1 loadDataDriver(id)
        // dataDriver
        $dataDriver = $this->loadDataDriver($dataTestimoni->id_pemesanan);

        // Draft feedback yang tersimpan di Browser Session Storage (langkah 4).
        $draftFeedback = session("draft_feedback.{$dataTestimoni->id_testimoni}");

        // 3.1.1.2.2.1.1 tampilkanDetailTestimoni
        // 3.1.1.2.2.1.1.1 Detail testimoni ditampilkan.
        return view('seller.reviews.detail', [
            'dataTestimoni' => $dataTestimoni,
            'dataTestimoniPelanggan' => $dataTestimoniPelanggan,
            'dataDriver' => $dataDriver,
            'draftFeedback' => $draftFeedback,
        ]);
    }

    /**
     * Pemesanan milik buyer yang sudah selesai dan belum punya testimoni.
     */
    private function ambilPemesananSelesai(int $idBuyer): Collection
    {
        return PemesananTravel::with('jadwal')
            ->milikBuyer($idBuyer)
            ->where('status_pemesanan', PemesananTravel::STATUS_SELESAI)
            ->whereNotIn('id_pemesanan', DataTestimoni::query()->select('id_pemesanan'))
            ->orderByDesc('id_pemesanan')
            ->get();
    }

    /**
     * loadDataDriver(id) ke Data Driver
     * (pemesanan -> penugasan_driver -> driver).
     */
    private function loadDataDriver(int $idPemesanan): ?object
    {
        return DB::table('penugasan_driver as pd')
            ->join('driver as d', 'd.id_driver', '=', 'pd.id_driver')
            ->where('pd.id_pemesanan', $idPemesanan)
            ->select('d.nama_driver', 'd.kode_driver', 'd.nomor_telepon')
            ->first();
    }
}