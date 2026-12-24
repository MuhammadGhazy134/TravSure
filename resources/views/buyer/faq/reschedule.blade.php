@extends('layouts.placeholder')
@section('page-title', 'Cara Reschedule Jadwal')
@section('user-role', 'buyer')
@section('active-nav', 'profil')
@section('content')
<div class="section-heading "><h1>Cara Reschedule Jadwal Perjalanan</h1><p>Ikuti panduan mudah ini untuk mengubah waktu keberangkatan Anda tanpa hambatan.</p></div>
<div class="guide-art blue"><svg class="icon " aria-hidden="true"><use href="#i-calendar"></use></svg> <span>Sesuaikan jadwal perjalanan dengan mudah</span></div>

{{--
    $panduan dikirim dari ProsesPermintaanPembukaanCaraReschedule
    (kategori 'reschedule' di tabel faq).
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
        <p>Panduan cara reschedule belum tersedia.</p>
    @endforelse
</div>

<section class="section"><div class="section-label"><h2>Apakah panduan ini membantu?</h2></div><div class="button-row"><button class="btn outline small" data-toast="Terima kasih atas masukannya!">Ya, sangat membantu</button><button class="btn outline small" data-toast="Masukanmu membantu kami memperbaiki panduan.">Tidak terlalu</button></div></section>
<a class="btn primary block" href="{{ route('buyer.faq') }}" >Kembali ke Pusat Bantuan</a>
@endsection