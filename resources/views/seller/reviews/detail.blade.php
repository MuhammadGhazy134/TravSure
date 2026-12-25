{{-- 5026241150_Muhammad Rafi Aryandono_Mengelola Testimoni --}}
@extends('layouts.placeholder')
@section('page-title', 'Detail Testimoni')
@section('user-role', 'seller')
@section('active-nav', 'ulasan')
@section('content')
<a class="muted" style="display:inline-block;margin-bottom:12px;font-size:12px;font-weight:700" href="{{ route('seller.testimoni.index') }}">← Kembali ke Testimoni</a>

<div class="section-heading">
    <h1>Detail Testimoni</h1>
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

{{-- Data Testimoni Pelanggan --}}
<section class="card" style="text-align:center">
    <div class="avatar xl" style="margin:4px auto 10px">{{ $dataTestimoni->inisial() }}</div>
    <h3 style="margin:0">{{ $dataTestimoniPelanggan?->nama_pelanggan ?? 'Pelanggan' }}</h3>
    <small class="muted">Verified Traveler</small>
    <div style="margin-top:8px">
        <x-bintang :nilai="$dataTestimoni->rating" style="font-size:18px" />
        <b style="margin-left:6px;color:var(--navy)">{{ number_format($dataTestimoni->rating, 1) }}</b>
    </div>
    <div style="margin-top:14px;padding-top:6px;border-top:1px solid var(--border);font-size:12px">
        <div class="flex-between" style="padding:6px 0"><span class="muted">Kode Booking</span><b>{{ $dataTestimoni->pemesanan?->kode_booking ?? '-' }}</b></div>
        <div class="flex-between" style="padding:6px 0"><span class="muted">Tanggal</span><b>{{ $dataTestimoniPelanggan?->tanggal_perjalanan?->locale('id')->translatedFormat('d F Y') ?? '-' }}</b></div>
        <div class="flex-between" style="padding:6px 0"><span class="muted">Rute</span><b>{{ $dataTestimoniPelanggan?->rute_perjalanan ?? '-' }}</b></div>
    </div>
</section>

{{-- Data Testimoni --}}
<section class="card">
    <h3>Isi Testimoni</h3>
    <p style="background:#f4f3fb;border-radius:12px;padding:14px">{{ $dataTestimoni->teks_testimoni ? '“' . $dataTestimoni->teks_testimoni . '”' : 'Pelanggan tidak menulis ulasan.' }}</p>
    <small class="muted">Diulas {{ $dataTestimoni->tanggal_testimoni?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') }}</small>
    @if ($dataTestimoni->foto_perjalanan)
        <h3 style="margin-top:14px">Foto Perjalanan</h3>
        <img src="{{ asset('storage/' . $dataTestimoni->foto_perjalanan) }}" alt="Foto perjalanan" style="width:100%;border-radius:12px">
    @endif
</section>

{{-- Data Driver --}}
<section class="card">
    <h3>Driver Perjalanan</h3>
    @if ($dataDriver)
        <div class="driver-card">
            <div class="avatar small"><svg class="icon" aria-hidden="true"><use href="#i-user"></use></svg></div>
            <div>
                <b style="display:block">{{ $dataDriver->nama_driver }}</b>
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
            <small class="muted">{{ $fb->waktu_feedback?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y H:i') }} WIB</small>
            @unless ($loop->last)<hr>@endunless
        @endforeach
    </section>
@endif

{{-- 4. Mengisi kolom feedback -> 4.1 Klik Draft / 5.1 Klik Kirim Tanggapan --}}
<section class="card">
    <h3>Balas Testimoni</h3>
    <form method="POST" action="{{ route('seller.testimoni.feedback', $dataTestimoni->id_testimoni) }}">
        @csrf
        <label class="field">
            <span>Tanggapan</span>
            <textarea name="feedback" rows="4" maxlength="1000" required placeholder="Tulis tanggapan resmi Anda di sini...">{{ old('feedback', $draftFeedback) }}</textarea>
        </label>
        <div class="button-row">
            <button type="submit" class="btn outline" formaction="{{ route('seller.testimoni.draft', $dataTestimoni->id_testimoni) }}">Draft</button>
            <button type="submit" class="btn" style="flex:1;background:#4f6200;color:#fff">Kirim Tanggapan</button>
        </div>
    </form>
</section>
@endsection