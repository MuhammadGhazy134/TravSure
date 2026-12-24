{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Reschedule Trip')
@section('user-role', 'buyer')
@section('active-nav', 'pesanan')

@section('content')
    <div class="section-heading">
        <h1>Reschedule Trip</h1>
        <p>Pilih tiket aktif dari halaman Pesanan Saya untuk mengajukan perubahan jadwal.</p>
    </div>

    <section class="card">
        <h3>Pilih Tiket yang Ingin Di-reschedule</h3>
        <p class="muted">Buka Pesanan Saya, lalu tekan tombol Reschedule pada tiket aktif yang ingin diubah jadwalnya.</p>
        <a href="{{ route('buyer.bookings.index') }}" class="btn primary block">Buka Pesanan Saya</a>
    </section>
@endsection
