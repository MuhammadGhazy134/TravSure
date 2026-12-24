{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Cari Jadwal Travel')
@section('user-role', 'buyer')
@section('active-nav', 'travel')

@section('content')
    <div class="section-heading">
        <h1>Cari Perjalanan</h1>
        <p>Temukan jadwal travel sesuai kebutuhan Anda.</p>
    </div>

    <section class="card no-top-pad">
        <form action="{{ route('buyer.travel.index') }}" method="GET" class="stack">
            <label class="field">
                <span>Kota Asal</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-map-pin"></use></svg>
                    <input
                        type="text"
                        name="asal"
                        value="{{ old('asal', $filters['asal']) }}"
                        maxlength="100"
                        placeholder="Contoh: Surabaya"
                    >
                </div>
                @error('asal')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </label>

            <label class="field">
                <span>Kota Tujuan</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-map-pin"></use></svg>
                    <input
                        type="text"
                        name="tujuan"
                        value="{{ old('tujuan', $filters['tujuan']) }}"
                        maxlength="100"
                        placeholder="Contoh: Malang"
                    >
                </div>
                @error('tujuan')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </label>

            <label class="field">
                <span>Tanggal Berangkat</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-calendar"></use></svg>
                    <input
                        type="date"
                        name="tanggal"
                        value="{{ old('tanggal', $filters['tanggal']) }}"
                    >
                </div>
                @error('tanggal')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </label>

            <label class="field">
                <span>Tanggal Pulang (opsional)</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-calendar"></use></svg>
                    <input
                        type="date"
                        name="tanggal_pulang"
                        value="{{ old('tanggal_pulang', $filters['tanggal_pulang']) }}"
                    >
                </div>
                @error('tanggal_pulang')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </label>

            <label class="field">
                <span>Jumlah Penumpang</span>
                <div class="field-control">
                    <svg class="icon" aria-hidden="true"><use href="#i-user"></use></svg>
                    <input
                        type="number"
                        name="jumlah_penumpang"
                        min="1"
                        max="10"
                        value="{{ old('jumlah_penumpang', $filters['jumlah_penumpang']) }}"
                    >
                </div>
                @error('jumlah_penumpang')
                    <small class="muted">{{ $message }}</small>
                @enderror
            </label>

            <button type="submit" class="btn primary block">
                Tampilkan Jadwal
                <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
            </button>

            @if ($filters['asal'] !== '' || $filters['tujuan'] !== '' || $filters['tanggal'] !== '' || $filters['tanggal_pulang'] !== '' || $filters['jumlah_penumpang'] > 1)
                <a href="{{ route('buyer.travel.index') }}" class="btn outline block">Reset Pencarian</a>
            @endif
        </form>
    </section>

    <section class="section">
        <div class="section-label">
            <h2>Jadwal Tersedia</h2>
        </div>

        @if ($schedules->isEmpty())
            <section class="card">
                <h3>Jadwal belum tersedia</h3>
                <p class="muted">
                    @if ($filters['asal'] !== '' || $filters['tujuan'] !== '' || $filters['tanggal'] !== '' || $filters['tanggal_pulang'] !== '' || $filters['jumlah_penumpang'] > 1)
                        Tidak ditemukan jadwal dengan kriteria pencarian tersebut. Coba ubah kota atau tanggal keberangkatan.
                    @else
                        Saat ini belum ada jadwal keberangkatan dengan kursi yang tersedia.
                    @endif
                </p>
            </section>
        @else
            <p class="muted">Menampilkan {{ $schedules->total() }} jadwal yang memiliki kursi tersedia.</p>

            @foreach ($schedules as $schedule)
                <section class="card ticket-card">
                    <div class="flex-between">
                        <span class="pill success">{{ $schedule->kursi_tersedia }} kursi tersedia</span>
                        <small class="muted">{{ $schedule->nama_seller }}</small>
                    </div>

                    <div class="ticket-times">
                        <strong>{{ substr($schedule->jam_berangkat, 0, 5) }}</strong>
                        <span class="ticket-connector">
                            ────
                            <svg class="icon" aria-hidden="true"><use href="#i-bus"></use></svg>
                            ────
                        </span>
                        <strong>{{ $schedule->jam_tiba ? substr($schedule->jam_tiba, 0, 5) : '—' }}</strong>
                    </div>

                    <div class="flex-between muted">
                        <span>{{ $schedule->kota_asal }} → {{ $schedule->kota_tujuan }}</span>
                        <span>{{ \Illuminate\Support\Carbon::parse($schedule->tanggal_berangkat)->format('d/m/Y') }}</span>
                    </div>

                    <hr>

                    <div class="flex-between">
                        <div>
                            <small class="muted">Armada</small>
                            <div>{{ $schedule->nama_kendaraan }}</div>
                            @if ($schedule->jenis_kendaraan)
                                <small class="muted">{{ $schedule->jenis_kendaraan }}</small>
                            @endif
                        </div>
                        <div class="text-right">
                            <small class="muted">Harga tiket</small>
                            <div class="price">Rp {{ number_format((float) $schedule->harga_tiket, 0, ',', '.') }}</div>
                        </div>
                    </div>

                    <a
                        href="{{ route('buyer.booking.detail', $schedule->id_jadwal) }}"
                        class="btn primary block"
                    >
                        Pilih Jadwal
                        <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                    </a>
                </section>
            @endforeach

            <div class="section">
                {{ $schedules->links() }}
            </div>
        @endif
    </section>
@endsection
