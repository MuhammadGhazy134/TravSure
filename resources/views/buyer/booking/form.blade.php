{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Formulir Booking')
@section('user-role', 'buyer')
@section('active-nav', 'travel')

@section('content')
    <div class="section-heading">
        <h1>Data Pemesanan</h1>
        <p>Lengkapi identitas penumpang.</p>
    </div>

    <section class="card">
        <div class="route-box">
            <div class="route-line">
                <div>
                    <strong>{{ $jadwal->kota_asal }}</strong>
                    <small>Kota Asal</small>
                </div>
                <div class="route-middle">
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
                <span>
                    <svg class="icon" aria-hidden="true"><use href="#i-ticket"></use></svg>
                    Kursi {{ $kursi->nomor_kursi }}
                </span>
            </div>

            <div class="route-bottom">
                <span>Harga tiket</span>
                <strong>Rp {{ number_format((float) $jadwal->harga_tiket, 0, ',', '.') }}</strong>
            </div>
        </div>
    </section>

    <section class="card">
        <form action="{{ route('buyer.booking.store', $jadwal) }}" method="POST" class="stack">
            @csrf
            <input type="hidden" name="id_kursi" value="{{ old('id_kursi', $kursi->id_kursi) }}">

            <label class="field">
                <span>Nama Penumpang</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-user"></use></svg>
                    <input
                        type="text"
                        name="nama_penumpang"
                        value="{{ old('nama_penumpang', $namaBuyer) }}"
                        maxlength="150"
                        placeholder="Nama sesuai identitas"
                        required
                    >
                </div>
                @error('nama_penumpang')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </label>

            <label class="field">
                <span>Nomor Telepon</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-phone"></use></svg>
                    <input
                        type="tel"
                        name="nomor_telepon"
                        value="{{ old('nomor_telepon', $nomorHpBuyer) }}"
                        maxlength="25"
                        placeholder="08xxxxxxxxxx"
                        required
                    >
                </div>
                @error('nomor_telepon')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </label>

            <label class="field">
                <span>Email</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-mail"></use></svg>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $emailBuyer) }}"
                        maxlength="150"
                        placeholder="nama@email.com"
                        required
                    >
                </div>
                @error('email')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </label>

            <label class="field">
                <span>Titik Jemput</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-map-pin"></use></svg>
                    <input
                        type="text"
                        name="titik_jemput"
                        value="{{ old('titik_jemput', $jadwal->titik_keberangkatan) }}"
                        maxlength="255"
                        placeholder="Masukkan titik jemput"
                        required
                    >
                </div>
                @error('titik_jemput')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </label>

            <label class="field">
                <span>Titik Antar</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-flag"></use></svg>
                    <input
                        type="text"
                        name="titik_antar"
                        value="{{ old('titik_antar', $jadwal->kota_tujuan) }}"
                        maxlength="255"
                        placeholder="Masukkan titik antar"
                        required
                    >
                </div>
                @error('titik_antar')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </label>

            <label class="field">
                <span>Catatan untuk Driver</span>
                <textarea name="catatan" rows="4" maxlength="500" placeholder="Catatan opsional">{{ old('catatan') }}</textarea>
                @error('catatan')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </label>

            <label class="check-row">
                <input type="checkbox" name="setuju" value="1" @checked(old('setuju')) required>
                <span>Saya menyetujui detail pemesanan dan ketentuan perjalanan.</span>
            </label>
            @error('setuju')
                <small class="muted">{{ $message }}</small>
            @enderror

            @error('id_kursi')
                <div class="notice danger">
                    <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"></use></svg>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            <button type="submit" class="btn primary block">
                Lanjut ke Pembayaran
                <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
            </button>

            <a href="{{ route('buyer.booking.seats', $jadwal) }}" class="btn outline block">
                Ganti Kursi
            </a>
        </form>
    </section>
@endsection
