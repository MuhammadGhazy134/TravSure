@extends('layouts.placeholder')
@section('page-title', 'Review & Testimoni')
@section('user-role', 'buyer')
@section('active-nav', 'profil')
@section('content')
<div class="section-heading">
    <h1>Review & Testimoni</h1>
    <p>Cerita nyata dari perjalanan bersama Travsure.</p>
</div>

@if (session('success'))
    <div class="notice success"><svg class="icon" aria-hidden="true"><use href="#i-check-circle"></use></svg><span>{{ session('success') }}</span></div>
@endif

<section class="card">
    <div class="rating-head">
        <strong>{{ number_format($rataRata, 1) }}</strong>
        <span>
            <b class="stars">{{ str_repeat('★', (int) round($rataRata)) . str_repeat('☆', 5 - (int) round($rataRata)) }}</b>
            <small>Berdasarkan {{ $total }} ulasan pelanggan</small>
        </span>
    </div>
    @foreach ($distribusi as $bintang => $persen)
        <div class="rating-bar"><span>{{ $bintang }}</span><i><b style="width:{{ $persen }}%"></b></i><span>{{ $persen }}%</span></div>
    @endforeach
</section>

<section class="section">
    <div class="section-label"><h2>Bagikan Pengalaman Anda</h2></div>
    <a class="btn primary block" href="{{ route('buyer.testimoni.create') }}">Tulis Testimoni</a>
</section>

@if ($testimoniSaya->isNotEmpty())
    <section class="section">
        <div class="section-label"><h2>Testimoni Saya</h2></div>
        @foreach ($testimoniSaya as $item)
            <div class="list-item">
                <span class="item-icon"><svg class="icon" aria-hidden="true"><use href="#i-star"></use></svg></span>
                <span class="item-main">
                    <b>{{ $item->pelanggan?->rute_perjalanan ?? 'Perjalanan' }} · {{ $item->rating }} ★</b>
                    <small>{{ \Illuminate\Support\Str::limit($item->teks_testimoni ?? 'Tanpa ulasan tertulis', 60) }}</small>
                </span>
                <span class="item-right"><span class="pill {{ $item->pelanggan?->pillClass() ?? 'warning' }}">{{ ucfirst($item->pelanggan?->status_verifikasi ?? 'menunggu') }}</span></span>
            </div>
        @endforeach
    </section>
@endif

<section class="section">
    <div class="section-label"><h2>Ulasan Pengguna</h2></div>

    @forelse ($testimoni as $item)
        <section class="card review-card">
            <div class="flex-between">
                <div class="driver-card">
                    <div class="avatar small">{{ $item->inisial() }}</div>
                    <div>
                        <b>{{ $item->pelanggan?->nama_pelanggan ?? 'Pelanggan' }}</b>
                        <small>{{ $item->pelanggan?->rute_perjalanan }}</small>
                    </div>
                </div>
                <b class="stars">{{ $item->bintang() }}</b>
            </div>
            @if ($item->teks_testimoni)
                <p>{{ $item->teks_testimoni }}</p>
            @endif
            @if ($item->foto_perjalanan)
                <img src="{{ asset('storage/' . $item->foto_perjalanan) }}" alt="Foto perjalanan" style="width:100%;border-radius:12px;margin:6px 0">
            @endif
            <small class="muted">Penumpang terverifikasi · {{ $item->tanggal_testimoni?->translatedFormat('F Y') }}</small>
        </section>
    @empty
        <section class="card"><p class="muted">Belum ada testimoni yang ditampilkan.</p></section>
    @endforelse
</section>
@endsection