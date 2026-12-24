<?php

namespace App\Http\Requests\Buyer;

use App\Models\JadwalTravel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

## Dikerjakan oleh Muhammad Ghazy (134)
class StoreBookingRequest extends FormRequest
{
    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * Autentikasi buyer ditangani oleh middleware auth:buyer.
     */
    public function authorize(): bool
    {
        return true;
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $jadwal = $this->route('jadwal');
        $jadwalId = $jadwal instanceof JadwalTravel ? $jadwal->id_jadwal : $jadwal;

        return [
            'id_kursi' => [
                'required',
                'integer',
                Rule::exists('kursi', 'id_kursi')->where(
                    fn ($query) => $query->where('id_jadwal', $jadwalId)
                ),
            ],
            'nama_penumpang' => ['required', 'string', 'max:150'],
            'nomor_telepon' => ['required', 'string', 'max:25'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'titik_jemput' => ['required', 'string', 'max:255'],
            'titik_antar' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'setuju' => ['accepted'],
        ];
    }

    ## Dikerjakan oleh Muhammad Ghazy (134)
    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id_kursi.required' => 'Pilih kursi terlebih dahulu.',
            'id_kursi.exists' => 'Kursi yang dipilih sudah tidak tersedia.',
            'nama_penumpang.required' => 'Nama penumpang wajib diisi.',
            'nomor_telepon.required' => 'Nomor telepon wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'titik_jemput.required' => 'Titik jemput wajib diisi.',
            'titik_antar.required' => 'Titik antar wajib diisi.',
            'setuju.accepted' => 'Anda harus menyetujui ketentuan perjalanan.',
        ];
    }
}
