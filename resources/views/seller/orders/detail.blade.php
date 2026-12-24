{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Detail Pesanan')
@section('user-role', 'seller')
@section('active-nav', 'pesanan')

@section('content')
    @php
        $pembayaran = $pemesanan->pembayaran;
        $penugasan = $pemesanan->penugasanDriver;
        $totalPembayaran = $pembayaran?->total_pembayaran ?? $pemesanan->total_harga;
    @endphp

    <div class="section-heading">
        <h1>Detail Pesanan</h1>
        <p>Informasi lengkap pemesanan penumpang.</p>
    </div>

    <section class="card">
        <div class="flex-between">
            <b>{{ $pemesanan->kode_booking }}</b>
            <x-status-pemesanan :status="$pemesanan->status_pemesanan" />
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
                    {{ $pemesanan->jadwal->tanggal_berangkat->locale('id')->translatedFormat('l, d F Y') }}
                </span>
                <span>
                    <svg class="icon" aria-hidden="true"><use href="#i-clock"></use></svg>
                    {{ substr($pemesanan->jadwal->jam_berangkat, 0, 5) }}@if ($pemesanan->jadwal->jam_tiba)&ndash;{{ substr($pemesanan->jadwal->jam_tiba, 0, 5) }}@endif
                </span>
            </div>

            <div class="route-bottom">
                <span>Total Harga</span>
                <strong>Rp {{ number_format((float) $pemesanan->total_harga, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="bill">
            <span>Nama Penumpang</span>
            <b>{{ $pemesanan->penumpang->nama_penumpang }}</b>
        </div>
        <div class="bill">
            <span>Nomor Telepon</span>
            <b>{{ $pemesanan->penumpang->nomor_telepon ?: '-' }}</b>
        </div>
        <div class="bill">
            <span>Email</span>
            <b>{{ $pemesanan->penumpang->email ?: '-' }}</b>
        </div>
        <div class="bill">
            <span>Status Penumpang</span>
            <b>{{ ucfirst($pemesanan->penumpang->status_penumpang) }}</b>
        </div>
        <div class="bill">
            <span>Kursi</span>
            <b>{{ $pemesanan->kursi->nomor_kursi }}</b>
        </div>
        <div class="bill">
            <span>Titik Jemput</span>
            <b>{{ $pemesanan->titik_jemput ?: '-' }}</b>
        </div>
        <div class="bill">
            <span>Titik Antar</span>
            <b>{{ $pemesanan->titik_antar ?: '-' }}</b>
        </div>
        @if ($pemesanan->catatan)
            <div class="bill">
                <span>Catatan</span>
                <b>{{ $pemesanan->catatan }}</b>
            </div>
        @endif
        <div class="bill">
            <span>Metode Pembayaran</span>
            <b>{{ $pembayaran?->metode_pembayaran ?? '-' }}</b>
        </div>
        <div class="bill">
            <span>Status Pembayaran</span>
            <b>{{ $pembayaran ? ucfirst($pembayaran->status_pembayaran) : 'Belum dibayar' }}</b>
        </div>

        <hr>

        <div class="bill">
            <span>Harga Tiket</span>
            <b>Rp {{ number_format((float) $pemesanan->total_harga, 0, ',', '.') }}</b>
        </div>
        @if ($pembayaran)
            <div class="bill">
                <span>Biaya Layanan</span>
                <b>Rp {{ number_format((float) $pembayaran->biaya_layanan, 0, ',', '.') }}</b>
            </div>
        @endif
        <div class="bill total">
            <span>Total Pembayaran</span>
            <b>Rp {{ number_format((float) $totalPembayaran, 0, ',', '.') }}</b>
        </div>
    </section>

    <section class="card">
        <div class="flex-between">
            <h3>Driver &amp; Kendaraan</h3>
            @if ($penugasan)
                <span class="pill success">{{ ucfirst($penugasan->status_penugasan) }}</span>
            @endif
        </div>

        @if ($penugasan?->driver)
            <div class="bill">
                <span>Nama Driver</span>
                <b>{{ $penugasan->driver->nama_driver }}</b>
            </div>
            <div class="bill">
                <span>Kode Driver</span>
                <b>{{ $penugasan->driver->kode_driver }}</b>
            </div>
            <div class="bill">
                <span>Nomor Telepon</span>
                <b>{{ $penugasan->driver->nomor_telepon ?: '-' }}</b>
            </div>
            <div class="bill">
                <span>Status Driver</span>
                <b>{{ ucfirst($penugasan->driver->status_ketersediaan) }}</b>
            </div>

            @if ($penugasan->armada)
                <hr>
                <div class="bill">
                    <span>Kendaraan</span>
                    <b>
                        {{ $penugasan->armada->nama_kendaraan }}
                        @if ($penugasan->armada->jenis_kendaraan)
                            ({{ $penugasan->armada->jenis_kendaraan }})
                        @endif
                    </b>
                </div>
                <div class="bill">
                    <span>Plat Nomor</span>
                    <b>{{ $penugasan->armada->plat_nomor }}</b>
                </div>
            @endif
        @else
            <p class="muted">Driver belum ditugaskan untuk pesanan ini.</p>
        @endif
    </section>

    <section class="section">
        <a class="btn primary block" href="{{ url('/preview/seller/drivers/assign') }}">
            {{ $penugasan?->driver ? 'Atur Penugasan Driver' : 'Tugaskan Driver' }}
        </a>
        <a class="btn outline block" href="{{ route('seller.orders.index') }}">
            Kembali ke Daftar
        </a>
    </section>
@endsection
