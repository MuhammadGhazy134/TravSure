@extends('layouts.placeholder')
@section('page-title', 'Profil Saya')
@section('user-role', 'buyer')
@section('active-nav', 'profil')
@section('content')
<div class="profile-banner"><div class="avatar xl">ZM</div><h1>Zayn Malik</h1><p>Member Travsure</p></div><section class="card "><div class="profile-stats"><span><b>12</b><small>Perjalanan</small></span><span><b>4.8</b><small>Rating</small></span><span><b>2026</b><small>Bergabung</small></span></div></section><section class="section"><div class="section-label"><h2>Akun Saya</h2></div><a class="list-item " href="{{ url('/preview/buyer/profile/edit') }}"><span class="item-icon"><svg class="icon " aria-hidden="true"><use href="#i-user"></use></svg></span><span class="item-main"><b>Edit Profil</b><small>Perbarui data pribadi</small></span><svg class="icon " aria-hidden="true"><use href="#i-chevron-right"></use></svg></a><a class="list-item " href="{{ url('/preview/buyer/booking/my-bookings') }}"><span class="item-icon"><svg class="icon " aria-hidden="true"><use href="#i-ticket"></use></svg></span><span class="item-main"><b>Pesanan Saya</b><small>Lihat riwayat perjalanan</small></span><svg class="icon " aria-hidden="true"><use href="#i-chevron-right"></use></svg></a><a class="list-item " href="{{ url('/preview/buyer/reviews/index') }}"><span class="item-icon"><svg class="icon " aria-hidden="true"><use href="#i-star"></use></svg></span><span class="item-main"><b>Review & Testimoni</b><small>Ulasan perjalanan</small></span><svg class="icon " aria-hidden="true"><use href="#i-chevron-right"></use></svg></a><a class="list-item " href="{{ url('/preview/buyer/help/index') }}"><span class="item-icon"><svg class="icon " aria-hidden="true"><use href="#i-headphones"></use></svg></span><span class="item-main"><b>Pusat Bantuan</b><small>FAQ dan customer service</small></span><svg class="icon " aria-hidden="true"><use href="#i-chevron-right"></use></svg></a><a class="list-item " href="{{ url('/preview/buyer/terms/index') }}"><span class="item-icon"><svg class="icon " aria-hidden="true"><use href="#i-file-text"></use></svg></span><span class="item-main"><b>Syarat & Ketentuan</b><small>Ketentuan layanan Travsure</small></span><svg class="icon " aria-hidden="true"><use href="#i-chevron-right"></use></svg></a></section>
{{-- Integrasi fungsi Logout
     Muhammad Rifqi Ahnaf Novanto
     NRP: 5026241118
--}}

@auth('buyer')
    <form action="{{ route('buyer.logout') }}" method="POST">
        @csrf

        <button type="submit" class="btn outline block logout">
            Keluar Akun
        </button>
    </form>
@endauth
@endsection
