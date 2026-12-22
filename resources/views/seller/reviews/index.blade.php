@extends('layouts.placeholder')
@section('page-title', 'Kelola Testimoni')
@section('user-role', 'seller')
@section('active-nav', 'ulasan')
@section('content')
<div class="section-heading">
    <h1>Review Management</h1>
    <p>Kelola masukan dari penumpang.</p>
</div>

<section class="card">
    <div class="rating-head">
        <strong>{{ number_format($rataRata, 1) }}</strong>
        <span>
            <b class="stars">{{ str_repeat('★', (int) round($rataRata)) . str_repeat('☆', 5 - (int) round($rataRata)) }}</b>
            <small>Rating rata-rata dari {{ $daftarTestimoni->count() }} testimoni</small>
        </span>
    </div>
</section>

{{-- 3. Klik salah satu testimoni --}}
@forelse ($daftarTestimoni as $item)
    <a class="list-item" href="{{ route('seller.testimoni.show', $item->id_testimoni) }}">
        <span class="item-icon"><svg class="icon" aria-hidden="true"><use href="#i-star"></use></svg></span>
        <span class="item-main">
            <b>{{ $item->dataPelanggan?->nama_pelanggan ?? 'Pelanggan' }} · {{ $item->rating }} ★</b>
            <small>{{ \Illuminate\Support\Str::limit($item->teks_testimoni ?? 'Tanpa ulasan tertulis', 50) }}</small>
        </span>
        @if ($item->dataFeedback->isEmpty())
            <span class="item-right"><span class="pill blue">Baru</span></span>
        @else
            <svg class="icon" aria-hidden="true"><use href="#i-chevron-right"></use></svg>
        @endif
    </a>
@empty
    <section class="card"><p class="muted">Belum ada testimoni untuk perjalanan Anda.</p></section>
@endforelse
@endsection