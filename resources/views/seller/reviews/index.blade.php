{{-- 5026241150_Muhammad Rafi Aryandono_Mengelola Testimoni --}}
@extends('layouts.placeholder')
@section('page-title', 'Testimoni')
@section('user-role', 'seller')
@section('active-nav', 'ulasan')
@section('content')
<div class="section-heading">
    <h1>Testimoni</h1>
    <p>Kelola dan tanggapi masukan pelanggan dari semua rute.</p>
    <span class="pill" style="margin-top:10px;font-size:12px;padding:6px 12px"><span style="color:#3c8738;margin-right:6px">★</span>{{ number_format($rataRata, 1) }} rata-rata</span>
</div>

<div class="tabs" style="flex-wrap:wrap">
    @foreach ($daftarFilter as $kunci => $label)
        <a class="tab {{ $filter === $kunci ? 'active' : '' }}" href="{{ route('seller.testimoni.index', $kunci === 'semua' ? [] : ['filter' => $kunci]) }}">{{ $label }} ({{ $jumlahFilter[$kunci] }})</a>
    @endforeach
</div>

{{-- 3. Klik salah satu testimoni --}}
@forelse ($daftarTestimoni as $item)
    <a class="card review-card" style="display:block" href="{{ route('seller.testimoni.show', $item->id_testimoni) }}">
        <div class="flex-between" style="align-items:flex-start">
            <div class="driver-card">
                <div class="avatar small">{{ $item->inisial() }}</div>
                <div>
                    <b style="display:block">{{ $item->dataPelanggan?->nama_pelanggan ?? 'Pelanggan' }}</b>
                    <x-bintang :nilai="$item->rating" style="font-size:13px" />
                </div>
            </div>
            <small class="muted" style="font-size:11px;text-align:right">{{ $item->tanggal_testimoni?->locale('id')->diffForHumans() }}</small>
        </div>
        @if ($item->dataPelanggan?->rute_perjalanan)
            <span class="pill" style="margin-top:10px">{{ $item->dataPelanggan->rute_perjalanan }}</span>
        @endif
        <p>{{ $item->teks_testimoni ? '“' . \Illuminate\Support\Str::limit($item->teks_testimoni, 160) . '”' : 'Tanpa ulasan tertulis.' }}</p>
        <div class="flex-between" style="border-top:1px solid var(--border);padding-top:10px">
            <span class="pill {{ $item->dataFeedback->isEmpty() ? 'warning' : 'success' }}">{{ $item->dataFeedback->isEmpty() ? 'Belum dibalas' : 'Sudah dibalas' }}</span>
            <b style="font-size:12px;color:var(--navy)">{{ $item->dataFeedback->isEmpty() ? 'Balas' : 'Lihat detail' }} →</b>
        </div>
    </a>
@empty
    <section class="card"><p class="muted">Belum ada testimoni pada kategori ini.</p></section>
@endforelse
@endsection