@extends('layouts.placeholder')
@section('page-title', 'Detail Testimoni')
@section('user-role', 'seller')
@section('active-nav', 'ulasan')
@section('content')
<div class="section-heading">
    <h1>Detail Testimoni</h1>
    <p>Baca, verifikasi, dan tanggapi ulasan pelanggan.</p>
</div>

@if (session('success'))
    <div class="notice success"><svg class="icon" aria-hidden="true"><use href="#i-check-circle"></use></svg><span>{{ session('success') }}</span></div>
@endif
@if ($errors->any())
    <div class="notice danger">
        <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"></use></svg>
        <span>@foreach ($errors->all() as $error){{ $error }}<br>@endforeach</span>
    </div>
@endif

<section class="card review-card">
    <div class="flex-between">
        <div class="driver-card">
            <div class="avatar small">{{ $testimoni->inisial() }}</div>
            <div>
                <b>{{ $testimoni->pelanggan?->nama_pelanggan ?? 'Pelanggan' }}</b>
                <small>{{ $testimoni->pelanggan?->rute_perjalanan }}</small>
            </div>
        </div>
        <b class="stars">{{ $testimoni->bintang() }}</b>
    </div>
    <p>{{ $testimoni->teks_testimoni ?? 'Pelanggan tidak menulis ulasan.' }}</p>
    @if ($testimoni->foto_perjalanan)
        <img src="{{ asset('storage/' . $testimoni->foto_perjalanan) }}" alt="Foto perjalanan" style="width:100%;border-radius:12px;margin:6px 0">
    @endif
    <div class="flex-between">
        <small class="muted">
            Perjalanan {{ $testimoni->pelanggan?->tanggal_perjalanan?->translatedFormat('d M Y') ?? '-' }}
            · Diulas {{ $testimoni->tanggal_testimoni?->translatedFormat('d M Y') }}
        </small>
        <span class="pill {{ $testimoni->pelanggan?->pillClass() ?? 'warning' }}">{{ ucfirst($testimoni->pelanggan?->status_verifikasi ?? 'menunggu') }}</span>
    </div>
</section>

<section class="card">
    <h3>Verifikasi Testimoni</h3>
    <p class="muted">Testimoni yang disetujui akan tampil di halaman Review & Testimoni pelanggan.</p>
    <form method="POST" action="{{ route('seller.testimoni.verifikasi', $testimoni->id_testimoni) }}" class="button-row">
        @csrf
        @method('PATCH')
        <button type="submit" name="status_verifikasi" value="disetujui" class="btn primary">Setujui</button>
        <button type="submit" name="status_verifikasi" value="ditolak" class="btn outline">Tolak</button>
    </form>
</section>

@if ($testimoni->feedback->isNotEmpty())
    <section class="card">
        <h3>Riwayat Tanggapan</h3>
        @foreach ($testimoni->feedback as $fb)
            <p>{{ $fb->isi_feedback }}</p>
            <small class="muted">{{ $fb->waktu_feedback?->translatedFormat('d M Y H:i') }}</small>
            @unless ($loop->last)<hr>@endunless
        @endforeach
    </section>
@endif

<section class="card">
    <h3>Tanggapan Seller</h3>
    <form method="POST" action="{{ route('seller.testimoni.tanggapi', $testimoni->id_testimoni) }}">
        @csrf
        <label class="field">
            <span>Tulis Tanggapan</span>
            <textarea name="isi_feedback" rows="4" maxlength="1000" required placeholder="Terima kasih telah menggunakan layanan kami.">{{ old('isi_feedback') }}</textarea>
        </label>
        <button type="submit" class="btn primary block">Kirim Tanggapan</button>
    </form>
</section>

<a class="btn outline block" href="{{ route('seller.testimoni.index') }}">Kembali ke Testimoni</a>
@endsection