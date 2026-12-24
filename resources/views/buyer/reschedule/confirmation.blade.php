{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Konfirmasi Jadwal')
@section('user-role', 'buyer')
@section('active-nav', 'pesanan')

@section('content')
    @php
        $jadwalLama = $pemesanan->jadwal;
        $formatTanggal = fn ($tanggal) => \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y');
    @endphp

    <div class="section-heading">
        <h1>Konfirmasi Jadwal</h1>
        <p>Periksa jadwal perjalanan sebelum mengajukan perubahan.</p>
    </div>

    <section class="card">
        <h3>Jadwal Lama</h3>
        <p class="muted">{{ $formatTanggal($jadwalLama->tanggal_berangkat) }}</p>

        <div class="route-box">
            <div class="route-line">
                <div>
                    <strong>{{ $jadwalLama->kota_asal }}</strong>
                    <small>Kota Asal</small>
                </div>
                <div class="route-middle">
                    <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                </div>
                <div class="text-right">
                    <strong>{{ $jadwalLama->kota_tujuan }}</strong>
                    <small>Tujuan</small>
                </div>
            </div>

            <div class="route-meta">
                <span>
                    <svg class="icon" aria-hidden="true"><use href="#i-calendar"></use></svg>
                    {{ $formatTanggal($jadwalLama->tanggal_berangkat) }}
                </span>
                <span>
                    <svg class="icon" aria-hidden="true"><use href="#i-clock"></use></svg>
                    {{ substr($jadwalLama->jam_berangkat, 0, 5) }}@if ($jadwalLama->jam_tiba)&ndash;{{ substr($jadwalLama->jam_tiba, 0, 5) }}@endif
                </span>
            </div>

            <div class="route-bottom">
                <span>Kursi {{ $pemesanan->kursi->nomor_kursi }}</span>
                <strong>Rp {{ number_format((float) $jadwalLama->harga_tiket, 0, ',', '.') }}</strong>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="flex-between">
            <h3>Jadwal Baru</h3>
            <span class="pill success">Jadwal Baru</span>
        </div>

        <div class="route-box">
            <div class="route-line">
                <div>
                    <strong>{{ $jadwalBaru->kota_asal }}</strong>
                    <small>Kota Asal</small>
                </div>
                <div class="route-middle">
                    <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                </div>
                <div class="text-right">
                    <strong>{{ $jadwalBaru->kota_tujuan }}</strong>
                    <small>Tujuan</small>
                </div>
            </div>

            <div class="route-meta">
                <span>
                    <svg class="icon" aria-hidden="true"><use href="#i-calendar"></use></svg>
                    {{ $formatTanggal($jadwalBaru->tanggal_berangkat) }}
                </span>
                <span>
                    <svg class="icon" aria-hidden="true"><use href="#i-clock"></use></svg>
                    {{ substr($jadwalBaru->jam_berangkat, 0, 5) }}@if ($jadwalBaru->jam_tiba)&ndash;{{ substr($jadwalBaru->jam_tiba, 0, 5) }}@endif
                </span>
            </div>

            <div class="route-bottom">
                <span>{{ $jadwalBaru->armada?->nama_kendaraan ?? 'Armada Travel' }}</span>
                <strong>Rp {{ number_format((float) $jadwalBaru->harga_tiket, 0, ',', '.') }}</strong>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="bill">
            <span>Alasan Reschedule</span>
            <b>{{ $alasan }}</b>
        </div>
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
            <span>Total Pembayaran</span>
            <b>Rp {{ number_format($rincian['total'], 0, ',', '.') }}</b>
        </div>
    </section>

    <form action="{{ route('buyer.reschedule.store', $pemesanan) }}" method="POST">
        @csrf
        <input type="hidden" name="id_jadwal_baru" value="{{ $jadwalBaru->id_jadwal }}">
        <input type="hidden" name="alasan" value="{{ $alasan }}">
        <button type="submit" class="btn primary block">
            Ajukan Reschedule
            <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        </button>
    </form>

    <div class="notice info">
        <svg class="icon" aria-hidden="true"><use href="#i-info"></use></svg>
        <span>Pengajuan perubahan jadwal akan divalidasi berdasarkan ketentuan dan batas waktu reschedule.</span>
    </div>

    <a href="{{ route('buyer.reschedule.create', $pemesanan) }}" class="btn outline block">Kembali</a>
@endsection
