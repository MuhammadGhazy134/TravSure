<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PemesananTravel extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_DIKONFIRMASI = 'dikonfirmasi';

    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const STATUS_SELESAI = 'selesai';

    protected $table = 'pemesanan_travel';

    protected $primaryKey = 'id_pemesanan';

    public $timestamps = false;

    protected $fillable = [
        'kode_booking',
        'id_akun_buyer',
        'id_penumpang',
        'id_jadwal',
        'id_kursi',
        'id_perjalanan',
        'titik_jemput',
        'titik_antar',
        'catatan',
        'total_harga',
        'status_pemesanan',
        'tanggal_pemesanan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemesanan' => 'datetime',
            'total_harga' => 'decimal:2',
        ];
    }

    public function penumpang(): BelongsTo
    {
        return $this->belongsTo(Penumpang::class, 'id_penumpang', 'id_penumpang');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalTravel::class, 'id_jadwal', 'id_jadwal');
    }

    public function perjalanan(): BelongsTo
    {
        return $this->belongsTo(Perjalanan::class, 'id_perjalanan', 'id_perjalanan');
    }

    public function kursi(): BelongsTo
    {
        return $this->belongsTo(Kursi::class, 'id_kursi', 'id_kursi');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_pemesanan', 'id_pemesanan')
            ->latest('id_pembayaran');
    }

    public function pengajuanReschedule(): HasMany
    {
        return $this->hasMany(PengajuanReschedule::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function penugasanDriver(): HasOne
    {
        return $this->hasOne(PenugasanDriver::class, 'id_pemesanan', 'id_pemesanan')
            ->latestOfMany('id_penugasan');
    }

    public function scopeMilikBuyer(Builder $query, int $buyerId): Builder
    {
        return $query->where('id_akun_buyer', $buyerId);
    }

    public function scopeMilikSeller(Builder $query, int $sellerId): Builder
    {
        return $query->whereHas('jadwal', function (Builder $query) use ($sellerId): void {
            $query->where('id_akun_seller', $sellerId);
        });
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereIn('status_pemesanan', [
            self::STATUS_PENDING,
            self::STATUS_DIKONFIRMASI,
        ]);
    }

    public function scopeRiwayat(Builder $query): Builder
    {
        return $query->whereIn('status_pemesanan', [
            self::STATUS_DIBATALKAN,
            self::STATUS_SELESAI,
        ]);
    }
}
