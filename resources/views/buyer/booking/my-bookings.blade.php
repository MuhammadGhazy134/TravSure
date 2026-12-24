{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Pesanan Saya')
@section('user-role', 'buyer')
@section('active-nav', 'pesanan')

@section('content')
    <div class="section-heading">
        <h1>Pesanan Saya</h1>
        <p>Pantau dan kelola perjalanan Anda.</p>
    </div>

    <div class="tabs" data-tabs>
        <button class="tab active" data-tab="aktif" type="button">Aktif</button>
        <button class="tab" data-tab="riwayat" type="button">Riwayat</button>
    </div>

    <div data-panel="aktif">
        @forelse ($pesananAktif as $pemesanan)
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
                            {{ $pemesanan->jadwal->tanggal_berangkat->locale('id')->translatedFormat('d F Y') }}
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
                        <strong>Rp {{ number_format((float) $pemesanan->total_harga, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="button-row">
                    @if ($pemesanan->status_pemesanan === \App\Models\PemesananTravel::STATUS_PENDING)
                        <a href="{{ route('buyer.booking.payment', $pemesanan) }}" class="btn primary small">
                            Bayar Sekarang
                        </a>
                    @else
                        <a href="{{ route('buyer.booking.success', $pemesanan) }}" class="btn primary small">
                            Lihat Tiket
                        </a>
                    @endif

                    <a href="{{ route('buyer.booking.success', $pemesanan) }}" class="btn outline small">
                        Detail Pesanan
                    </a>

                    @if (in_array($pemesanan->status_pemesanan, [
                        \App\Models\PemesananTravel::STATUS_PENDING,
                        \App\Models\PemesananTravel::STATUS_DIKONFIRMASI,
                    ], true))
                        <a href="{{ route('buyer.reschedule.create', $pemesanan) }}" class="btn outline small">
                            Reschedule
                        </a>
                    @endif

                    <a href="{{ route('buyer.tracking.show', $pemesanan) }}" class="btn outline small">
                        <svg class="icon" aria-hidden="true"><use href="#i-map-pin"></use></svg>
                        Pantau Driver
                    </a>
                </div>
            </section>
        @empty
            <section class="card">
                <h3>Belum ada pesanan aktif</h3>
                <p class="muted">Pesanan yang sedang berjalan akan muncul di sini.</p>
                <a href="{{ route('buyer.travel.index') }}" class="btn primary block">Cari Travel</a>
            </section>
        @endforelse
    </div>

    <div data-panel="riwayat" hidden>
        @forelse ($pesananRiwayat as $pemesanan)
            <section class="card">
                <div class="flex-between">
                    <x-status-pemesanan :status="$pemesanan->status_pemesanan" />
                    <small>{{ $pemesanan->kode_booking }}</small>
                </div>

                <h3>{{ $pemesanan->jadwal->kota_asal }} → {{ $pemesanan->jadwal->kota_tujuan }}</h3>
                <p class="muted">
                    {{ $pemesanan->jadwal->tanggal_berangkat->locale('id')->translatedFormat('d F Y') }}
                    · Kursi {{ $pemesanan->kursi->nomor_kursi }}
                </p>

                <a href="{{ route('buyer.booking.success', $pemesanan) }}" class="btn outline small">Lihat Detail</a>
            </section>
        @empty
            <section class="card">
                <h3>Belum ada riwayat perjalanan</h3>
                <p class="muted">Perjalanan yang sudah selesai atau dibatalkan akan muncul di sini.</p>
            </section>
        @endforelse
    </div>
@endsection
