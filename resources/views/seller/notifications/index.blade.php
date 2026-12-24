{{-- Pakai template utama, isi role "seller" biar sidebar yang muncul sidebar seller --}}
@extends('layouts.placeholder')
@section('page-title', 'Notifikasi Seller')
@section('user-role', 'seller')
@section('active-nav', 'notifikasi')

@section('content')
<div class="section-heading">
    <h1>Pusat Notifikasi</h1>
    <p>Pantau pembaruan operasional dan status armada secara real-time.</p>
</div>

{{-- Tidak ada tab filter, karena di Robustness Diagram "Melihat Notifikasi Seller"
     cuma 1 alur: buka halaman -> ambil semua notifikasi -> tampilkan --}}
@forelse ($notifikasi as $item)
    <div class="notif-card">
        <span class="notif-icon {{ $item->kategori['warna'] }}">
            <svg class="icon" aria-hidden="true"><use href="#{{ $item->kategori['icon'] }}"></use></svg>
        </span>
        <div class="notif-body">
            <span class="badge">{{ $item->kategori['label'] }}</span>
            <b>{{ $item->judul }}</b>
            <p>{{ $item->isi_pesan }}</p>
        </div>
    </div>
@empty
    {{-- Tampil kalau seller ini belum punya notifikasi sama sekali --}}
    <p>Belum ada notifikasi.</p>
@endforelse

{{--
    Kartu "Status Hari Ini" sesuai prototype Figma "Pusat Notifikasi":
    ringkasan jumlah notifikasi dan jumlah booking baru.
--}}
@if ($ringkasan && $ringkasan['total'] > 0)
    <section class="card">
        <h3>Status Hari Ini</h3>
        <div class="button-row">
            <div>
                <b style="font-size: 1.5rem;">{{ $ringkasan['total'] }}</b>
                <p>Notifikasi Baru</p>
            </div>
            <div>
                <b style="font-size: 1.5rem;">{{ $ringkasan['booking'] }}</b>
                <p>Bookings</p>
            </div>
        </div>
    </section>
@endif
@endsection