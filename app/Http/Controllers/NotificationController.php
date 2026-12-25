<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\PemesananTravel;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

/**
 * NotificationController.
 *
 * Melayani Melihat Notifikasi Buyer (Gambar 43-44) dan Melihat Notifikasi
 * Seller (Gambar 64-65) lewat satu method, dibedakan lewat parameter route
 * $aktor (bukan menebak dari sesi).
 *
 * Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
 */
class NotificationController extends Controller
{
    public function teruskanPermintaanAmbilDaftarNotifikasi(Request $request, string $aktor = 'buyer')
    {
        // Seller/buyer belum login -> arahkan ke login sesuai aktornya,
        // bukan ke buyer.login (ini bug lama).
        if (! Auth::guard($aktor)->check()) {
            return redirect()->route($aktor.'.login');
        }

        $akunId = Auth::guard($aktor)->id();
        $filter = null;
        $ringkasan = null;
        $pratinjauPerjalanan = collect();

        $query = Notifikasi::query();

        if ($aktor === 'buyer') {
            $query->where('id_akun_buyer', $akunId);

            $filter = $request->query('filter', 'semua');

            $notifikasi = $query->latest('id_notifikasi')->get();

            // Integrasi Melacak Perjalanan: notifikasi yang terhubung ke
            // perjalanan aktif membawa pratinjau driver dan tautan tracking.
            // Dikerjakan oleh Muhammad Ghazy (134)
            $pratinjauPerjalanan = $this->ambilPratinjauPerjalananAktif($notifikasi);

            $notifikasi = $notifikasi->map(function ($item) use ($pratinjauPerjalanan) {
                // Sesuai storyboard "Notifikasi Buyer" (Gambar 42): tiap
                // kartu punya label kategori, dan kalau terkait pemesanan,
                // tautan ke halaman pesanan.
                $item->kategori_label = $this->kategoriNotifikasiBuyer($item, $pratinjauPerjalanan);

                return $item;
            });

            if ($filter === 'transaksi') {
                $notifikasi = $notifikasi->filter(
                    fn ($item): bool => $item->id_pemesanan !== null
                        && ! $pratinjauPerjalanan->has($item->id_pemesanan)
                )->values();
            } elseif ($filter === 'perjalanan') {
                $notifikasi = $notifikasi->filter(
                    fn ($item): bool => $item->id_pemesanan === null
                        || $pratinjauPerjalanan->has($item->id_pemesanan)
                )->values();
            }
        } else {
            $query->where('id_akun_seller', $akunId);

            $notifikasi = $query->latest('id_notifikasi')->get()->map(function ($item) {
                // Sesuai prototype Figma "Pusat Notifikasi" (Seller): tiap
                // kartu dikelompokkan berdasarkan kata kunci di judul.
                $item->kategori = $this->kategoriNotifikasiSeller($item->judul);

                return $item;
            });

            // Kartu "Status Hari Ini" di prototype: total notifikasi dan
            // jumlah booking baru.
            $ringkasan = [
                'total' => $notifikasi->count(),
                'booking' => $notifikasi->filter(
                    fn ($item) => $item->kategori['kunci'] === 'booking'
                )->count(),
            ];
        }

        return view($aktor.'.notifications.index', compact(
            'notifikasi',
            'filter',
            'ringkasan',
            'pratinjauPerjalanan',
        ));
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Mengambil data pemesanan/perjalanan aktif untuk notifikasi buyer yang
     * memuat ID pesanan agar kartu notifikasi dapat menampilkan pratinjau
     * driver beserta tautan ke Halaman Pantau Driver.
     */
    private function ambilPratinjauPerjalananAktif(Collection $notifikasi): Collection
    {
        if (! Schema::hasTable('pemesanan_travel')) {
            return collect();
        }

        $idPemesanan = $notifikasi
            ->pluck('id_pemesanan')
            ->filter()
            ->unique()
            ->values();

        if ($idPemesanan->isEmpty()) {
            return collect();
        }

        return PemesananTravel::query()
            ->whereIn('id_pemesanan', $idPemesanan)
            ->aktif()
            ->whereNotNull('id_perjalanan')
            ->whereHas('perjalanan')
            ->with([
                'jadwal.armada',
                'perjalanan.tripTracking',
                'penugasanDriver.driver',
                'penugasanDriver.armada',
            ])
            ->get()
            ->keyBy('id_pemesanan');
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Menentukan label kategori notifikasi buyer. Notifikasi dengan
     * perjalanan aktif ditampilkan sebagai kategori Perjalanan.
     */
    private function kategoriNotifikasiBuyer(Notifikasi $item, Collection $pratinjauPerjalanan): string
    {
        if ($item->id_pemesanan !== null && $pratinjauPerjalanan->has($item->id_pemesanan)) {
            return 'Perjalanan';
        }

        return $item->id_pemesanan ? 'Transaksi' : 'Perjalanan';
    }

    /**
     * Menentukan label, warna, dan ikon kartu notifikasi seller berdasarkan
     * kata kunci di judul, sesuai prototype Figma "Pusat Notifikasi":
     * Booking Baru, Reschedule, Pembatalan, Pengiriman Paket, Update Bahan Bakar.
     *
     * @return array{kunci: string, label: string, warna: string, icon: string}
     */
    private function kategoriNotifikasiSeller(string $judul): array
    {
        $judulKecil = strtolower($judul);

        $peta = [
            'booking' => ['label' => 'Booking Baru', 'warna' => 'green', 'icon' => 'i-ticket'],
            'reschedule' => ['label' => 'Reschedule', 'warna' => 'blue', 'icon' => 'i-clock'],
            'pembatalan' => ['label' => 'Pembatalan', 'warna' => 'red', 'icon' => 'i-alert-circle'],
            'pengiriman paket' => ['label' => 'Pengiriman Paket', 'warna' => 'green', 'icon' => 'i-truck'],
            'bahan bakar' => ['label' => 'Update Bahan Bakar', 'warna' => 'yellow', 'icon' => 'i-flag'],
        ];

        foreach ($peta as $kataKunci => $info) {
            if (str_contains($judulKecil, $kataKunci)) {
                return array_merge(['kunci' => $kataKunci], $info);
            }
        }

        return ['kunci' => 'lainnya', 'label' => 'Notifikasi', 'warna' => 'gray', 'icon' => 'i-bell'];
    }
}
