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

    <a class="list-item" href="{{ url('/preview/buyer/faq/booking') }}">
        <span>
            <strong>Cara Pemesanan Travel</strong>
            <p>Panduan melakukan pemesanan perjalanan</p>
        </span>
    </a>

    <a class="list-item" href="{{ url('/preview/buyer/faq/reschedule') }}">
        <span>
            <strong>Cara Reschedule Jadwal</strong>
            <p>Pelajari cara mengubah jadwal perjalanan</p>
        </span>
    </a>

    <a class="list-item" href="{{ url('/preview/buyer/help/index') }}">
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

<a class="btn primary block"
   href="{{ url('/preview/buyer/help/index') }}">
    Hubungi Customer Service
</a>
@endsection
