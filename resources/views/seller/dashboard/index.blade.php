@extends('layouts.placeholder')

@section('page-title', 'Dashboard Seller')
@section('user-role', 'seller')
@section('active-nav', 'dashboard')

@section('content')

{{-- Header Dashboard --}}
<div class="section-heading">

    <h1>Dashboard Seller</h1>

    <p>
        Selamat datang,
        {{ $seller->nama_seller ?? 'Seller' }}!
    </p>

    <p>
        Ringkasan aktivitas operasional travel Anda.
    </p>

</div>


{{-- Statistik Operasional --}}
<div class="metrics">

    {{-- Booking Hari Ini --}}
    <div>

        <span>Booking Hari Ini</span>

        <strong>
            {{ number_format($bookingHariIni ?? 0, 0, ',', '.') }}
        </strong>

        <small>
            Pemesanan hari ini
        </small>

    </div>

    {{-- Total Pesanan --}}
    <div>

        <span>Total Pesanan</span>

        <strong>
            {{ number_format($totalPesanan ?? 0, 0, ',', '.') }}
        </strong>

        <small>
            +{{ $pesananBulanIni ?? 0 }} bulan ini
        </small>

    </div>

    {{-- Driver Aktif --}}
    <div>

        <span>Driver Aktif</span>

        <strong>
            {{ $driverAktif ?? 0 }}
        </strong>

        <small>
            Driver tersedia
        </small>

    </div>

    {{-- Trip Aktif --}}
    <div>

        <span>Trip Aktif</span>

        <strong>
            {{ $tripAktif ?? 0 }}
        </strong>

        <small>
            Sedang berlangsung
        </small>

    </div>

    {{-- Jadwal Aktif --}}
    <div>

        <span>Jadwal Aktif</span>

        <strong>
            {{ $jadwalAktif ?? 0 }}
        </strong>

        <small>
            Siap berangkat
        </small>

    </div>

    {{-- Rata-rata Ulasan --}}
    <div>

        <span>Rata-rata Ulasan</span>

        <strong>
            {{ isset($rataRataUlasan)
                ? number_format($rataRataUlasan, 1, '.', '')
                : '-' }}
        </strong>

        <small>
            {{ isset($rataRataUlasan)
                ? 'Rating pelanggan'
                : 'Belum ada ulasan' }}
        </small>

    </div>

</div>

{{-- Aksi Cepat --}}
<section class="section">

    <div class="section-label">

        <h2>Aksi Cepat</h2>

    </div>

    <div class="service-grid seller-actions">

        {{-- Pengelolaan Pesanan --}}
        {{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
        <a
            class="service-tile"
            href="{{ route('seller.orders.index') }}"
        >

            <svg class="icon" aria-hidden="true">
                <use href="#i-ticket"></use>
            </svg>

            <b>Pesanan</b>

        </a>

        {{-- Pengelolaan Jadwal --}}
        <a
            class="service-tile"
            href="{{ url('/preview/seller/schedules/index') }}"
        >

            <svg class="icon" aria-hidden="true">
                <use href="#i-calendar"></use>
            </svg>

            <b>Jadwal</b>

        </a>

        {{-- Pengelolaan Driver --}}
        <a
            class="service-tile"
            href="{{ url('/preview/seller/drivers/index') }}"
        >

            <svg class="icon" aria-hidden="true">
                <use href="#i-truck"></use>
            </svg>

            <b>Driver</b>

        </a>

        {{-- Pengelolaan Testimoni --}}
        <a
            class="service-tile"
            href="{{ url('/preview/seller/reviews/index') }}"
        >

            <svg class="icon" aria-hidden="true">
                <use href="#i-star"></use>
            </svg>

            <b>Testimoni</b>

        </a>

    </div>

</section>

{{-- Pesanan Terbaru --}}
<section class="section">

    <div class="section-label">

        <h2>Pesanan Terbaru</h2>

    </div>

    @forelse (($pesananTerbaru ?? []) as $pesanan)

        @php

            $status = strtolower(
                $pesanan->status_pemesanan
            );

            $statusClass = match ($status) {

                'dikonfirmasi',
                'confirmed',
                'selesai' => 'success',

                'pending',
                'menunggu' => 'warning',

                default => 'soft',
            };

        @endphp

        {{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
        <a
            class="list-item"
            href="{{ route('seller.orders.show', $pesanan->id_pemesanan) }}"
        >

            <span class="item-icon">

                <svg class="icon" aria-hidden="true">
                    <use href="#i-ticket"></use>
                </svg>

            </span>

            <span class="item-main">

                <b>
                    {{ $pesanan->kode_booking }}
                    &middot;
                    {{ $pesanan->nama_lengkap }}
                </b>

                <small>
                    {{ $pesanan->kota_asal }}
                    &rarr;
                    {{ $pesanan->kota_tujuan }}
                    &middot;
                    {{ substr($pesanan->jam_berangkat, 0, 5) }}
                </small>

            </span>

            <span class="item-right">

                <span class="pill {{ $statusClass }}">

                    {{ ucfirst(str_replace(
                        '_',
                        ' ',
                        $pesanan->status_pemesanan
                    )) }}

                </span>

            </span>

        </a>

    @empty

        <section class="card">

            <p class="muted">
                Belum ada pesanan travel.
            </p>

        </section>

    @endforelse

</section>

{{-- Notifikasi Operasional --}}
<section class="section">

    <div class="section-label">

        <h2>Notifikasi Operasional</h2>

    </div>

    @forelse (($notifikasiOperasional ?? []) as $notifikasi)

        <a
            class="list-item"
            href="{{ url('/preview/seller/notifications/index') }}"
        >

            <span class="item-icon">

                <svg class="icon" aria-hidden="true">
                    <use href="#i-bell"></use>
                </svg>

            </span>

            <span class="item-main">

                <b>
                    {{ $notifikasi->judul }}
                </b>

                <small>
                    {{ $notifikasi->isi_pesan }}
                </small>

            </span>

            <svg class="icon" aria-hidden="true">
                <use href="#i-chevron-right"></use>
            </svg>

        </a>

    @empty

        <section class="card">

            <p class="muted">
                Belum ada notifikasi operasional.
            </p>

        </section>

    @endforelse

</section>

{{-- Logout Seller --}}
@auth('seller')

    <section class="section">

        <form
            action="{{ route('seller.logout') }}"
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