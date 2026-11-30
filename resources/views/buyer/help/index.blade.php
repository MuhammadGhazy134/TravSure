
@extends('layouts.placeholder')

@section('page-title', 'Pusat Bantuan')
@section('user-role', 'buyer')
@section('active-nav', 'profil')

@section('content')

@php
    $whatsappNumber = '628212345678';
    $emailAddress = 'raplekpaizal@gmail.com';
    $phoneNumber = '08212345678';
    $operatingHours = 'Setiap hari · 08.00–22.00 WIB';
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
