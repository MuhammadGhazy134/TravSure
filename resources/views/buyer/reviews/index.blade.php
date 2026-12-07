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
        <div class="rating-bar"><span>{{ $bintang }}</span><i><b @style(['width: ' . $persen . '%'])></b></i><span>{{ $persen }}%</span></div>
    @endforeach
</section>

<section class="section">
    <div class="section-label"><h2>Bagikan Pengalaman Anda</h2></div>
    {{-- 2. Klik ikon pensil --}}
    <a class="btn primary block" href="{{ route('buyer.testimoni.create') }}">✎ Tulis Testimoni</a>
</section>

<section class="section">
    <div class="section-label"><h2>Ulasan Pengguna</h2></div>

    @forelse ($daftarTestimoni as $item)
        <section class="card review-card" @style(['border: 2px solid var(--primary, #2563eb)' => $idTestimoniBaru == $item->id_testimoni])>
            <div class="flex-between">
                <div class="driver-card">
                    <div class="avatar small">{{ $item->inisial() }}</div>
                    <div>
                        <b>{{ $item->dataPelanggan?->nama_pelanggan ?? 'Pelanggan' }}</b>
                        <small>{{ $item->dataPelanggan?->rute_perjalanan }}</small>
                    </div>
                </div>
                <b class="stars">{{ $item->bintang() }}</b>
            </div>
            @if ($item->teks_testimoni)
                <p>{{ $item->teks_testimoni }}</p>
            @endif
            @if ($item->foto_perjalanan)
                <img src="{{ asset('storage/' . $item->foto_perjalanan) }}" alt="Foto perjalanan" @style(['width: 100%', 'border-radius: 12px', 'margin: 6px 0'])>
            @endif
            <small class="muted">Penumpang terverifikasi · {{ $item->tanggal_testimoni?->translatedFormat('F Y') }}</small>
        </section>
    @empty
        <section class="card"><p class="muted">Belum ada testimoni.</p></section>
    @endforelse
</section>
@endsection