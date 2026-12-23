<?php

namespace App\Http\Controllers;

use App\Models\InformasiKontakCustomerService;

/**
 * Sesuai Robustness & Sequence Diagram "Menghubungi Customer Service" (Gambar 34-35).
 * Sebelumnya FaqController::help() — satu halaman kontak. Sekarang tiap tombol
 * langsung redirect ke aplikasi eksternal (wa.me / mailto / tel), datanya dari DB.
 *
 * Dikerjakan oleh: Raffly Faizal Altariq - 5026241158
 */
class ProsesPilihanSaluranKontak extends Controller
{
    public function memprosesSaluranKontakWhatsapp()
    {
        return $this->bukaSaluran('whatsapp', fn (string $nomor) =>
            'https://wa.me/' . $this->formatNomorInternasional($nomor)
        );
    }

    public function memprosesSaluranKontakEmail()
    {
        return $this->bukaSaluran('email', fn (string $email) => 'mailto:' . $email);
    }

    public function memprosesSaluranKontakTelepon()
    {
        return $this->bukaSaluran('telepon', fn (string $nomor) =>
            'tel:' . $this->formatNomorInternasional($nomor)
        );
    }

    // 2.1.1.1 Ambil detail Kontak terpilih dari Informasi Kontak Customer Service
    private function bukaSaluran(string $jenis, \Closure $buatUrl)
    {
        $kontak = InformasiKontakCustomerService::query()
            ->whereRaw('LOWER(jenis_saluran) LIKE ?', ['%' . $jenis . '%'])
            ->first();

        // Gagal memuat tampilan -> Halaman Pesan Error
        if (! $kontak || blank($kontak->detail_kontak)) {
            return view('buyer.help.error', [
                'pesan' => 'Kontak ' . ucfirst($jenis) . ' belum tersedia saat ini.',
            ]);
        }

        // Berhasil memuat tampilan -> buka aplikasi eksternal
        return redirect()->away($buatUrl($kontak->detail_kontak));
    }

    // Ubah "0812-3456" / "0812 3456" jadi "628123456"
    private function formatNomorInternasional(string $nomor): string
    {
        $angkaSaja = preg_replace('/\D/', '', $nomor);

        return str_starts_with($angkaSaja, '0')
            ? '62' . substr($angkaSaja, 1)
            : $angkaSaja;
    }
}