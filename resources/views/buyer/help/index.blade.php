@extends('layouts.placeholder')

@section('page-title', 'Pusat Bantuan')
@section('user-role', 'buyer')
@section('active-nav', 'profil')

@section('content')

{{--
    $pusatBantuan dikirim dari FaqController@help (PusatBantuan::all()).
    Di sini kita cari baris yang jenis_saluran-nya cocok dengan WhatsApp/Email/Telepon,
    lalu ambil detail_kontak-nya. Dicocokkan pakai str_contains (tidak case sensitive)
    supaya tetap jalan walau penulisan di database agak beda (misal "Whatsapp" vs "WhatsApp").
    Kalau datanya belum ada di database, dikasih nilai default biar halaman tidak error.
--}}
@php
    $pusatBantuan = $pusatBantuan ?? collect();

    $cariKontak = fn (string $kata) => $pusatBantuan
        ->first(fn ($item) => str_contains(strtolower($item->jenis_saluran), $kata));

    $kontakWhatsapp = $cariKontak('whatsapp');
    $kontakEmail = $cariKontak('email');
    $kontakTelepon = $cariKontak('telepon');

    $whatsappNumber = $kontakWhatsapp->detail_kontak ?? '628212345678';
    $emailAddress = $kontakEmail->detail_kontak ?? 'raplekpaizal@gmail.com';
    $phoneNumber = $kontakTelepon->detail_kontak ?? '08212345678';
    $operatingHours = $kontakWhatsapp->jam_operasional
        ?? $pusatBantuan->first()->jam_operasional
        ?? 'Setiap hari · 08.00–22.00 WIB';
@endphp

<style>
    .support-action {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 48px;
        box-sizing: border-box;
        text-align: center;
        text-decoration: none;
        margin-top: 14px;
    }

    .support-contacts .card {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    .support-contacts .support-action {
        align-self: stretch;
        margin-top: auto;
    }

    .support-contacts {
        align-items: stretch;
    }
</style>

<div class="section-heading">
    <h1>Ada yang bisa kami bantu?</h1>
    <p>Pilih saluran bantuan untuk menyelesaikan kendala perjalanan Anda.</p>
</div>

{{-- Sesuai Robustness Diagram "Menghubungi Customer Service" (Gambar 34):
     klik saluran WhatsApp -> ambil detail kontak dari DB -> buka aplikasi eksternal --}}
<section class="section">
    <div class="section-label">
        <h2>Cara Menghubungi Kami</h2>
    </div>

    <section class="card">
        <div class="support-head green">
            <svg class="icon" aria-hidden="true">
                <use href="#i-message-circle"></use>
            </svg>
            <div>
                <h3>Chat via WhatsApp</h3>
                <p>Respon cepat dalam hitungan menit.</p>
            </div>
        </div>

        <a class="btn primary block support-action"
           href="https://wa.me/{{ $whatsappNumber }}"
           target="_blank"
           rel="noopener">
            Mulai Chat Sekarang
        </a>
    </section>

    <section class="card">
        <div class="support-head blue">
            <svg class="icon" aria-hidden="true">
                <use href="#i-clock"></use>
            </svg>
            <div>
                <h3>Jam Operasional</h3>
                <p>{{ $operatingHours }}</p>
            </div>
        </div>
    </section>
</section>

{{-- Saluran Email dan Telepon, sama-sama ambil detail_kontak dari tabel pusat_bantuan --}}
<div class="support-contacts">

    <section class="card">
        <div class="item-icon">
            <svg class="icon" aria-hidden="true">
                <use href="#i-mail"></use>
            </svg>
        </div>

        <b>Email Support</b>
        <small>Hubungi kami melalui email.</small>

        <a class="btn primary block support-action"
           href="mailto:{{ $emailAddress }}">
            Kirim Email
        </a>
    </section>

    <section class="card">
        <div class="item-icon">
            <svg class="icon" aria-hidden="true">
                <use href="#i-phone"></use>
            </svg>
        </div>

        <b>Telepon</b>
        <small>Hubungi customer service secara langsung.</small>

        <a class="btn primary block support-action"
           href="tel:{{ $phoneNumber }}">
            Hubungi Sekarang
        </a>
    </section>

</div>

<section class="section">
    <div class="section-label">
        <h2>Punya pertanyaan umum?</h2>
    </div>

    <a class="btn outline block"
       href="{{ url('/buyer/faq') }}">
        Lihat Pusat Bantuan & FAQ
    </a>
</section>

@endsection