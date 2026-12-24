{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Detail Perjalanan')
@section('user-role', 'buyer')
@section('active-nav', 'travel')

@section('content')
    @php
        $mulai = \Illuminate\Support\Carbon::parse($jadwal->jam_berangkat);
        $selesai = $jadwal->jam_tiba ? \Illuminate\Support\Carbon::parse($jadwal->jam_tiba) : null;

        if ($selesai && $selesai->lt($mulai)) {
            $selesai->addDay();
        }

        $durasi = $selesai ? $mulai->diff($selesai)->format('%hj %im') : null;
        $hargaTiket = 'Rp '.number_format((float) $jadwal->harga_tiket, 0, ',', '.');
    @endphp

    <div class="section-heading">
        <h1>Detail Perjalanan</h1>
        <p>Periksa informasi travel sebelum melanjutkan.</p>
    </div>

    <section class="card">
        <div class="route-box">
            <div class="route-line">
                <div>
                    <strong>{{ $jadwal->kota_asal }}</strong>
                    <small>Kota Asal</small>
                </div>
                <div class="route-middle">
                    <span>{{ $durasi ?? 'Durasi belum tersedia' }}</span>
                    <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                </div>
                <div class="text-right">
                    <strong>{{ $jadwal->kota_tujuan }}</strong>
                    <small>Tujuan</small>
                </div>
            </div>

            <div class="route-meta">
                <span>
                    <svg class="icon" aria-hidden="true"><use href="#i-calendar"></use></svg>
                    {{ $jadwal->tanggal_berangkat->locale('id')->translatedFormat('l, d F Y') }}
                </span>
                <span>
                    <svg class="icon" aria-hidden="true"><use href="#i-clock"></use></svg>
                    {{ substr($jadwal->jam_berangkat, 0, 5) }}
                    – {{ $jadwal->jam_tiba ? substr($jadwal->jam_tiba, 0, 5) : '—' }}
                </span>
            </div>

            <div class="route-bottom">
                <span>Harga tiket</span>
                <strong>{{ $hargaTiket }}</strong>
            </div>
        </div>

        <h3>{{ $jadwal->armada->nama_kendaraan }}</h3>
        <p class="muted">
            {{ $jadwal->armada->jenis_kendaraan ?? 'Travel antarkota' }}
            · {{ $jumlahKursiTersedia }} kursi tersedia
            · {{ $namaSeller }}
        </p>

        @if ($jadwal->armada->daftarFasilitas() !== [])
            <div class="chips">
                @foreach ($jadwal->armada->daftarFasilitas() as $fasilitas)
                    <span class="pill soft">{{ $fasilitas }}</span>
                @endforeach
            </div>
        @endif

        <hr>

        <div class="flex-between">
            <span>Harga tiket / penumpang</span>
            <strong class="price">{{ $hargaTiket }}</strong>
        </div>
    </section>

    <section class="section">
        <div class="section-label">
            <h2>Titik Keberangkatan</h2>
        </div>

        <div class="list-item">
            <span class="item-icon">
                <svg class="icon" aria-hidden="true"><use href="#i-map-pin"></use></svg>
            </span>
            <span class="item-main">
                <b>{{ $jadwal->titik_keberangkatan ?? $jadwal->kota_asal }}</b>
                <small>Area penjemputan sesuai jadwal</small>
            </span>
        </div>

        <div class="list-item">
            <span class="item-icon">
                <svg class="icon" aria-hidden="true"><use href="#i-flag"></use></svg>
            </span>
            <span class="item-main">
                <b>{{ $jadwal->kota_tujuan }}</b>
                <small>Area penurunan sesuai jadwal</small>
            </span>
        </div>
    </section>

    @if ($jumlahKursiTersedia > 0)
        <a href="{{ route('buyer.booking.seats', $jadwal) }}" class="btn primary block sticky-action">
            Pilih Kursi
            <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        </a>
    @else
        <div class="notice danger">
            <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"></use></svg>
            <span>Semua kursi pada jadwal ini sudah dipesan. Silakan pilih jadwal lain.</span>
        </div>
        <a href="{{ route('buyer.travel.index') }}" class="btn outline block">Cari Jadwal Lain</a>
    @endif
@endsection
