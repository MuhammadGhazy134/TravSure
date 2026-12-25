<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model "DataTestimoni" sesuai Class Diagram TravSure v1.0.
 *
 * 5026241150_Muhammad Rafi Aryandono_Melihat Testimoni
 * 5026241150_Muhammad Rafi Aryandono_Memberikan Testimoni
 * 5026241150_Muhammad Rafi Aryandono_Mengelola Testimoni
 */
class DataTestimoni extends Model
{
    protected $table = 'testimoni';

    protected $primaryKey = 'id_testimoni';

    public $timestamps = false;

    protected $fillable = [
        'id_pemesanan',
        'id_akun_buyer',
        'rating',
        'teks_testimoni',
        'foto_perjalanan',
        'tanggal_testimoni',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'tanggal_testimoni' => 'datetime',
        ];
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(PemesananTravel::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(AkunBuyer::class, 'id_akun_buyer', 'id_akun_buyer');
    }

    public function dataPelanggan(): HasOne
    {
        return $this->hasOne(DataTestimoniPelanggan::class, 'id_testimoni', 'id_testimoni');
    }

    public function dataFeedback(): HasMany
    {
        return $this->hasMany(DataFeedbackSeller::class, 'id_testimoni', 'id_testimoni')
            ->orderByDesc('waktu_feedback');
    }

    /**
     * findAll() pada sequence diagram "Mengelola Testimoni":
     * semua testimoni untuk perjalanan milik seller tertentu.
     */
    public static function findAll(int $idSeller)
    {
        return static::query()
            ->with(['dataPelanggan', 'dataFeedback'])
            ->whereHas('pemesanan.jadwal', fn ($q) => $q->where('id_akun_seller', $idSeller))
            ->orderByDesc('tanggal_testimoni')
            ->get();
    }

    /**
     * findById(id) pada sequence diagram "Mengelola Testimoni".
     */
    public static function findById(int $id, int $idSeller): self
    {
        return static::query()
            ->with('dataFeedback')
            ->whereHas('pemesanan.jadwal', fn ($q) => $q->where('id_akun_seller', $idSeller))
            ->findOrFail($id);
    }

    /**
     * Inisial nama untuk avatar, contoh: "Zayn Malik" -> "ZM".
     */
    public function inisial(): string
    {
        $nama = $this->dataPelanggan?->nama_pelanggan ?? 'Pelanggan';

        return collect(preg_split('/\s+/', trim($nama)))
            ->take(2)
            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
            ->implode('');
    }

    /**
     * Bintang dalam bentuk teks, contoh rating 4 -> "★★★★☆".
     */
    public function bintang(): string
    {
        $rating = max(0, min(5, (int) $this->rating));

        return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
    }
}