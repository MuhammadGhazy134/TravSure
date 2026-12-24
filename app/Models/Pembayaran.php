<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

## Dikerjakan oleh Muhammad Ghazy (134)
class Pembayaran extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_LUNAS = 'lunas';

    public const STATUS_GAGAL = 'gagal';

    public const METODE_EWALLET = 'E-Wallet & QRIS';

    public const METODE_TRANSFER = 'Transfer Bank';

    public const BIAYA_LAYANAN = 5000.00;

    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    public $timestamps = false;

    protected $fillable = [
        'id_pemesanan',
        'metode_pembayaran',
        'harga_tiket',
        'biaya_layanan',
        'total_pembayaran',
        'status_pembayaran',
        'waktu_pembayaran',
    ];

    ## Dikerjakan oleh Muhammad Ghazy (134)
    protected function casts(): array
    {
        return [
            'harga_tiket' => 'decimal:2',
            'biaya_layanan' => 'decimal:2',
            'total_pembayaran' => 'decimal:2',
            'waktu_pembayaran' => 'datetime',
        ];
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(PemesananTravel::class, 'id_pemesanan', 'id_pemesanan');
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * @return array<string, string>
     */
    public static function daftarMetode(): array
    {
        return [
            self::METODE_EWALLET => 'Bayar melalui dompet digital atau QRIS',
            self::METODE_TRANSFER => 'Transfer melalui virtual account',
        ];
    }
}
