@extends('layouts.placeholder')

@section('page-title', 'FAQ')
@section('user-role', 'buyer')
@section('active-nav', 'profil')
@php
    $faqs = $faqs ?? collect();
    $pusatBantuan = $pusatBantuan ?? null;
@endphp


@section('content')
<div class="section-heading">
    <h1>Pusat Bantuan</h1>
    <p>Apa yang bisa kami bantu hari ini?</p>
</div>

<form action="{{ route('buyer.faq') }}" method="GET">
    <label class="field">
        <span>Cari Bantuan</span>
        <div class="field-control">
            <svg class="icon" aria-hidden="true">
                <use href="#i-search"></use>
            </svg>
            <input type="text" name="cari"
                placeholder="Cari topik bantuan..."
                value="{{ request('cari') }}">
        </div>
    </label>
</form>

<section class="section">
    <div class="section-label">
        <h2>Panduan Populer</h2>
    </div>

    <a class="list-item" href="{{ route('buyer.faq.pemesanan') }}">
        <span>
            <strong>Cara Pemesanan Travel</strong>
            <p>Panduan melakukan pemesanan perjalanan</p>
        </span>
    </a>

    <a class="list-item" href="{{ route('buyer.faq.reschedule') }}">
        <span>
            <strong>Cara Reschedule Jadwal</strong>
            <p>Pelajari cara mengubah jadwal perjalanan</p>
        </span>
    </a>

    <a class="list-item" href="{{ route('buyer.faq.pembayaran') }}">
        <span>
            <strong>Metode Pembayaran</strong>
            <p>Informasi mengenai pembayaran perjalanan</p>
        </span>
    </a>
</section>

<section class="section">
    <div class="section-label">
        <h2>Pertanyaan Umum</h2>
    </div>

    @forelse ($faqs as $faq)
        <details class="accordion">
            <summary>{{ $faq->judul }}</summary>
            <p>{{ $faq->deskripsi }}</p>
            @if ($faq->langkah_langkah)
                <p>{{ $faq->langkah_langkah }}</p>
            @endif
        </details>
    @empty
        <details class="accordion">
            <summary>Bagaimana cara memilih kursi?</summary>
            <p>Pilih kursi yang tersedia saat melakukan pemesanan perjalanan.</p>
        </details>

        <details class="accordion">
            <summary>Apakah jadwal bisa diubah?</summary>
            <p>Perubahan jadwal dapat dilakukan melalui fitur reschedule sesuai ketentuan pemesanan.</p>
        </details>

        <details class="accordion">
            <summary>Bagaimana cara melihat tiket?</summary>
            <p>Buka menu Pesanan untuk melihat informasi tiket perjalanan.</p>
        </details>
    @endforelse
</section>

{{--
    Kartu Hubungi Customer Service: sesuai Robustness Diagram "Menghubungi
    Customer Service" (Gambar 34) dan prototype Figma, 3 tombol ini ada di
    halaman Pusat Bantuan ini (bukan halaman terpisah lagi).
    Tiap tombol diarahkan ke ProsesPilihanSaluranKontak, yang ambil
    detail_kontak dari database lalu redirect ke wa.me/mailto/tel.
--}}
<section class="section">
    <div class="section-label">
        <h2>Hubungi Customer Service</h2>
    </div>

    <div class="card">
        @if ($pusatBantuan)
            <p>{{ $pusatBantuan->jam_operasional }}</p>
        @endif

        <a class="btn primary block" href="{{ route('buyer.help.whatsapp') }}">
            Chat via WhatsApp
        </a>
        <a class="btn outline block" href="{{ route('buyer.help.email') }}">
            Kirim Email
        </a>
        <a class="btn outline block" href="{{ route('buyer.help.telepon') }}">
            Telepon Customer Service
        </a>
    </div>
</section>
@endsection