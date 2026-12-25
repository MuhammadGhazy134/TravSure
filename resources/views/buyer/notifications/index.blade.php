{{-- Pakai template utama, isi role "buyer" biar sidebar yang muncul sidebar buyer --}}
@extends('layouts.placeholder')
@section('page-title', 'Notifikasi')
@section('user-role', 'buyer')
@section('active-nav', 'notifikasi')

@section('content')
<div class="section-heading"><h1>Notifikasi</h1></div>

{{-- Tab filter: tiap link klik request ulang ke NotificationController
     dengan query ?filter=semua / transaksi / perjalanan --}}
<div class="tabs" data-tabs>
    <a class="tab {{ ($filter ?? 'semua') === 'semua' ? 'active' : '' }}"
       href="{{ route('buyer.notifications', ['filter' => 'semua']) }}">Semua</a>
    <a class="tab {{ ($filter ?? '') === 'transaksi' ? 'active' : '' }}"
       href="{{ route('buyer.notifications', ['filter' => 'transaksi']) }}">Transaksi</a>
    <a class="tab {{ ($filter ?? '') === 'perjalanan' ? 'active' : '' }}"
       href="{{ route('buyer.notifications', ['filter' => 'perjalanan']) }}">Perjalanan</a>
</div>

{{-- $notifikasi dikirim dari controller, isinya data notifikasi
     punya buyer yang lagi login saja --}}
@forelse ($notifikasi as $item)
    @php
        $pratinjau = ($pratinjauPerjalanan ?? collect())->get($item->id_pemesanan);
        $driverPratinjau = $pratinjau?->penugasanDriver?->driver;
        $armadaPratinjau = $pratinjau?->penugasanDriver?->armada ?? $pratinjau?->jadwal?->armada;
        $lokasiDriver = $pratinjau?->perjalanan?->tripTracking?->first()?->lokasi
            ?? $driverPratinjau?->lokasi_terkini;
    @endphp

    <div class="notif-card">
        <span class="notif-icon">
            <svg class="icon" aria-hidden="true"><use href="#i-bell"></use></svg>
        </span>
        <div class="notif-body">
            <span class="badge">{{ $pratinjau ? 'Perjalanan' : $item->kategori_label }}</span>
            <b>{{ $item->judul }}</b>
            <p>{{ $item->isi_pesan }}</p>
            @if ($item->estimasi_kedatangan)
                <small>Estimasi: {{ $item->estimasi_kedatangan }}</small>
            @endif

            {{-- Melacak Perjalanan: notifikasi perjalanan aktif menampilkan
                 pratinjau driver dan tautan ke Halaman Pantau Driver. --}}
            @if ($pratinjau)
                @if ($driverPratinjau)
                    <small>
                        Driver: {{ $driverPratinjau->nama_driver }}
                        @if ($driverPratinjau->rating !== null)
                            &middot; &#9733; {{ number_format((float) $driverPratinjau->rating, 1, ',', '.') }}
                        @endif
                        @if ($armadaPratinjau)
                            &middot;
                            @if ($armadaPratinjau->jenis_kendaraan)
                                {{ $armadaPratinjau->jenis_kendaraan }}
                            @endif
                            {{ $armadaPratinjau->nama_kendaraan }}
                            @if ($armadaPratinjau->plat_nomor)
                                &middot; {{ $armadaPratinjau->plat_nomor }}
                            @endif
                        @endif
                    </small>
                @endif

                @if ($lokasiDriver)
                    <div class="mini-map">
                        <svg class="icon" aria-hidden="true"><use href="#i-map-pin"></use></svg>
                        {{ $lokasiDriver }}
                    </div>
                @endif

                <a class="btn primary small" href="{{ route('buyer.tracking.show', $pratinjau) }}">
                    Pantau Perjalanan
                </a>

            {{-- Sesuai storyboard: kartu notifikasi transaksi punya
                 tautan ke halaman pesanan terkait --}}
            @elseif ($item->id_pemesanan)
                <a class="btn outline small" href="{{ route('buyer.bookings.index') }}">
                    Lihat Pesanan
                </a>
            @endif
        </div>
    </div>
@empty
    {{-- Tampil kalau buyer ini belum punya notifikasi sama sekali --}}
    <p>Belum ada notifikasi.</p>
@endforelse
@endsection
