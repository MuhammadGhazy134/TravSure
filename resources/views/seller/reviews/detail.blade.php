@extends('layouts.placeholder')
@section('page-title', 'Detail Testimoni')
@section('user-role', 'seller')
@section('active-nav', 'ulasan')
@section('content')
<div class="section-heading">
    <h1>Detail Testimoni</h1>
    <p>Baca dan tanggapi ulasan pelanggan.</p>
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

{{-- Data Testimoni + Data Testimoni Pelanggan --}}
<section class="card review-card">
    <div class="flex-between">
        <div class="driver-card">
            <div class="avatar small">{{ $dataTestimoni->inisial() }}</div>
            <div>
                <b>{{ $dataTestimoniPelanggan?->nama_pelanggan ?? 'Pelanggan' }}</b>
                <small>{{ $dataTestimoniPelanggan?->rute_perjalanan }}</small>
            </div>
        </div>
        <b class="stars">{{ $dataTestimoni->bintang() }}</b>
    </div>
    <p>{{ $dataTestimoni->teks_testimoni ?? 'Pelanggan tidak menulis ulasan.' }}</p>
    @if ($dataTestimoni->foto_perjalanan)
        <img src="{{ asset('storage/' . $dataTestimoni->foto_perjalanan) }}" alt="Foto perjalanan" @style(['width: 100%', 'border-radius: 12px', 'margin: 6px 0'])>
    @endif
    <small class="muted">
        Perjalanan {{ $dataTestimoniPelanggan?->tanggal_perjalanan?->translatedFormat('d M Y') ?? '-' }}
        · Diulas {{ $dataTestimoni->tanggal_testimoni?->translatedFormat('d M Y') }}
    </small>
</section>

{{-- Data Driver --}}
<section class="card">
    <h3>Driver Perjalanan</h3>
    @if ($dataDriver)
        <div class="driver-card">
            <div class="avatar small"><svg class="icon" aria-hidden="true"><use href="#i-user"></use></svg></div>
            <div>
                <b>{{ $dataDriver->nama_driver }}</b>
                <small>{{ $dataDriver->kode_driver }} · {{ $dataDriver->nomor_telepon ?? '-' }}</small>
            </div>
        </div>
    @else
        <p class="muted">Belum ada driver yang ditugaskan pada perjalanan ini.</p>
    @endif
</section>

@if ($dataTestimoni->dataFeedback->isNotEmpty())
    <section class="card">
        <h3>Riwayat Tanggapan</h3>
        @foreach ($dataTestimoni->dataFeedback as $fb)
            <p>{{ $fb->isi_feedback }}</p>
            <small class="muted">{{ $fb->waktu_feedback?->translatedFormat('d M Y H:i') }}</small>
            @unless ($loop->last)<hr>@endunless
        @endforeach
    </section>
@endif

{{-- 4. Mengisi kolom feedback -> 4.1 Klik Draft / 5.1 Klik Kirim Tanggapan --}}
<section class="card">
    <h3>Tanggapan Seller</h3>
    <form method="POST" action="{{ route('seller.testimoni.feedback', $dataTestimoni->id_testimoni) }}">
        @csrf
        <label class="field">
            <span>Tulis Tanggapan</span>
            <textarea name="feedback" rows="4" maxlength="1000" required placeholder="Terima kasih telah menggunakan layanan kami.">{{ old('feedback', $draftFeedback) }}</textarea>
        </label>
        <div class="button-row">
            <button type="submit" class="btn outline" formaction="{{ route('seller.testimoni.draft', $dataTestimoni->id_testimoni) }}">Simpan Draft</button>
            <button type="submit" class="btn primary">Kirim Tanggapan</button>
        </div>
    </form>
</section>

<a class="btn outline block" href="{{ route('seller.testimoni.index') }}">Kembali ke Testimoni</a>
@endsection