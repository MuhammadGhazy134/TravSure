@extends('layouts.placeholder')
@section('page-title', 'Cara Pembayaran')
@section('user-role', 'buyer')
@section('active-nav', 'profil')

@section('content')
<div class="section-heading"><h1>Cara Pembayaran</h1></div>

@forelse ($panduan as $item)
    <section class="card">
        <h3>{{ $item->judul }}</h3>
        <p>{{ $item->deskripsi }}</p>

        @if ($item->langkah_langkah)
            <ol>
                @foreach (preg_split('/\r\n|\r|\n/', $item->langkah_langkah) as $langkah)
                    @if (trim($langkah) !== '')
                        <li>{{ $langkah }}</li>
                    @endif
                @endforeach
            </ol>
        @endif
    </section>
@empty
    <p>Panduan cara pembayaran belum tersedia.</p>
@endforelse

<a class="btn outline block" href="{{ route('buyer.faq') }}">Kembali ke Pusat Bantuan</a>
@endsection