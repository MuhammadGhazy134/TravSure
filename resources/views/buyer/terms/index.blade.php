{{-- 5026241150_Muhammad Rafi Aryandono_Melihat Syarat dan Ketentuan --}}
@extends('layouts.placeholder')
@section('page-title', 'Syarat & Ketentuan')
@section('user-role', 'buyer')
@section('active-nav', 'profil')
@section('content')
<div class="section-heading">
    <h1>Syarat & Ketentuan</h1>
    <p>Terakhir diperbarui: {{ $terakhirDiperbarui }}</p>
    <p style="margin-top:8px;color:var(--ink)">Silakan baca syarat dan ketentuan layanan Travsure dengan seksama sebelum menggunakan platform kami.</p>
</div>

@foreach ($dataSyaratKetentuan as $item)
    <section class="card">
        <div class="terms-head">
            <span class="item-icon" @style(['background: ' . $item['latar']])>
                <svg class="icon" aria-hidden="true" @style(['color: ' . $item['warna']])><use href="#{{ $item['ikon'] }}"></use></svg>
            </span>
            <h3 @style(['margin: 0', 'color: ' . $item['warna']])>{{ $item['judul'] }}</h3>
        </div>
        <ul style="margin:12px 0 0;padding-left:18px;font-size:13px">
            @foreach ($item['poin'] as $poin)
                <li style="margin-bottom:8px">{{ $poin }}</li>
            @endforeach
        </ul>
    </section>
@endforeach

<a class="btn primary block" href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}">Saya Mengerti</a>
@endsection