@extends('layouts.placeholder')

@section('page-title', 'Daftar Buyer')
@section('user-role', 'buyer')
@section('active-nav', 'home')
@section('hide-top', '1')
@section('hide-bottom', '1')
@section('main-class', 'full-main')

@section('content')

<div class="auth-wrap register-wrap">

    <div class="auth-card">

        <div class="auth-intro">

            <div class="brand-mark">
                <svg class="icon" aria-hidden="true">
                    <use href="#i-user-plus"></use>
                </svg>
            </div>

            <h1>Buat Akun Travsure</h1>
            <p>Daftar sekarang dan mulai perjalanan Anda.</p>

        </div>

        <form action="{{ route('buyer.register.store') }}"
              method="POST"
              class="stack">

            @csrf

            {{-- Pesan error validasi --}}
            @if ($errors->any())
                <div style="background:#fef2f2;
                            color:#991b1b;
                            padding:12px;
                            border-radius:10px;
                            font-size:13px;">

                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach

                </div>
            @endif

            {{-- Nama Lengkap --}}
            <label class="field">

                <span>Nama Lengkap</span>

                <div class="field-control">

                    <svg class="icon" aria-hidden="true">
                        <use href="#i-user"></use>
                    </svg>

                    <input
                        type="text"
                        name="nama_lengkap"
                        value="{{ old('nama_lengkap') }}"
                        placeholder="Masukkan nama lengkap"
                        maxlength="150"
                        required
                    >

                </div>

            </label>

            {{-- Email --}}
            <label class="field">

                <span>Email</span>

                <div class="field-control">

                    <svg class="icon" aria-hidden="true">
                        <use href="#i-mail"></use>
                    </svg>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        maxlength="150"
                        required
                    >

                </div>

            </label>

            {{-- Nomor HP --}}
            <label class="field">

                <span>Nomor HP</span>

                <div class="field-control">

                    <svg class="icon" aria-hidden="true">
                        <use href="#i-phone"></use>
                    </svg>

                    <input
                        type="tel"
                        name="nomor_hp"
                        value="{{ old('nomor_hp') }}"
                        placeholder="08xxxxxxxxxx"
                        maxlength="25"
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
                        id="register-pass"
                        name="password"
                        type="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        maxlength="72"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="icon-button"
                        data-toggle-password="#register-pass"
                        aria-label="Tampilkan kata sandi"
                    >
                        <svg class="icon" aria-hidden="true">
                            <use href="#i-eye"></use>
                        </svg>
                    </button>

                </div>

            </label>

            {{-- Persetujuan Syarat dan Ketentuan --}}
            <label class="check-row">

                <input
                    type="checkbox"
                    name="persetujuan_syarat_ketentuan"
                    value="1"
                    @checked(old('persetujuan_syarat_ketentuan'))
                    required
                >

                <span>
                    Saya menyetujui
                    <a href="{{ url('/preview/buyer/terms/index') }}">
                        Syarat &amp; Ketentuan
                    </a>
                    Travsure.
                </span>

            </label>

            {{-- Tombol Daftar --}}
            <button type="submit" class="btn primary block">

                Daftar

                <svg class="icon" aria-hidden="true">
                    <use href="#i-arrow-right"></use>
                </svg>

            </button>

        </form>

        <p class="auth-footer">
            Sudah punya akun?
            <a class="text-link" href="{{ route('buyer.login') }}">
                Masuk
            </a>
        </p>

    </div>

    <div class="safe-labels">

        <span>
            <svg class="icon" aria-hidden="true">
                <use href="#i-shield"></use>
            </svg>
            Aman &amp; Terenkripsi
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
