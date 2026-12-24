@extends('layouts.placeholder', [
    'namaBuyer' => $namaBuyer ?? null
])

@section('page-title', 'Beranda Buyer')
@section('user-role', 'buyer')
@section('active-nav', 'home')

@section('content')

{{-- Hero Dashboard --}}
<section class="home-hero">

    <p>
        {{ $sapaan ?? 'Selamat datang' }},
        {{ $namaBuyer ?? 'Travelers' }}!
    </p>

    <h1>Halo, Mau kemana hari ini?</h1>

</section>

{{-- Form Pencarian Travel --}}
<div class="home-search">

    <section class="card search-panel">

        <div class="section-label">

            <h2>Cari Travel</h2>

            <span class="pill soft">
                Sekali Jalan
            </span>

        </div>

        <form
            action="{{ route('buyer.travel.index') }}"
            method="GET"
            class="stack"
        >

            {{-- Kota Asal --}}
            <label class="field">

                <span>Kota Asal</span>

                <div class="field-control">

                    <svg class="icon" aria-hidden="true">
                        <use href="#i-map-pin"></use>
                    </svg>

                    <input
                        type="text"
                        name="asal"
                        list="daftar-kota-asal"
                        placeholder="Pilih kota asal"
                        maxlength="100"
                        required
                    >

                    <datalist id="daftar-kota-asal">

                        @foreach (($kotaAsal ?? []) as $kota)
                            <option value="{{ $kota }}">
                        @endforeach

                    </datalist>

                </div>

            </label>

            {{-- Kota Tujuan --}}
            <label class="field">

                <span>Kota Tujuan</span>

                <div class="field-control">

                    <svg class="icon" aria-hidden="true">
                        <use href="#i-map-pin"></use>
                    </svg>

                    <input
                        type="text"
                        name="tujuan"
                        list="daftar-kota-tujuan"
                        placeholder="Pilih kota tujuan"
                        maxlength="100"
                        required
                    >

                    <datalist id="daftar-kota-tujuan">

                        @foreach (($kotaTujuan ?? []) as $kota)
                            <option value="{{ $kota }}">
                        @endforeach

                    </datalist>

                </div>

            </label>

            {{-- Tanggal Keberangkatan --}}
            <label class="field">

                <span>Tanggal Keberangkatan</span>

                <div class="field-control">

                    <svg class="icon" aria-hidden="true">
                        <use href="#i-calendar"></use>
                    </svg>

                    <input
                        type="date"
                        name="tanggal"
                        min="{{ now('Asia/Jakarta')->toDateString() }}"
                        required
                    >

                </div>

            </label>

            {{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
            <label class="field">
                <span>Tanggal Pulang (opsional)</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-calendar"></use></svg>
                    <input
                        type="date"
                        name="tanggal_pulang"
                        min="{{ now('Asia/Jakarta')->toDateString() }}"
                    >
                </div>
            </label>

            <label class="field">
                <span>Jumlah Penumpang</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-user"></use></svg>
                    <input
                        type="number"
                        name="jumlah_penumpang"
                        min="1"
                        max="10"
                        value="1"
                        required
                    >
                </div>
            </label>

            <button
                type="submit"
                class="btn primary block"
            >

                Cari Perjalanan

                <svg class="icon" aria-hidden="true">
                    <use href="#i-arrow-right"></use>
                </svg>

            </button>

        </form>

    </section>

</div>

{{-- Layanan Kami --}}
<section class="section">

    <div class="section-label">
        <h2>Layanan Kami</h2>
    </div>

    <div class="service-grid">

        <a
            class="service-tile"
            href="{{ route('buyer.travel.index') }}"
        >

            <span class="service-icon">

                <svg class="icon" aria-hidden="true">
                    <use href="#i-bus"></use>
                </svg>

            </span>

            <strong>Travel PP</strong>

        </a>

        <a
            class="service-tile"
            href="{{ route('buyer.bookings.index') }}"
        >

            <span class="service-icon">

                <svg class="icon" aria-hidden="true">
                    <use href="#i-ticket"></use>
                </svg>

            </span>

            <strong>Pesanan Saya</strong>

        </a>

    </div>

</section>

{{-- Promo --}}
<section class="section">

    <div class="section-label">
        <h2>Promo Spesial</h2>
    </div>

    <div class="promo">

        <span class="promo-tag">
            TRAVSURE
        </span>

        <h3>Jelajahi Destinasi Impianmu</h3>

        <p>Nantikan penawaran perjalanan berikutnya.</p>

        <div class="promo-orbit"></div>

    </div>

</section>

{{-- Rute Terpopuler --}}
<section class="section">

    <div class="section-label">
        <h2>Rute Terpopuler</h2>
    </div>

    @forelse (($rutePopuler ?? []) as $rute)

        <section class="card">

            <div class="flex-between">

                <b>
                    {{ $rute->kota_asal }}
                    &rarr;
                    {{ $rute->kota_tujuan }}
                </b>

                <span class="pill soft">

                    {{ $rute->jumlah_pesanan > 0
                        ? 'Populer'
                        : 'Tersedia' }}

                </span>

            </div>

            <p class="muted">

                {{ $rute->jumlah_jadwal }}
                jadwal perjalanan tersedia.

            </p>

            <a
                class="btn outline small"
                href="{{ route('buyer.travel.index', [
                    'asal' => $rute->kota_asal,
                    'tujuan' => $rute->kota_tujuan
                ]) }}"
            >

                Cari Jadwal

            </a>

        </section>

    @empty

        <section class="card">

            <p class="muted">
                Belum ada rute perjalanan yang tersedia.
            </p>

        </section>

    @endforelse

</section>

{{-- Logout --}}
@auth('buyer')

    <section class="section">

        <form
            action="{{ route('buyer.logout') }}"
            method="POST"
        >

            @csrf

            <button
                type="submit"
                class="btn outline block"
            >
                Keluar dari Akun
            </button>

        </form>

    </section>

@endauth

@endsection
