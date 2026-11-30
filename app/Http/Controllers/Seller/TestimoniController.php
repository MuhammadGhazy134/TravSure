<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use App\Models\TestimoniPelanggan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TestimoniController extends Controller
{
    /**
     * Use case: Mengelola Testimoni (daftar).
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $semua = $this->testimoniSeller()->with('pelanggan')->get();

        $testimoni = $semua
            ->when($status, fn ($c) => $c->filter(fn ($t) => $t->pelanggan?->status_verifikasi === $status))
            ->sortByDesc('tanggal_testimoni')
            ->values();

        $rataRata = $semua->count() > 0 ? round($semua->avg('rating'), 1) : 0;

        $jumlahStatus = [
            'semua' => $semua->count(),
            TestimoniPelanggan::STATUS_MENUNGGU => $semua->where('pelanggan.status_verifikasi', TestimoniPelanggan::STATUS_MENUNGGU)->count(),
            TestimoniPelanggan::STATUS_DISETUJUI => $semua->where('pelanggan.status_verifikasi', TestimoniPelanggan::STATUS_DISETUJUI)->count(),
            TestimoniPelanggan::STATUS_DITOLAK => $semua->where('pelanggan.status_verifikasi', TestimoniPelanggan::STATUS_DITOLAK)->count(),
        ];

        return view('seller.reviews.index', compact('testimoni', 'rataRata', 'jumlahStatus', 'status'));
    }

    /**
     * Use case: Mengelola Testimoni (detail).
     */
    public function show(int $id): View
    {
        $testimoni = $this->testimoniSeller()
            ->with(['pelanggan', 'feedback'])
            ->findOrFail($id);

        return view('seller.reviews.detail', compact('testimoni'));
    }

    /**
     * Use case: Mengelola Testimoni (setujui / tolak).
     */
    public function verifikasi(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'status_verifikasi' => ['required', Rule::in([
                TestimoniPelanggan::STATUS_DISETUJUI,
                TestimoniPelanggan::STATUS_DITOLAK,
            ])],
        ]);

        $testimoni = $this->testimoniSeller()->with('pelanggan')->findOrFail($id);
        $testimoni->pelanggan?->update(['status_verifikasi' => $data['status_verifikasi']]);

        $pesan = $data['status_verifikasi'] === TestimoniPelanggan::STATUS_DISETUJUI
            ? 'Testimoni disetujui dan sekarang tampil untuk pelanggan.'
            : 'Testimoni ditolak dan tidak akan ditampilkan.';

        return redirect()->route('seller.testimoni.show', $id)->with('success', $pesan);
    }

    /**
     * Use case: Mengelola Testimoni (kirim tanggapan).
     */
    public function tanggapi(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'isi_feedback' => ['required', 'string', 'max:1000'],
        ], [
            'isi_feedback.required' => 'Tanggapan tidak boleh kosong.',
            'isi_feedback.max' => 'Tanggapan maksimal 1000 karakter.',
        ]);

        $testimoni = $this->testimoniSeller()->findOrFail($id);

        $testimoni->feedback()->create([
            'id_akun_seller' => $this->idSeller(),
            'isi_feedback' => $data['isi_feedback'],
            'status_feedback' => 'aktif',
            'waktu_feedback' => now(),
        ]);

        return redirect()->route('seller.testimoni.show', $id)->with('success', 'Tanggapan berhasil dikirim.');
    }

    /**
     * Query testimoni yang hanya milik seller ini
     * (testimoni -> pemesanan_travel -> jadwal_travel.id_akun_seller).
     */
    private function testimoniSeller(): Builder
    {
        $idSeller = $this->idSeller();

        abort_unless($idSeller, 403, 'Silakan login sebagai seller terlebih dahulu.');

        return Testimoni::query()->whereIn('id_pemesanan', function ($q) use ($idSeller) {
            $q->select('p.id_pemesanan')
                ->from('pemesanan_travel as p')
                ->join('jadwal_travel as j', 'j.id_jadwal', '=', 'p.id_jadwal')
                ->where('j.id_akun_seller', $idSeller);
        });
    }

    /**
     * SEMENTARA: ambil id seller yang login.
     * Ganti isi method ini kalau tim auth sudah selesai (misalnya auth('seller')->id()).
     */
    private function idSeller(): ?int
    {
        $id = session('id_akun_seller');

        if (! $id && app()->environment('local')) {
            $id = DB::table('akun_seller')->orderBy('id_akun_seller')->value('id_akun_seller');
        }

        return $id ? (int) $id : null;
    }
}