<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\PemesananTravel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

## Dikerjakan oleh Muhammad Ghazy (134)
/**
 * Mengelola Pesanan Seller sesuai sequence diagram CDR (Gambar 47):
 * - GET /orders (daftar pesanan)
 * - GET /orders?search=kata_kunci (pencarian pesanan)
 * - GET /orders/{id} (detail pesanan)
 */
class OrderController extends Controller
{
    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menampilkan daftar pesanan milik seller yang sedang login.
     */
    public function teruskanPermintaanDaftarPesanan(Request $request): View
    {
        $sellerId = (int) Auth::guard('seller')->id();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['semua', 'aktif', 'pending'])],
        ]);

        $kataKunci = trim((string) ($validated['search'] ?? ''));
        $filterStatus = $validated['status'] ?? 'semua';

        $query = PemesananTravel::query()
            ->milikSeller($sellerId)
            ->with(['penumpang', 'jadwal.armada', 'kursi'])
            ->orderByDesc('tanggal_pemesanan')
            ->orderByDesc('id_pemesanan');

        if ($kataKunci !== '') {
            $this->cariPesanan($query, $kataKunci);
        }

        if ($filterStatus === 'aktif') {
            $query->aktif();
        } elseif ($filterStatus === 'pending') {
            $query->where('status_pemesanan', PemesananTravel::STATUS_PENDING);
        }

        $daftarPesanan = $query->paginate(10)->withQueryString();

        return view('seller.orders.index', [
            'daftarPesanan' => $daftarPesanan,
            'kataKunci' => $kataKunci,
            'filterStatus' => $filterStatus,
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menampilkan detail pesanan milik seller yang sedang login, termasuk
     * data penumpang, jadwal, kursi, pembayaran, serta driver dan kendaraan
     * jika sudah ditugaskan.
     */
    public function teruskanPermintaanDetailPesanan(PemesananTravel $pemesanan): View
    {
        $sellerId = (int) Auth::guard('seller')->id();

        $pemesanan = PemesananTravel::query()
            ->milikSeller($sellerId)
            ->with([
                'penumpang',
                'jadwal.armada',
                'kursi',
                'pembayaran',
                'penugasanDriver.driver',
                'penugasanDriver.armada',
            ])
            ->findOrFail($pemesanan->getKey());

        return view('seller.orders.detail', [
            'pemesanan' => $pemesanan,
        ]);
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Mencari pesanan berdasarkan kode booking atau nama penumpang.
     */
    private function cariPesanan(Builder $query, string $kataKunci): void
    {
        $pola = '%'.$kataKunci.'%';

        $query->where(function (Builder $query) use ($pola): void {
            $query->where('kode_booking', 'like', $pola)
                ->orWhereHas('penumpang', function (Builder $query) use ($pola): void {
                    $query->where('nama_penumpang', 'like', $pola);
                });
        });
    }
}
