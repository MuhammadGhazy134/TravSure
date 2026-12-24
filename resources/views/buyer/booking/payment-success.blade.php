{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Detail Tiket')
@section('user-role', 'buyer')
@section('active-nav', 'pesanan')

@section('content')
    @php
        $status = $pemesanan->status_pemesanan;

        $kelasIkon = match ($status) {
            \App\Models\PemesananTravel::STATUS_PENDING => 'waiting',
            \App\Models\PemesananTravel::STATUS_DIBATALKAN => 'error',
            default => 'success',
        };

        $totalPembayaran = (float) ($pemesanan->pembayaran->total_pembayaran ?? $pemesanan->total_harga + \App\Models\Pembayaran::BIAYA_LAYANAN);
    @endphp

    <div class="status-view">
        <div class="status-icon {{ $kelasIkon }}">
            <svg class="icon" aria-hidden="true">
                <use href="{{ $status === \App\Models\PemesananTravel::STATUS_PENDING ? '#i-clock' : ($status === \App\Models\PemesananTravel::STATUS_DIBATALKAN ? '#i-alert-circle' : '#i-check-circle') }}"></use>
            </svg>
        </div>

        <h1>{{ $status === \App\Models\PemesananTravel::STATUS_PENDING ? 'Menunggu Pembayaran' : 'Tiket Perjalanan' }}</h1>
        <p>
            @if ($status === \App\Models\PemesananTravel::STATUS_PENDING)
                Selesaikan pembayaran agar tiket perjalanan Anda diterbitkan.
            @else
                Berikut detail tiket perjalanan Anda.
            @endif
        </p>

        <section class="card">
            <div class="flex-between">
                <small>Kode Booking</small>
                <x-status-pemesanan :status="$status" />
            </div>
            <h2>{{ $pemesanan->kode_booking }}</h2>

            <div class="route-box">
                <div class="route-line">
                    <div>
                        <strong>{{ $pemesanan->jadwal->kota_asal }}</strong>
                        <small>Kota Asal</small>
                    </div>
                    <div class="route-middle">
                        <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </div>
                    <div class="text-right">
                        <strong>{{ $pemesanan->jadwal->kota_tujuan }}</strong>
                        <small>Tujuan</small>
                    </div>
                </div>

                <div class="route-meta">
                    <span>
                        <svg class="icon" aria-hidden="true"><use href="#i-calendar"></use></svg>
                        {{ $pemesanan->jadwal->tanggal_berangkat->locale('id')->translatedFormat('l, d F Y') }}
                    </span>
                    <span>
                        <svg class="icon" aria-hidden="true"><use href="#i-clock"></use></svg>
                        {{ substr($pemesanan->jadwal->jam_berangkat, 0, 5) }}
                        – {{ $pemesanan->jadwal->jam_tiba ? substr($pemesanan->jadwal->jam_tiba, 0, 5) : '—' }}
                    </span>
                </div>

                <div class="route-bottom">
                    <span>Armada</span>
                    <strong>{{ $pemesanan->jadwal->armada->nama_kendaraan }}</strong>
                </div>
            </div>

            <div class="bill">
                <span>Penumpang</span>
                <b>{{ $pemesanan->penumpang->nama_penumpang }}</b>
            </div>
            <div class="bill">
                <span>Nomor Kursi</span>
                <b>{{ $pemesanan->kursi->nomor_kursi }}</b>
            </div>
            <div class="bill">
                <span>Titik Jemput</span>
                <b>{{ $pemesanan->titik_jemput }}</b>
            </div>
            <div class="bill">
                <span>Titik Antar</span>
                <b>{{ $pemesanan->titik_antar }}</b>
            </div>
            <hr>
            <div class="bill total">
                <span>Total Pembayaran</span>
                <b>Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</b>
            </div>
        </section>

        @if ($status === \App\Models\PemesananTravel::STATUS_PENDING)
            <a href="{{ route('buyer.booking.payment', $pemesanan) }}" class="btn primary">
                Selesaikan Pembayaran
                <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
            </a>
        @endif

        @if (in_array($status, [
            \App\Models\PemesananTravel::STATUS_PENDING,
            \App\Models\PemesananTravel::STATUS_DIKONFIRMASI,
        ], true))
            <a href="{{ route('buyer.tracking.show', $pemesanan) }}" class="btn primary">
                <svg class="icon" aria-hidden="true"><use href="#i-map-pin"></use></svg>
                Pantau Driver
            </a>
        @endif

        <a href="{{ route('buyer.bookings.index') }}" class="btn outline">Lihat Semua Pesanan</a>
        <a href="{{ url('/') }}" class="btn outline">Kembali ke Beranda</a>
    </div>
@endsection
