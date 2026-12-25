{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Tracking Perjalanan')
@section('user-role', 'buyer')
@section('active-nav', 'pesanan')

@section('content')
    @php
        $jadwal = $pemesanan->jadwal;
        $formatTanggal = fn ($tanggal) => \Illuminate\Support\Carbon::parse($tanggal)
            ->locale('id')
            ->translatedFormat('l, d F Y');
        $pesananAktif = in_array($pemesanan->status_pemesanan, [
            \App\Models\PemesananTravel::STATUS_PENDING,
            \App\Models\PemesananTravel::STATUS_DIKONFIRMASI,
        ], true);
    @endphp

    <div class="section-heading">
        <h1>Tracking Perjalanan</h1>
        <p>Pantau perjalanan dan driver yang bertugas.</p>
    </div>

    {{-- Visualisasi rute perjalanan sesuai storyboard Trip Tracking. --}}
    <div class="tracking-map">
        <div class="map-road road-one"></div>
        <div class="map-road road-two"></div>
        <div class="map-road road-three"></div>
        <span class="map-city c-one">{{ $jadwal->kota_asal }}</span>
        <span class="map-city c-two">{{ $jadwal->kota_tujuan }}</span>
        <div class="map-route">
            <span><svg class="icon" aria-hidden="true"><use href="#i-map-pin"></use></svg></span>
            <span><svg class="icon" aria-hidden="true"><use href="#i-bus"></use></svg></span>
            <span><svg class="icon" aria-hidden="true"><use href="#i-flag"></use></svg></span>
        </div>
        @if ($lokasiDriver)
            <span
                class="map-city"
                style="left:22px;right:auto;top:auto;bottom:20px;display:inline-flex;align-items:center;gap:4px"
            >
                <svg class="icon" aria-hidden="true" style="width:12px;height:12px">
                    <use href="#i-map-pin"></use>
                </svg>
                {{ $lokasiDriver }}
            </span>
        @endif
    </div>

    <section class="card">
        <div class="flex-between">
            <span class="pill {{ $kelasStatusPerjalanan }}">{{ $labelStatusPerjalanan }}</span>
            <small>{{ $pemesanan->kode_booking }}</small>
        </div>

        <div class="route-meta">
            <span>
                <svg class="icon" aria-hidden="true"><use href="#i-calendar"></use></svg>
                {{ $formatTanggal($jadwal->tanggal_berangkat) }}
            </span>
            <span>
                <svg class="icon" aria-hidden="true"><use href="#i-clock"></use></svg>
                {{ substr($jadwal->jam_berangkat, 0, 5) }}@if ($jadwal->jam_tiba) &ndash; {{ substr($jadwal->jam_tiba, 0, 5) }}@endif
            </span>
            <span>
                <svg class="icon" aria-hidden="true"><use href="#i-ticket"></use></svg>
                Kursi {{ $pemesanan->kursi->nomor_kursi }}
            </span>
        </div>

        @if ($driver)
            <div class="driver-card">
                <div class="avatar">{{ $inisialDriver }}</div>
                <div>
                    <h3>{{ $driver->nama_driver }}</h3>
                    <p>
                        @if ($driver->rating !== null)
                            &#9733; {{ number_format((float) $driver->rating, 1, ',', '.') }}
                            &middot;
                        @endif
                        Driver Utama
                        &middot; {{ $driver->labelKetersediaan() }}
                    </p>
                    <small>
                        @if ($armada?->jenis_kendaraan)
                            {{ $armada->jenis_kendaraan }}
                            &middot;
                        @endif
                        {{ $armada?->nama_kendaraan ?? 'Armada Travel' }}
                        @if ($armada?->plat_nomor)
                            &middot; {{ $armada->plat_nomor }}
                        @endif
                    </small>
                    @if ($driver->nomor_telepon)
                        <small style="display:block">{{ $driver->nomor_telepon }}</small>
                    @endif
                    @if ($lokasiDriver)
                        <small style="display:block">
                            Lokasi driver: {{ $lokasiDriver }}
                            @if ($trackingTerakhir?->waktu_update)
                                &middot; {{ $trackingTerakhir->waktu_update->locale('id')->translatedFormat('d M Y H:i') }}
                            @endif
                        </small>
                    @endif
                </div>
                <svg class="icon" aria-hidden="true"><use href="#i-phone"></use></svg>
            </div>
        @else
            <div class="driver-card">
                <div class="avatar">DR</div>
                <div>
                    <h3>Driver belum ditugaskan</h3>
                    <p class="muted">Operator travel akan menugaskan driver sebelum keberangkatan.</p>
                </div>
            </div>
        @endif

        @if (session('status_aksi_hubungi'))
            <div class="notice success">
                <svg class="icon" aria-hidden="true"><use href="#i-check-circle"></use></svg>
                <span>
                    {{ session('status_aksi_hubungi') }}
                    @if ($driver && $driver->nomor_telepon)
                        <a
                            class="text-link"
                            href="tel:{{ preg_replace('/[^0-9+]/', '', $driver->nomor_telepon) }}"
                        >Telepon Driver</a>
                    @endif
                </span>
            </div>
        @endif

        @if (session('error_aksi_hubungi'))
            <div class="notice danger">
                <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"></use></svg>
                <span>{{ session('error_aksi_hubungi') }}</span>
            </div>
        @endif

        <div class="button-row">
            @if ($bisaMenghubungiDriver && $tautanWhatsapp)
                <a
                    class="btn outline small"
                    href="{{ $tautanWhatsapp }}"
                    target="_blank"
                    rel="noopener"
                >
                    <svg class="icon" aria-hidden="true"><use href="#i-message-circle"></use></svg>
                    Chat
                </a>
            @else
                <button type="button" class="btn outline small" disabled>
                    <svg class="icon" aria-hidden="true"><use href="#i-message-circle"></use></svg>
                    Chat
                </button>
            @endif

            @if ($bisaMenghubungiDriver)
                <form
                    action="{{ route('buyer.tracking.hubungi', $pemesanan) }}"
                    method="POST"
                    style="flex:1;margin:0"
                >
                    @csrf
                    <button type="submit" class="btn primary small" style="width:100%">
                        <svg class="icon" aria-hidden="true"><use href="#i-phone"></use></svg>
                        Hubungi Driver
                    </button>
                </form>
            @else
                <button type="button" class="btn primary small" disabled>
                    <svg class="icon" aria-hidden="true"><use href="#i-phone"></use></svg>
                    Hubungi Driver
                </button>
            @endif
        </div>

        <div class="bill">
            <span>Penumpang</span>
            <b>{{ $pemesanan->penumpang->nama_penumpang }}</b>
        </div>
        <div class="button-row">
            <a href="{{ route('buyer.booking.success', $pemesanan) }}" class="btn outline small">
                Detail Tiket
            </a>
        </div>

        @if (! $bisaMenghubungiDriver)
            <div class="notice info">
                <svg class="icon" aria-hidden="true"><use href="#i-info"></use></svg>
                <span>
                    @if (! $pesananAktif)
                        Pesanan sudah tidak aktif sehingga kontak driver tidak dapat diproses.
                    @elseif (! $driver)
                        Driver belum ditugaskan untuk perjalanan ini.
                    @else
                        Nomor telepon driver belum tersedia.
                    @endif
                </span>
            </div>
        @endif
    </section>

    <section class="section">
        <div class="section-label">
            <h2>Status Perjalanan</h2>
        </div>

        <div class="steps">
            @foreach ($langkahPerjalanan as $index => $langkah)
                <div class="step">
                    <div
                        class="step-num"
                        @if (! $langkah['selesai']) style="background:#e3e7ef;color:#77849b" @endif
                    >{{ $index + 1 }}</div>
                    <div style="flex:1">
                        <div class="flex-between" style="gap:8px">
                            <b>{{ $langkah['judul'] }}</b>
                            @if ($langkah['selesai'])
                                <span class="pill success">Selesai</span>
                            @else
                                <span class="pill warning">Menunggu</span>
                            @endif
                        </div>
                        <p>{{ $langkah['keterangan'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="notice info">
        <svg class="icon" aria-hidden="true"><use href="#i-info"></use></svg>
        <span>Peta dan status saat ini adalah visualisasi demo, bukan pelacakan lokasi real-time.</span>
    </div>

    <a href="{{ route('buyer.tracking.index') }}" class="btn outline block">
        Kembali ke Daftar Perjalanan
    </a>
    <a href="{{ route('buyer.bookings.index') }}" class="btn outline block">
        Kembali ke Pesanan Saya
    </a>
@endsection
