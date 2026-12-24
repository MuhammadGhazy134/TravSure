{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Reschedule Trip')
@section('user-role', 'buyer')
@section('active-nav', 'pesanan')

@section('content')
    @php
        $jadwalLama = $pemesanan->jadwal;
        $formatTanggal = fn ($tanggal) => \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y');
        $jamTerpilih = old('jam_baru', '');
        $tanggalTerpilih = old('tanggal_baru', $pilihanTanggal->first());
    @endphp

    <div class="section-heading">
        <h1>Reschedule Trip</h1>
        <p>Pilih tanggal dan jam keberangkatan baru untuk pesanan {{ $pemesanan->kode_booking }}.</p>
    </div>

    <section class="card">
        <div class="flex-between">
            <b>Jadwal Saat Ini</b>
            <x-status-pemesanan :status="$pemesanan->status_pemesanan" />
        </div>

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
                <span>
                    <svg class="icon" aria-hidden="true"><use href="#i-ticket"></use></svg>
                    Kursi {{ $pemesanan->kursi->nomor_kursi }}
                </span>
            </div>

            <div class="route-bottom">
                <span>{{ $jadwalLama->armada?->nama_kendaraan ?? 'Armada Travel' }}</span>
                <strong>Rp {{ number_format((float) $jadwalLama->harga_tiket, 0, ',', '.') }}</strong>
            </div>
        </div>
    </section>

    @if ($pilihanTanggal->isEmpty())
        <section class="card">
            <h3>Belum ada jadwal pengganti</h3>
            <p class="muted">Tidak ada jadwal lain dengan rute yang sama dan kursi tersedia untuk saat ini.</p>
        </section>

        <a href="{{ route('buyer.bookings.index') }}" class="btn outline block">Kembali ke Pesanan Saya</a>
    @else
        @if (! $memenuhiBatasWaktu)
            <div class="notice danger">
                <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"></use></svg>
                <span>
                    Batas waktu pengajuan reschedule untuk pesanan ini sudah lewat
                    (paling lambat {{ $batasWaktu->locale('id')->translatedFormat('d F Y, H:i') }} WIB).
                    Pengajuan tetap dapat dikirim, tetapi akan ditolak oleh sistem.
                </span>
            </div>
        @endif

        <form action="{{ route('buyer.reschedule.search', $pemesanan) }}" method="POST" class="stack">
            @csrf

            <section class="card">
                <h3>Pilih Tanggal Keberangkatan</h3>
                <div class="date-choices" data-select-one>
                    @foreach ($pilihanTanggal as $tanggal)
                        @php $carbon = \Illuminate\Support\Carbon::parse($tanggal); @endphp
                        <label class="choice {{ $tanggalTerpilih === $tanggal ? 'active' : '' }}">
                            <input
                                type="radio"
                                name="tanggal_baru"
                                value="{{ $tanggal }}"
                                @checked($tanggalTerpilih === $tanggal)
                                style="position:absolute;opacity:0;pointer-events:none"
                            >
                            <span>{{ $carbon->locale('id')->translatedFormat('D') }}</span>
                            <b>{{ $carbon->format('d') }}</b>
                            <small>{{ $carbon->locale('id')->translatedFormat('M') }}</small>
                        </label>
                    @endforeach
                </div>
                @error('tanggal_baru')
                    <small class="muted">{{ $message }}</small>
                @enderror

                <h3>Pilih Jam Keberangkatan</h3>
                <div class="time-choices" data-select-one>
                    <label class="choice {{ $jamTerpilih === '' ? 'active' : '' }}">
                        <input
                            type="radio"
                            name="jam_baru"
                            value=""
                            @checked($jamTerpilih === '')
                            style="position:absolute;opacity:0;pointer-events:none"
                        >
                        <svg class="icon" aria-hidden="true"><use href="#i-clock"></use></svg>
                        <b>Semua</b>
                        <small>Jam</small>
                    </label>

                    @foreach ($pilihanJam as $jam)
                        <label class="choice {{ $jamTerpilih === $jam ? 'active' : '' }}">
                            <input
                                type="radio"
                                name="jam_baru"
                                value="{{ $jam }}"
                                @checked($jamTerpilih === $jam)
                                style="position:absolute;opacity:0;pointer-events:none"
                            >
                            <svg class="icon" aria-hidden="true"><use href="#i-clock"></use></svg>
                            <b>{{ $jam }}</b>
                            <small>WIB</small>
                        </label>
                    @endforeach
                </div>
                @error('jam_baru')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </section>

            <section class="card">
                <label class="field">
                    <span>Alasan Reschedule</span>
                    <textarea name="alasan" rows="4" maxlength="1000" required placeholder="Contoh: Perubahan jadwal meeting">{{ old('alasan') }}</textarea>
                </label>
                @error('alasan')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </section>

            <div class="notice info">
                <svg class="icon" aria-hidden="true"><use href="#i-info"></use></svg>
                <span>Biaya administrasi reschedule sebesar Rp 50.000 ditambah selisih harga tiket jika jadwal baru lebih mahal. Pengajuan diproses maksimal 12 jam sebelum jadwal keberangkatan awal.</span>
            </div>

            <button type="submit" class="btn primary block">
                Lihat Jadwal Reschedule
                <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
            </button>
        </form>

        <a href="{{ route('buyer.bookings.index') }}" class="btn outline block">Kembali ke Pesanan Saya</a>
    @endif
@endsection
