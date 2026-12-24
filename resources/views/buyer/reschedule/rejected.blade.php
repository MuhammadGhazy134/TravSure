{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Reschedule Ditolak')
@section('user-role', 'buyer')
@section('active-nav', 'pesanan')

@section('content')
    @php
        $jadwalLama = $pemesanan->jadwal;
        $formatTanggal = fn ($tanggal) => \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y');
    @endphp

    <div class="status-view">
        <div class="status-icon error">
            <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"></use></svg>
        </div>

        <h1>Reschedule Ditolak</h1>
        <p>Maaf, permintaan pengaturan ulang jadwal perjalanan Anda saat ini tidak dapat kami proses.</p>

        <section class="card">
            <h3>Alasan Penolakan</h3>
            <p>{{ $reschedule->alasan_penolakan }}</p>

            <div class="bill">
                <span>ID Pesanan</span>
                <b>{{ $pemesanan->kode_booking }}</b>
            </div>
            <div class="bill">
                <span>Rute Perjalanan</span>
                <b>{{ $jadwalLama->kota_asal }} &rarr; {{ $jadwalLama->kota_tujuan }}</b>
            </div>
            <div class="bill">
                <span>Jadwal Awal</span>
                <b>{{ $formatTanggal($jadwalLama->tanggal_berangkat) }}, {{ substr($jadwalLama->jam_berangkat, 0, 5) }}</b>
            </div>
            <div class="bill">
                <span>Jadwal yang Diajukan</span>
                <b>{{ $formatTanggal($reschedule->tanggal_baru) }}, {{ substr($reschedule->jam_baru, 0, 5) }}</b>
            </div>
        </section>

        <a class="btn primary block" href="{{ route('buyer.faq') }}">Hubungi Customer Service</a>
        <a class="btn outline block" href="{{ route('buyer.bookings.index') }}">Kembali ke Pesanan</a>

        <p class="muted">
            Butuh bantuan lain? <a href="{{ route('buyer.faq') }}" class="text-link">Pusat Bantuan TravSure</a>
        </p>
    </div>
@endsection
