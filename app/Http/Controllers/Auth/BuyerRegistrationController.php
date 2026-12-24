<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AkunBuyer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Nama     : Muhammad Rifqi Ahnaf Novanto
 * NRP      : 5026241118
 * Kelas    : PPPL A
 * Use Case : UC-01 - Membuat Akun Baru
 */
class BuyerRegistrationController extends Controller
{
    public function showRegistrationForm()
    {
        return view('buyer.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:akun_buyer,email',
            'nomor_hp' => 'required|string|max:25',
            'password' => 'required|string|min:8|max:72',
            'persetujuan_syarat_ketentuan' => 'required|accepted',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'nomor_hp.required' => 'Nomor HP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'persetujuan_syarat_ketentuan.required' =>
                'Anda harus menyetujui syarat dan ketentuan.',
            'persetujuan_syarat_ketentuan.accepted' =>
                'Anda harus menyetujui syarat dan ketentuan.',
        ]);

        AkunBuyer::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'nomor_hp' => $validated['nomor_hp'],
            'kata_sandi' => Hash::make($validated['password']),
            'persetujuan_syarat_ketentuan' => true,
        ]);

        return redirect()
            ->route('buyer.login')
            ->with('success', 'Pendaftaran berhasil. Silakan masuk.');
    }
}