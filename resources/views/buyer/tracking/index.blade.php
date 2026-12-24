{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Tracking Perjalanan')
@section('user-role', 'buyer')
@section('active-nav', 'pesanan')

@section('content')
    @php
        $formatTanggal = fn ($tanggal) => \Illuminate\Support\Carbon::parse($tanggal)
            ->locale('id')
            ->translatedFormat('d F Y');
    @endphp

    <div class="section-heading">
        <h1>Tracking Perjalanan</h1>
        <p>Pilih perjalanan aktif untuk memantau status dan menghubungi driver.</p>
    </div>

    @forelse ($daftarPerjalanan as $pemesanan)
        @php
            $penugasan = $pemesanan->penugasanDriver;
            $driver = $penugasan?->driver;
            $armada = $penugasan?->armada ?? $pemesanan->jadwal?->armada;
        @endphp

        <section class="card">
            <div class="flex-between">
                <x-status-pemesanan :status="$pemesanan->status_pemesanan" />
                <small>{{ $pemesanan->kode_booking }}</small>
            </div>

            <div class="route-box">
                <div class="route-line">
                    <div>
                        <strong>{{ $pemesanan->jadwal->kota_asal }}</strong>
                        <small>Kota Asal</small>
                    </div>
                    <div class="route-middle">
                        <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </div>
                    <div class="text-right">
                        <strong>{{ $pemesanan->jadwal->kota_tujuan }}</strong>
                        <small>Tujuan</small>
                    </div>
                </div>

                <div class="route-meta">
                    <span>
                        <svg class="icon" aria-hidden="true"><use href="#i-calendar"></use></svg>
                        {{ $formatTanggal($pemesanan->jadwal->tanggal_berangkat) }}
                    </span>
                    <span>
                        <svg class="icon" aria-hidden="true"><use href="#i-clock"></use></svg>
                        {{ substr($pemesanan->jadwal->jam_berangkat, 0, 5) }}
                    </span>
                    <span>
                        <svg class="icon" aria-hidden="true"><use href="#i-ticket"></use></svg>
                        Kursi {{ $pemesanan->kursi->nomor_kursi }}
                    </span>
                </div>

                <div class="route-bottom">
                    <span>{{ $pemesanan->penumpang->nama_penumpang }}</span>
                    <strong>{{ $armada?->nama_kendaraan ?? 'Armada Travel' }}</strong>
                </div>
            </div>

            @if ($driver)
                <div class="driver-card">
                    <div class="avatar">
                        {{ mb_strtoupper(mb_substr($driver->nama_driver, 0, 1)) }}
                    </div>
                    <div>
                        <h3>{{ $driver->nama_driver }}</h3>
                        <p>
                            @if ($driver->rating !== null)
                                &#9733; {{ number_format((float) $driver->rating, 1, ',', '.') }}
                                &middot;
                            @endif
                            Driver
                            @if ($armada?->plat_nomor)
                                &middot; {{ $armada->plat_nomor }}
                            @endif
                        </p>
                    </div>
                    <svg class="icon" aria-hidden="true"><use href="#i-phone"></use></svg>
                </div>
            @else
                <p class="muted">Driver belum ditugaskan untuk perjalanan ini.</p>
            @endif

            <a href="{{ route('buyer.tracking.show', $pemesanan) }}" class="btn primary block">
                Pantau Driver
                <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
            </a>
        </section>
    @empty
        <section class="card">
            <h3>Belum ada perjalanan aktif</h3>
            <p class="muted">Perjalanan yang sedang berjalan akan muncul di sini.</p>
            <a href="{{ route('buyer.bookings.index') }}" class="btn outline block">
                Kembali ke Pesanan Saya
            </a>
            <a href="{{ route('buyer.travel.index') }}" class="btn primary block">
                Cari Travel
            </a>
        </section>
    @endforelse

    <div class="notice info">
        <svg class="icon" aria-hidden="true"><use href="#i-info"></use></svg>
        <span>Status perjalanan mengikuti pembaruan dari operator travel.</span>
    </div>
@endsection
