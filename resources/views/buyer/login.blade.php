@extends('layouts.placeholder')
@section('page-title', 'Masuk Buyer')
@section('user-role', 'buyer')
@section('active-nav', 'home')
@section('hide-top', '1')
@section('hide-bottom', '1')
@section('main-class', 'full-main')

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-intro">
            <div class="brand-mark">
                <svg viewBox="0 0 48 48" fill="none">
                    <path d="M31 7A18 18 0 1 0 27 42" stroke="white" stroke-width="5" stroke-linecap="round"/>
                    <path d="M7 23h13l-5-5m5 5-5 5" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="30" cy="29" r="9" stroke="white" stroke-width="4"/>
                    <path d="m37 36 7 7" stroke="white" stroke-width="4" stroke-linecap="round"/>
                </svg>
            </div>

            <h1>Selamat Datang Kembali</h1>
            <p>Silakan masuk untuk melanjutkan<br>perjalanan Anda.</p>
        </div>

        <form class="auth-form" action="{{ route('buyer.login.authenticate') }}" method="POST" novalidate>
            @csrf

            @if (session('success'))
                <div style="background:#dcfce7;color:#166534;padding:12px;border-radius:10px;font-size:13px;margin-bottom:12px;">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="background:#fef2f2;color:#991b1b;padding:12px;border-radius:10px;font-size:13px;margin-bottom:12px;">
                    @foreach ($errors->all() as $error)
                        <p style="margin:0 0 4px 0;">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <label class="field">
                <span>Email</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true">
                        <use href="#i-mail"></use>
                    </svg>
                    <input
                        id="login-email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
                    >
                </div>
            </label>

            <label class="field">
                <span class="flex-between">
                    Kata Sandi
                    <a href="{{ url('/preview/buyer/help/index') }}" class="text-link">Lupa Password?</a>
                </span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true">
                        <use href="#i-lock"></use>
                    </svg>
                    <input
                        id="login-pass"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="icon-button" data-toggle-password="#login-pass" aria-label="Lihat kata sandi">
                        <svg class="icon" aria-hidden="true">
                            <use href="#i-eye"></use>
                        </svg>
                    </button>
                </div>
            </label>

            <button id="login-submit" class="btn primary block" type="submit" disabled>
                Masuk
                <svg class="icon" aria-hidden="true">
                    <use href="#i-arrow-right"></use>
                </svg>
            </button>
        </form>

        <p class="auth-footer">
            Belum punya akun?
            <a class="text-link" href="{{ route('buyer.register') }}">Daftar</a>
        </p>
    </div>

    <div class="safe-labels">
        <span>
            <svg class="icon" aria-hidden="true">
                <use href="#i-shield"></use>
            </svg>
            Aman & Terenkripsi
        </span>
        <span>
            <svg class="icon" aria-hidden="true">
                <use href="#i-headphones"></use>
            </svg>
            Bantuan 24/7
        </span>
    </div>
</div>
@endsection

@push('page-scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const email = document.getElementById('login-email');
    const pass = document.getElementById('login-pass');
    const button = document.getElementById('login-submit');

    const check = () => {
        button.disabled = !(email.validity.valid && email.value.trim() && pass.value.trim());
    };

    email.addEventListener('input', check);
    pass.addEventListener('input', check);
    check();
});
</script>
@endpush