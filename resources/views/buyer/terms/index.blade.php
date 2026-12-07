@extends('layouts.placeholder')
@section('page-title', 'Syarat & Ketentuan')
@section('user-role', 'buyer')
@section('active-nav', 'profil')
@section('content')
<div class="section-heading">
    <h1>Syarat & Ketentuan</h1>
    <p>Harap baca dan pahami ketentuan layanan Travsure sebelum menggunakan layanan kami.</p>
</div>

@foreach ($dataSyaratKetentuan as $item)
    <section class="card">
        <div class="terms-head">
            <svg class="icon" aria-hidden="true"><use href="#i-file-text"></use></svg>
            <h3>{{ $loop->iteration }}. {{ $item['judul'] }}</h3>
        </div>
        <p>{{ $item['isi'] }}</p>
    </section>
@endforeach

<a class="btn primary block" href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}">Saya Mengerti</a>
@endsection