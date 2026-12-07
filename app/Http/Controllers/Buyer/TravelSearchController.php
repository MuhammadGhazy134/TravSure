<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TravelSearchController extends Controller
{
    /**
     * Display upcoming travel schedules that still have available seats.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'asal' => ['nullable', 'string', 'max:100'],
            'tujuan' => ['nullable', 'string', 'max:100'],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $filters = [
            'asal' => trim($validated['asal'] ?? ''),
            'tujuan' => trim($validated['tujuan'] ?? ''),
            'tanggal' => $validated['tanggal'] ?? '',
        ];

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
            ->where('jadwal.tanggal_berangkat', '>=', today()->toDateString())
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
            ->havingRaw('COUNT(kursi.id_kursi) > 0')
            ->orderBy('jadwal.tanggal_berangkat')
            ->orderBy('jadwal.jam_berangkat')
            ->paginate(10)
            ->withQueryString();

        return view('buyer.booking.search', [
            'schedules' => $schedules,
            'filters' => $filters,
        ]);
    }
}
