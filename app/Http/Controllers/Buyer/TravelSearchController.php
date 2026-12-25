<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\JadwalTravel;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

// Dikerjakan oleh Muhammad Ghazy (134)
class TravelSearchController extends Controller
{
    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Sequence step 4: cariJadwal().
     * Menampilkan jadwal yang akan berangkat dan masih punya kursi tersedia.
     */
    public function cariJadwal(Request $request): View
    {
        $validated = $request->validate([
            'asal' => ['nullable', 'string', 'max:100'],
            'tujuan' => ['nullable', 'string', 'max:100'],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'tanggal_pulang' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:tanggal'],
            'jumlah_penumpang' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $filters = [
            'asal' => trim($validated['asal'] ?? ''),
            'tujuan' => trim($validated['tujuan'] ?? ''),
            'tanggal' => $validated['tanggal'] ?? '',
            'tanggal_pulang' => $validated['tanggal_pulang'] ?? '',
            'jumlah_penumpang' => (int) ($validated['jumlah_penumpang'] ?? 1),
        ];

        $jadwalAkanBerangkat = JadwalTravel::query()
            ->akanBerangkat()
            ->select('id_jadwal')
            ->toBase();

        $schedules = DB::table('jadwal_travel as jadwal')
            ->join('armada as armada', 'armada.id_armada', '=', 'jadwal.id_armada')
            ->join('akun_seller as seller', 'seller.id_akun_seller', '=', 'jadwal.id_akun_seller')
            ->leftJoin('kursi as kursi', function (JoinClause $join): void {
                $join->on('kursi.id_jadwal', '=', 'jadwal.id_jadwal')
                    ->where('kursi.status_kursi', '=', 'tersedia');
            })
            ->select([
                'jadwal.id_jadwal',
                'jadwal.kota_asal',
                'jadwal.kota_tujuan',
                'jadwal.tanggal_berangkat',
                'jadwal.jam_berangkat',
                'jadwal.jam_tiba',
                'jadwal.harga_tiket',
                'armada.nama_kendaraan',
                'armada.jenis_kendaraan',
                'seller.nama_seller',
                DB::raw('COUNT(kursi.id_kursi) AS kursi_tersedia'),
            ])
            ->whereIn('jadwal.id_jadwal', $jadwalAkanBerangkat)
            ->when($filters['asal'] !== '', function ($query) use ($filters): void {
                $query->where('jadwal.kota_asal', 'like', '%'.$filters['asal'].'%');
            })
            ->when($filters['tujuan'] !== '', function ($query) use ($filters): void {
                $query->where('jadwal.kota_tujuan', 'like', '%'.$filters['tujuan'].'%');
            })
            ->when($filters['tanggal'] !== '', function ($query) use ($filters): void {
                $query->whereDate('jadwal.tanggal_berangkat', $filters['tanggal']);
            })
            ->groupBy([
                'jadwal.id_jadwal',
                'jadwal.kota_asal',
                'jadwal.kota_tujuan',
                'jadwal.tanggal_berangkat',
                'jadwal.jam_berangkat',
                'jadwal.jam_tiba',
                'jadwal.harga_tiket',
                'armada.nama_kendaraan',
                'armada.jenis_kendaraan',
                'seller.nama_seller',
            ])
            ->havingRaw('COUNT(kursi.id_kursi) >= ?', [$filters['jumlah_penumpang']])
            ->orderBy('jadwal.tanggal_berangkat')
            ->orderBy('jadwal.jam_berangkat')
            ->paginate(10)
            ->withQueryString();

        return view('buyer.booking.search', [
            'schedules' => $schedules,
            'filters' => $filters,
        ]);
    }

    // Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Sequence step 11: detailJadwal().
     * Menampilkan detail perjalanan, harga tiket, dan fasilitas.
     */
    public function detailJadwal(JadwalTravel $jadwal): View
    {
        $jadwal = JadwalTravel::query()
            ->akanBerangkat()
            ->with('armada')
            ->findOrFail($jadwal->getKey());

        return view('buyer.booking.detail', [
            'jadwal' => $jadwal,
            'namaSeller' => (string) DB::table('akun_seller')
                ->where('id_akun_seller', $jadwal->id_akun_seller)
                ->value('nama_seller'),
            'jumlahKursiTersedia' => $jadwal->kursiTersedia()->count(),
        ]);
    }
}
