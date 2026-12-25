{{-- 5026241150_Muhammad Rafi Aryandono_Melihat Testimoni --}}
{{-- 5026241150_Muhammad Rafi Aryandono_Memberikan Testimoni --}}
@extends('layouts.placeholder')
@section('page-title', 'Ulasan Pelanggan')
@section('user-role', 'buyer')
@section('active-nav', 'profil')
@section('content')
<div class="section-heading">
    <h1>Ulasan Pelanggan</h1>
    <p>Cerita nyata dari perjalanan bersama Travsure.</p>
</div>

@if (session('success'))
    <div class="notice success"><svg class="icon" aria-hidden="true"><use href="#i-check-circle"></use></svg><span>{{ session('success') }}</span></div>
@endif

{{-- Rating rata-rata --}}
<section class="card" style="text-align:center;padding:22px 16px">
    <strong style="display:block;font-size:44px;line-height:1.1;font-weight:600;color:var(--navy)">{{ number_format($rataRata, 1) }}</strong>
    <x-bintang :nilai="$rataRata" style="font-size:20px" />
    <small class="muted" style="display:block;margin-top:4px">Berdasarkan {{ number_format($total, 0, ',', '.') }} ulasan</small>
</section>

{{-- Persentase tiap bintang --}}
<section class="card">
    @foreach ($distribusi as $bintang => $persen)
        <div class="rating-bar"><span>{{ $bintang }}</span><i><b @style(['width: ' . $persen . '%'])></b></i><span>{{ $persen }}%</span></div>
    @endforeach
</section>

<section class="navy-card" style="display:flex;gap:14px;align-items:center;margin-bottom:12px;border-radius:18px;background:var(--navy2)">
    <span style="display:grid;place-items:center;flex-shrink:0;width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,.18)">
        <svg class="icon" aria-hidden="true"><use href="#i-check-circle"></use></svg>
    </span>
    <div>
        <b>Travsure Verified</b>
        <p style="margin:2px 0 0;font-size:12px">Setiap ulasan berasal dari penumpang yang telah menyelesaikan perjalanan mereka bersama kami.</p>
    </div>
</section>

{{-- 2. Klik ikon pensil --}}
<a class="btn primary block" style="margin-bottom:18px" href="{{ route('buyer.testimoni.create') }}">✎ Tulis Testimoni</a>

@forelse ($daftarTestimoni as $item)
    <section class="card review-card" @style(['border: 2px solid var(--blue)' => $idTestimoniBaru == $item->id_testimoni])>
        <div class="flex-between" style="align-items:flex-start">
            <div class="driver-card">
                <div class="avatar small">{{ $item->inisial() }}</div>
                <div>
                    <b style="display:block">{{ $item->dataPelanggan?->nama_pelanggan ?? 'Pelanggan' }}</b>
                    <small style="font-weight:700;color:var(--navy)">✓ VERIFIED TRAVELER</small>
                </div>
            </div>
            <div style="text-align:right">
                <x-bintang :nilai="$item->rating" style="font-size:13px" />
                <small class="muted" style="display:block;font-size:11px">{{ $item->tanggal_testimoni?->locale('id')->diffForHumans() }}</small>
            </div>
        </div>
        @if ($item->dataPelanggan?->rute_perjalanan)
            <span class="pill" style="margin-top:10px">{{ $item->dataPelanggan->rute_perjalanan }}</span>
        @endif
        @if ($item->teks_testimoni)
            <p>{{ $item->teks_testimoni }}</p>
        @endif
        @if ($item->foto_perjalanan)
            <img src="{{ asset('storage/' . $item->foto_perjalanan) }}" alt="Foto perjalanan" style="width:96px;height:96px;object-fit:cover;border-radius:12px">
        @endif
    </section>
@empty
    <section class="card"><p class="muted">Belum ada testimoni.</p></section>
@endforelse
@endsection