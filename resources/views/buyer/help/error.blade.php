@extends('layouts.placeholder')
@section('page-title', 'Pusat Bantuan')
@section('user-role', 'buyer')
@section('active-nav', 'profil')

@section('content')
<div class="section-heading">
    <h1>Gagal memuat tampilan</h1>
</div>

<section class="card">
    <p>{{ $pesan ?? 'Terjadi kesalahan saat memuat saluran kontak.' }}</p>

    <a class="btn primary block" href="{{ route('buyer.faq') }}">
        Kembali ke Pusat Bantuan
    </a>
</section>
@endsection