{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Reschedule Berhasil')
@section('user-role', 'buyer')
@section('active-nav', 'pesanan')

@section('content')
    @php
        $jadwalBaru = $pemesanan->jadwal;
        $formatTanggal = fn ($tanggal) => \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y');
    @endphp

    <div class="status-view">
        <div class="status-icon success">
            <svg class="icon" aria-hidden="true"><use href="#i-check-circle"></use></svg>
        </div>

        <h1>Reschedule Berhasil!</h1>
        <p>Tiket perjalanan Anda telah diperbarui. Silakan tinjau detail terbaru di bawah ini.</p>

        <section class="card">
            <div class="flex-between">
                <x-status-pemesanan :status="$pemesanan->status_pemesanan" />
                <small>Kode Booking {{ $pemesanan->kode_booking }}</small>
            </div>

            <div class="route-box">
                <div class="route-line">
                    <div>
                        <strong>{{ $jadwalBaru->kota_asal }}</strong>
                        <small>Kota Asal</small>
                    </div>
                    <div class="route-middle">
                        <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </div>
                    <div class="text-right">
                        <strong>{{ $jadwalBaru->kota_tujuan }}</strong>
                        <small>Tujuan</small>
                    </div>
                </div>

                <div class="route-meta">
                    <span>
                        <svg class="icon" aria-hidden="true"><use href="#i-calendar"></use></svg>
                        {{ $formatTanggal($jadwalBaru->tanggal_berangkat) }}
                    </span>
                    <span>
                        <svg class="icon" aria-hidden="true"><use href="#i-clock"></use></svg>
                        {{ substr($jadwalBaru->jam_berangkat, 0, 5) }}@if ($jadwalBaru->jam_tiba) &ndash; {{ substr($jadwalBaru->jam_tiba, 0, 5) }}@endif
                    </span>
                    <span>
                        <svg class="icon" aria-hidden="true"><use href="#i-ticket"></use></svg>
                        Kursi {{ $pemesanan->kursi->nomor_kursi }}
                    </span>
                </div>

                <div class="route-bottom">
                    <span>{{ $jadwalBaru->armada?->nama_kendaraan ?? 'Armada Travel' }}</span>
                    <strong>Rp {{ number_format((float) $pemesanan->total_harga, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="bill">
                <span>Nama Penumpang</span>
                <b>{{ $pemesanan->penumpang->nama_penumpang }}</b>
            </div>
            <div class="bill">
                <span>Harga Tiket Baru</span>
                <b>Rp {{ number_format((float) $jadwalBaru->harga_tiket, 0, ',', '.') }}</b>
            </div>
            <div class="bill">
                <span>Biaya Reschedule</span>
                <b>Rp {{ number_format((float) $reschedule->biaya_tambahan, 0, ',', '.') }}</b>
            </div>
            <div class="bill">
                <span>Alasan Reschedule</span>
                <b>{{ $reschedule->alasan }}</b>
            </div>
        </section>

        <a class="btn primary block" href="{{ route('buyer.bookings.index') }}">Kembali ke Pesanan Saya</a>
        <a class="btn outline block" href="{{ route('buyer.dashboard') }}">Kembali ke Beranda</a>

        <p class="muted">
            Butuh bantuan? <a href="{{ route('buyer.faq') }}" class="text-link">Pusat Bantuan</a>
        </p>
    </div>
@endsection
