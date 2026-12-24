{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Detail Biaya Reschedule')
@section('user-role', 'buyer')
@section('active-nav', 'pesanan')

@section('content')
    @php
        $formatTanggal = fn ($tanggal) => \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y');
    @endphp

    <div class="section-heading">
        <h1>Reschedule Trip</h1>
        <p>Tinjau biaya tambahan untuk jadwal baru.</p>
    </div>

    <section class="card">
        <div class="flex-between">
            <span class="pill blue">JADWAL BARU</span>
            <strong>
                {{ substr($jadwalBaru->jam_berangkat, 0, 5) }}@if ($jadwalBaru->jam_tiba) &rarr; {{ substr($jadwalBaru->jam_tiba, 0, 5) }}@endif
            </strong>
        </div>

        <p class="muted">
            {{ $jadwalBaru->kota_asal }} &rarr; {{ $jadwalBaru->kota_tujuan }}
            &middot; {{ $formatTanggal($jadwalBaru->tanggal_berangkat) }}
            &middot; {{ $jadwalBaru->armada?->nama_kendaraan ?? 'Armada Travel' }}
        </p>

        <div class="bill">
            <span>Harga Tiket Lama</span>
            <b>Rp {{ number_format((float) $pemesanan->jadwal->harga_tiket, 0, ',', '.') }}</b>
        </div>
        <div class="bill">
            <span>Harga Tiket Baru</span>
            <b>Rp {{ number_format((float) $jadwalBaru->harga_tiket, 0, ',', '.') }}</b>
        </div>
    </section>

    <section class="card">
        <h3>Detail Harga</h3>
        <div class="bill">
            <span>Reschedule Fee</span>
            <b>Rp {{ number_format($rincian['biaya_admin'], 0, ',', '.') }}</b>
        </div>
        <div class="bill">
            <span>Selisih Harga Tiket</span>
            <b>Rp {{ number_format($rincian['selisih_harga'], 0, ',', '.') }}</b>
        </div>
        <div class="bill">
            <span>Pajak</span>
            <b>Rp {{ number_format($rincian['pajak'], 0, ',', '.') }}</b>
        </div>
        <hr>
        <div class="bill total">
            <span>Total</span>
            <b>Rp {{ number_format($rincian['total'], 0, ',', '.') }}</b>
        </div>
    </section>

    <form action="{{ route('buyer.reschedule.confirm', $pemesanan) }}" method="POST">
        @csrf
        <input type="hidden" name="id_jadwal_baru" value="{{ $jadwalBaru->id_jadwal }}">
        <input type="hidden" name="alasan" value="{{ $alasan }}">
        <button type="submit" class="btn primary block">
            Konfirmasi
            <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        </button>
    </form>

    <div class="notice info">
        <svg class="icon" aria-hidden="true"><use href="#i-info"></use></svg>
        <span>Dengan mengonfirmasi, Anda menyetujui syarat dan ketentuan reschedule.</span>
    </div>

    <a href="{{ route('buyer.reschedule.create', $pemesanan) }}" class="btn outline block">Kembali</a>
@endsection
