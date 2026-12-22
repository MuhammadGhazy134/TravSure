{{-- Pakai template utama, isi role "seller" biar sidebar yang muncul sidebar seller --}}
@extends('layouts.placeholder')
@section('page-title', 'Notifikasi Seller')
@section('user-role', 'seller')
@section('active-nav', 'notifikasi')

@section('content')
<div class="section-heading">
    <h1>Notifikasi Seller</h1>
    <p>Informasi terbaru dari operasional travel.</p>
</div>

{{-- Tidak ada tab filter, karena di Robustness Diagram "Melihat Notifikasi Seller"
     cuma 1 alur: buka halaman -> ambil semua notifikasi -> tampilkan --}}
{{-- $notifikasi dikirim dari controller (compact('notifikasi')),
     isinya data notifikasi punya seller yang lagi login saja --}}
@forelse ($notifikasi as $item)
    <div class="notif-card">
        <span class="notif-icon">
            <svg class="icon" aria-hidden="true"><use href="#i-bell"></use></svg>
        </span>
        <div class="notif-body">
            <b>{{ $item->judul }}</b>
            <p>{{ $item->isi_pesan }}</p>
        </div>
    </div>
@empty
    {{-- Tampil kalau seller ini belum punya notifikasi sama sekali --}}
    <p>Belum ada notifikasi.</p>
@endforelse
@endsection