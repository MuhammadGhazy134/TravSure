@extends('layouts.placeholder')

@section('page-title', 'Pembayaran')
@section('user-role', 'buyer')
@section('active-nav', 'travel')

@section('content')
    @php
        $hargaTiket = (float) $pembayaran->harga_tiket;
        $biayaLayanan = (float) $pembayaran->biaya_layanan;
        $totalPembayaran = (float) $pembayaran->total_pembayaran;
        $metodeTerpilih = old('metode_pembayaran', array_key_first($metodePembayaran));
    @endphp

    <div class="section-heading">
        <h1>Pembayaran</h1>
        <p>Pilih metode pembayaran yang tersedia.</p>
    </div>

    <section class="card">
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
                    {{ substr($pemesanan->jadwal->jam_berangkat, 0, 5) }}
                    – {{ $pemesanan->jadwal->jam_tiba ? substr($pemesanan->jadwal->jam_tiba, 0, 5) : '—' }}
                </span>
                <span>
                    <svg class="icon" aria-hidden="true"><use href="#i-ticket"></use></svg>
                    Kursi {{ $pemesanan->kursi->nomor_kursi }}
                </span>
            </div>

            <div class="route-bottom">
                <span>Kode Booking</span>
                <strong>{{ $pemesanan->kode_booking }}</strong>
            </div>
        </div>

        <div class="total-price">
            <span>Total Pembayaran</span>
            <strong>Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</strong>
        </div>
    </section>

    <form action="{{ route('buyer.booking.pay', $pemesanan) }}" method="POST">
        @csrf

        <section class="card">
            <h3>Metode Pembayaran</h3>

            @foreach ($metodePembayaran as $metode => $deskripsi)
                <label class="method">
                    <input
                        type="radio"
                        name="metode_pembayaran"
                        value="{{ $metode }}"
                        @checked($metodeTerpilih === $metode)
                        required
                    >
                    <span class="item-icon">
                        <svg class="icon" aria-hidden="true">
                            <use href="{{ $metode === \App\Models\Pembayaran::METODE_EWALLET ? '#i-wallet' : '#i-landmark' }}"></use>
                        </svg>
                    </span>
                    <span>
                        <b>{{ $metode }}</b>
                        <small>{{ $deskripsi }}</small>
                    </span>
                </label>
            @endforeach

            @error('metode_pembayaran')
                <small class="muted">{{ $message }}</small>
            @enderror
        </section>

        <section class="card">
            <div class="bill">
                <span>Harga Tiket</span>
                <b>Rp {{ number_format($hargaTiket, 0, ',', '.') }}</b>
            </div>
            <div class="bill">
                <span>Biaya Layanan</span>
                <b>Rp {{ number_format($biayaLayanan, 0, ',', '.') }}</b>
            </div>
            <hr>
            <div class="bill total">
                <span>Total</span>
                <b>Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</b>
            </div>
        </section>

        <div class="notice info">
            <svg class="icon" aria-hidden="true"><use href="#i-info"></use></svg>
            <span>Pembayaran pada versi ini masih berupa simulasi. Tidak ada transaksi uang sebenarnya.</span>
        </div>

        <button type="submit" class="btn primary block">
            Bayar Sekarang
            <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        </button>
    </form>
@endsection
