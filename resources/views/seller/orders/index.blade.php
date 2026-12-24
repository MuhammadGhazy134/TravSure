{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Kelola Pesanan')
@section('user-role', 'seller')
@section('active-nav', 'pesanan')

@section('content')
    <div class="section-heading">
        <h1>Kelola Pesanan</h1>
        <p>Pantau dan kelola seluruh pesanan travel.</p>
    </div>

    <section class="card no-top-pad">
        <form action="{{ route('seller.orders.index') }}" method="GET" class="stack">
            @if ($filterStatus !== 'semua')
                <input type="hidden" name="status" value="{{ $filterStatus }}">
            @endif

            <label class="field">
                <span>Cari Pesanan</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-search"></use></svg>
                    <input
                        type="search"
                        name="search"
                        value="{{ $kataKunci }}"
                        maxlength="100"
                        placeholder="Kode booking atau nama penumpang"
                    >
                </div>
                @error('search')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </label>

            <button type="submit" class="btn primary block">
                Cari Pesanan
                <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
            </button>

            @if ($kataKunci !== '')
                <a
                    href="{{ route('seller.orders.index', array_filter(['status' => $filterStatus !== 'semua' ? $filterStatus : null])) }}"
                    class="btn outline block"
                >
                    Reset Pencarian
                </a>
            @endif
        </form>
    </section>

    <div class="tabs">
        @foreach (['semua' => 'Semua', 'aktif' => 'Aktif', 'pending' => 'Pending'] as $status => $label)
            <a
                class="tab {{ $filterStatus === $status ? 'active' : '' }}"
                href="{{ route('seller.orders.index', array_filter(['search' => $kataKunci !== '' ? $kataKunci : null, 'status' => $status !== 'semua' ? $status : null])) }}"
            >
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if ($kataKunci !== '')
        <p class="muted">Hasil pencarian untuk &ldquo;{{ $kataKunci }}&rdquo;.</p>
    @endif

    @if ($daftarPesanan->isEmpty())
        <section class="card">
            <h3>Pesanan tidak ditemukan</h3>
            <p class="muted">
                @if ($kataKunci !== '')
                    Tidak ada pesanan dengan kode booking atau nama penumpang tersebut.
                @elseif ($filterStatus !== 'semua')
                    Belum ada pesanan dengan status tersebut.
                @else
                    Belum ada pesanan travel untuk akun seller ini.
                @endif
            </p>
        </section>
    @else
        <p class="muted">Menampilkan {{ $daftarPesanan->total() }} pesanan.</p>

        @foreach ($daftarPesanan as $pesanan)
            <a class="list-item" href="{{ route('seller.orders.show', $pesanan) }}">
                <span class="item-icon">
                    <svg class="icon" aria-hidden="true"><use href="#i-ticket"></use></svg>
                </span>

                <span class="item-main">
                    <b>{{ $pesanan->kode_booking }} &middot; {{ $pesanan->penumpang->nama_penumpang }}</b>
                    <small>
                        {{ $pesanan->jadwal->kota_asal }} &rarr; {{ $pesanan->jadwal->kota_tujuan }}
                        &middot; {{ $pesanan->jadwal->tanggal_berangkat->locale('id')->translatedFormat('d M Y') }}
                    </small>
                    <small>
                        Kursi {{ $pesanan->kursi->nomor_kursi }}
                        &middot; Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                    </small>
                </span>

                <span class="item-right">
                    <x-status-pemesanan :status="$pesanan->status_pemesanan" />
                </span>
            </a>
        @endforeach

        <div class="section">
            {{ $daftarPesanan->links() }}
        </div>
    @endif
@endsection
