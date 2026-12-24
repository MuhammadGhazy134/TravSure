<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
/**
 * Nama     : Muhammad Rifqi Ahnaf Novanto
 * NRP      : 5026241118
 * Kelas    : PPPL A
 * Use Case : UC-02 - Melakukan Login
 */
class LoginController extends Controller
{
    /**
     * Menampilkan halaman Login Buyer.
     */
    public function showBuyerLogin()
    {
        if (Auth::guard('buyer')->check()) {
            return redirect()->route('buyer.dashboard');
        }

        return view('buyer.login');
    }

    /**
     * Menampilkan halaman Login Seller.
     */
    public function showSellerLogin()
    {
        if (Auth::guard('seller')->check()) {
            return redirect()->route('seller.dashboard');
        }

        return view('seller.login');
    }

    /**
     * Memproses autentikasi Buyer.
     */
    public function loginBuyer(Request $request)
    {
        return $this->login($request, 'buyer');
    }

    /**
     * Memproses autentikasi Seller.
     */
    public function loginSeller(Request $request)
    {
        return $this->login($request, 'seller');
    }

    /**
     * Memvalidasi dan memeriksa data akun.
     */
    private function login(
        Request $request,
        string $guard
    ) {
        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
                'max:150',
            ],

            'password' => [
                'required',
                'string',
                'max:72',
            ],
        ], [
            'email.required' =>
                'Email wajib diisi.',

            'email.email' =>
                'Format email tidak valid.',

            'password.required' =>
                'Kata sandi wajib diisi.',
        ]);

        // Memeriksa akun berdasarkan guard.
        if (Auth::guard($guard)->attempt($credentials)) {

            // Hanya satu jenis akun aktif per sesi.
            $otherGuard = $guard === 'buyer'
                ? 'seller'
                : 'buyer';

            Auth::guard($otherGuard)->logout();

            // Mencegah session fixation.
            $request->session()->regenerate();

            // Mengarahkan aktor ke dashboard masing-masing.
            return redirect()
                ->route($guard . '.dashboard');
        }

        // Autentikasi gagal.
        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi salah.',
            ])
            ->onlyInput('email');
    }

    /**
     * Logout Buyer.
     */
    public function logoutBuyer(Request $request)
    {
        return $this->logout($request, 'buyer');
    }

    /**
     * Logout Seller.
     */
    public function logoutSeller(Request $request)
    {
        return $this->logout($request, 'seller');
    }

    /**
     * Mengakhiri session autentikasi.
     */
    private function logout(
        Request $request,
        string $guard
    ) {
        Auth::guard('buyer')->logout();
        Auth::guard('seller')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($guard . '.login');
    }
}
