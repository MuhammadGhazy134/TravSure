<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Testimoni extends Model
{
    protected $table = 'testimoni';

    protected $primaryKey = 'id_testimoni';

    // Tabel testimoni tidak punya kolom created_at / updated_at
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

    /**
     * Data tampilan testimoni (nama, rute, status verifikasi).
     */
    public function pelanggan(): HasOne
    {
        return $this->hasOne(TestimoniPelanggan::class, 'id_testimoni', 'id_testimoni');
    }

    /**
     * Tanggapan seller untuk testimoni ini.
     */
    public function feedback(): HasMany
    {
        return $this->hasMany(FeedbackSeller::class, 'id_testimoni', 'id_testimoni')
            ->orderByDesc('waktu_feedback');
    }

    /**
     * Inisial nama untuk avatar, contoh: "Zayn Malik" -> "ZM".
     */
    public function inisial(): string
    {
        $nama = $this->pelanggan?->nama_pelanggan ?? 'Pelanggan';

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