{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Pilih Jadwal Baru')
@section('user-role', 'buyer')
@section('active-nav', 'pesanan')

@section('content')
    @php
        $formatTanggal = fn ($tanggal) => \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y');
    @endphp

    <div class="section-heading">
        <h1>Reschedule Trip</h1>
        <p>Pilih perjalanan yang masih tersedia untuk tanggal {{ $formatTanggal($tanggalBaru) }}.</p>
    </div>

    @if ($jadwalTersedia->isEmpty())
        <section class="card">
            <h3>Jadwal tidak tersedia</h3>
            <p class="muted">Tidak ada jadwal dengan kursi tersedia pada kriteria yang dipilih. Silakan ubah tanggal atau jam keberangkatan.</p>
        </section>

        <a href="{{ route('buyer.reschedule.create', $pemesanan) }}" class="btn primary block">Ubah Kriteria</a>
    @else
        <p class="muted">Menampilkan {{ $jadwalTersedia->count() }} jadwal tersedia.</p>

        @foreach ($jadwalTersedia as $jadwal)
            @php $sisaKursi = (int) $jadwal->kursi_tersedia_count; @endphp

            <section class="card">
                <div class="flex-between">
                    <b>
                        {{ substr($jadwal->jam_berangkat, 0, 5) }}
                        @if ($jadwal->jam_tiba)
                            &ndash; {{ substr($jadwal->jam_tiba, 0, 5) }}
                        @endif
                    </b>
                    <span class="pill {{ $sisaKursi > 3 ? 'success' : 'danger' }}">
                        {{ $sisaKursi }} Seats left
                    </span>
                </div>

                <p class="muted">
                    {{ $jadwal->kota_asal }} &rarr; {{ $jadwal->kota_tujuan }}
                    &middot; {{ $formatTanggal($jadwal->tanggal_berangkat) }}
                    &middot; {{ $jadwal->armada?->nama_kendaraan ?? 'Armada Travel' }}
                </p>

                <div class="bill">
                    <span>Harga Tiket Baru</span>
                    <b>Rp {{ number_format((float) $jadwal->harga_tiket, 0, ',', '.') }}</b>
                </div>
                <div class="bill">
                    <span>Biaya Tambahan</span>
                    <b>Rp {{ number_format((float) $jadwal->biaya_tambahan, 0, ',', '.') }}</b>
                </div>

                <form action="{{ route('buyer.reschedule.price', $pemesanan) }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_jadwal_baru" value="{{ $jadwal->id_jadwal }}">
                    <input type="hidden" name="alasan" value="{{ $alasan }}">
                    <button type="submit" class="btn outline small">
                        Pilih Jadwal
                        <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </button>
                </form>
            </section>
        @endforeach

        <div class="notice info">
            <svg class="icon" aria-hidden="true"><use href="#i-info"></use></svg>
            <span>Ketersediaan kursi dihitung dari data kursi pada jadwal yang dipilih.</span>
        </div>

        <a href="{{ route('buyer.reschedule.create', $pemesanan) }}" class="btn outline block">Ubah Kriteria</a>
    @endif
@endsection
