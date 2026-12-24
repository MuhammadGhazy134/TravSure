@extends('layouts.placeholder')
@section('page-title', 'Cara Pemesanan Travel')
@section('user-role', 'buyer')
@section('active-nav', 'profil')
@section('content')
<div class="section-heading "><h1>Cara Pemesanan Travel</h1><p>Ikuti panduan langkah demi langkah berikut untuk memesan tiket perjalanan Anda dengan mudah dan aman di platform Travsure.</p></div>
<section class="card "><div class="navy-card"><h3>Pesan Cepat</h3><p>Rata-rata waktu pemesanan hanya membutuhkan beberapa menit saja.</p></div><div class="guide-art"><svg class="icon " aria-hidden="true"><use href="#i-map-pin"></use></svg> <span>Terintegrasi dengan sistem rute cerdas kami.</span></div></section>

{{--
    $panduan dikirim dari ProsesPermintaanPembukaanCaraPemesanan (kategori
    'pemesanan' di tabel faq). langkah_langkah disimpan satu langkah per
    baris, dipecah di sini jadi daftar bernomor.
--}}
<div class="steps">
    @forelse ($panduan as $item)
        @foreach (preg_split('/\r\n|\r|\n/', $item->langkah_langkah ?? '') as $index => $langkah)
            @continue(trim($langkah) === '')
            <div class="step">
                <div class="step-num">{{ $index + 1 }}</div>
                <div><b>Langkah {{ $index + 1 }}</b><p>{{ $langkah }}</p></div>
            </div>
        @endforeach
    @empty
        <p>Panduan cara pemesanan belum tersedia.</p>
    @endforelse
</div>

<div class="notice success"><svg class="icon " aria-hidden="true"><use href="#i-info"></use></svg><span>Pesanan Dikonfirmasi: tiket elektronik tersedia melalui menu Pesanan Saya.</span></div>
<section class="section"><div class="section-label"><h2>Masih butuh bantuan?</h2></div><a class="btn primary block" href="{{ route('buyer.faq') }}" >Hubungi Customer Service</a><a class="btn outline block" href="{{ route('buyer.faq') }}" >Kembali ke Pusat Bantuan</a></section>
@endsection