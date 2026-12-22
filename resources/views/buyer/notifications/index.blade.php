{{-- Pakai template utama, isi role "buyer" biar sidebar yang muncul sidebar buyer --}}
@extends('layouts.placeholder')
@section('page-title', 'Notifikasi')
@section('user-role', 'buyer')
@section('active-nav', 'notifikasi')

@section('content')
<div class="section-heading"><h1>Notifikasi</h1></div>

{{-- Tab filter: tiap link klik request ulang ke NotificationController@buyerIndex
     dengan query ?filter=semua / transaksi / perjalanan --}}
<div class="tabs" data-tabs>
    <a class="tab {{ ($filter ?? 'semua') === 'semua' ? 'active' : '' }}"
       href="{{ route('buyer.notifications', ['filter' => 'semua']) }}">Semua</a>
    <a class="tab {{ ($filter ?? '') === 'transaksi' ? 'active' : '' }}"
       href="{{ route('buyer.notifications', ['filter' => 'transaksi']) }}">Transaksi</a>
    <a class="tab {{ ($filter ?? '') === 'perjalanan' ? 'active' : '' }}"
       href="{{ route('buyer.notifications', ['filter' => 'perjalanan']) }}">Perjalanan</a>
</div>

{{-- $notifikasi dikirim dari controller (compact('notifikasi', 'filter')),
     isinya data notifikasi punya buyer yang lagi login saja --}}
@forelse ($notifikasi as $item)
    <div class="notif-card">
        <span class="notif-icon">
            <svg class="icon" aria-hidden="true"><use href="#i-bell"></use></svg>
        </span>
        <div class="notif-body">
            <b>{{ $item->judul }}</b>
            <p>{{ $item->isi_pesan }}</p>
            @if ($item->estimasi_kedatangan)
                <small>Estimasi: {{ $item->estimasi_kedatangan }}</small>
            @endif
        </div>
    </div>
@empty
    {{-- Tampil kalau buyer ini belum punya notifikasi sama sekali --}}
    <p>Belum ada notifikasi.</p>
@endforelse
@endsection