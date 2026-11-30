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
            <small>Rating rata-rata dari {{ $jumlahStatus['semua'] }} testimoni</small>
        </span>
    </div>
</section>

<div class="tabs">
    <a class="tab {{ ! $status ? 'active' : '' }}" href="{{ route('seller.testimoni.index') }}">Semua ({{ $jumlahStatus['semua'] }})</a>
    <a class="tab {{ $status === 'menunggu' ? 'active' : '' }}" href="{{ route('seller.testimoni.index', ['status' => 'menunggu']) }}">Menunggu ({{ $jumlahStatus['menunggu'] }})</a>
    <a class="tab {{ $status === 'disetujui' ? 'active' : '' }}" href="{{ route('seller.testimoni.index', ['status' => 'disetujui']) }}">Disetujui ({{ $jumlahStatus['disetujui'] }})</a>
    <a class="tab {{ $status === 'ditolak' ? 'active' : '' }}" href="{{ route('seller.testimoni.index', ['status' => 'ditolak']) }}">Ditolak ({{ $jumlahStatus['ditolak'] }})</a>
</div>

@forelse ($testimoni as $item)
    <a class="list-item" href="{{ route('seller.testimoni.show', $item->id_testimoni) }}">
        <span class="item-icon"><svg class="icon" aria-hidden="true"><use href="#i-star"></use></svg></span>
        <span class="item-main">
            <b>{{ $item->pelanggan?->nama_pelanggan ?? 'Pelanggan' }} · {{ $item->rating }} ★</b>
            <small>{{ \Illuminate\Support\Str::limit($item->teks_testimoni ?? 'Tanpa ulasan tertulis', 50) }}</small>
        </span>
        <span class="item-right"><span class="pill {{ $item->pelanggan?->pillClass() ?? 'warning' }}">{{ ucfirst($item->pelanggan?->status_verifikasi ?? 'menunggu') }}</span></span>
    </a>
@empty
    <section class="card"><p class="muted">Belum ada testimoni pada kategori ini.</p></section>
@endforelse
@endsection