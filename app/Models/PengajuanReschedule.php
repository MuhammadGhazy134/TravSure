<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

## Dikerjakan oleh Muhammad Ghazy (134)
class PengajuanReschedule extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DITOLAK = 'ditolak';

    protected $table = 'pengajuan_reschedule';

    protected $primaryKey = 'id_reschedule';

    public $timestamps = false;

    protected $fillable = [
        'id_akun_buyer',
        'id_pemesanan',
        'id_jadwal_baru',
        'tanggal_baru',
        'jam_baru',
        'alasan',
        'biaya_tambahan',
        'status_reschedule',
        'alasan_penolakan',
    ];

    ## Dikerjakan oleh Muhammad Ghazy (134)
    protected function casts(): array
    {
        return [
            'tanggal_baru' => 'date',
            'biaya_tambahan' => 'decimal:2',
        ];
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(AkunBuyer::class, 'id_akun_buyer', 'id_akun_buyer');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(PemesananTravel::class, 'id_pemesanan', 'id_pemesanan');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function jadwalBaru(): BelongsTo
    {
        return $this->belongsTo(JadwalTravel::class, 'id_jadwal_baru', 'id_jadwal');
    }
}
