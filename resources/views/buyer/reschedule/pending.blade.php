@extends('layouts.placeholder')

@section('page-title', 'Menunggu Reschedule')
@section('user-role', 'buyer')
@section('active-nav', 'home')
@section('hide-top', '1')
@section('hide-bottom', '1')
@section('main-class', 'full-main')

@section('content')
    <div class="status-view waiting-view">
        <div class="status-icon waiting">
            <svg class="icon" aria-hidden="true"><use href="#i-clock"></use></svg>
        </div>
        <h1>Meninjau Reschedule</h1>
        <p>Permintaan pengubahan jadwal perjalanan sedang diproses.</p>
        <a class="btn white block" href="{{ route('buyer.bookings.index') }}">Kembali ke Pesanan Saya</a>
        <a class="btn outline-light block" href="{{ route('buyer.dashboard') }}">Kembali ke Beranda</a>
    </div>
@endsection
