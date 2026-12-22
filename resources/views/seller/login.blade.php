
@extends('layouts.placeholder')

@section('page-title', 'Login Seller')
@section('user-role', 'seller')
@section('active-nav', 'home')
@section('hide-top', '1')
@section('hide-bottom', '1')
@section('main-class', 'full-main')

@section('content')

<div class="auth-wrap">

    <div class="seller-brand">

        <div class="brand-mark">
            <svg class="icon" aria-hidden="true">
                <use href="#i-briefcase"></use>
            </svg>
        </div>

        <h1>Travsure</h1>
        <p>Seller Portal</p>

    </div>

    <div class="auth-card">

        <div class="auth-intro">

            <h1>Selamat Datang Kembali</h1>

            <p>
                Masuk ke akun Seller untuk mengelola
                layanan travel Anda.
            </p>

        </div>

        <form
            action="{{ route('seller.login.authenticate') }}"
            method="POST"
            class="stack"
        >

            @csrf

            {{-- Pesan kesalahan --}}
            @if ($errors->any())

                <div style="
                    background:#fef2f2;
                    color:#991b1b;
                    padding:12px;
                    border-radius:10px;
                    font-size:13px;
                ">

                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach

                </div>

            @endif

            {{-- Email Seller --}}
            <label class="field">

                <span>Email Seller</span>

                <div class="field-control">

                    <svg class="icon" aria-hidden="true">
                        <use href="#i-mail"></use>
                    </svg>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="seller@email.com"
                        autocomplete="email"
                        maxlength="150"
                        required
                    >

                </div>

            </label>

            {{-- Kata Sandi --}}
            <label class="field">

                <span>Kata Sandi</span>

                <div class="field-control">

                    <svg class="icon" aria-hidden="true">
                        <use href="#i-lock"></use>
                    </svg>

                    <input
                        id="seller-password"
                        type="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="icon-button"
                        data-toggle-password="#seller-password"
                        aria-label="Tampilkan kata sandi"
                    >
                        <svg class="icon" aria-hidden="true">
                            <use href="#i-eye"></use>
                        </svg>
                    </button>

                </div>

            </label>

            {{-- Tombol Masuk --}}
            <button
                type="submit"
                class="btn primary block"
            >

                Masuk Sebagai Seller

                <svg class="icon" aria-hidden="true">
                    <use href="#i-arrow-right"></use>
                </svg>

            </button>

        </form>

        <p class="auth-footer">

            <a
                class="text-link"
                href="{{ url('/preview/seller/reset-password') }}"
            >
                Lupa Password?
            </a>

        </p>

    </div>

</div>

@endsection