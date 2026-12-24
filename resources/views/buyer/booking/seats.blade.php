{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@extends('layouts.placeholder')

@section('page-title', 'Pilih Kursi')
@section('user-role', 'buyer')
@section('active-nav', 'travel')

@section('content')
    <div class="section-heading">
        <h1>Pilih Kursi</h1>
        <p>Pilih kursi yang nyaman untuk perjalanan Anda.</p>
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
            </div>

            <div class="route-bottom">
                <span>Harga tiket</span>
                <strong>Rp {{ number_format((float) $jadwal->harga_tiket, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="seat-head">
            <div>
                <strong>Layout Kursi</strong>
                <p class="muted">Pilih 1 kursi tersedia</p>
            </div>
            <span class="seat-steering">
                <svg class="icon" aria-hidden="true"><use href="#i-truck"></use></svg>
                <small>Driver</small>
            </span>
        </div>

        @if ($jumlahKursiTersedia === 0)
            <div class="notice danger">
                <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"></use></svg>
                <span>Semua kursi pada jadwal ini sudah dipesan. Silakan pilih jadwal lain.</span>
            </div>
        @else
            <form action="{{ route('buyer.booking.seats.store', $jadwal) }}" method="POST" id="seat-form">
                @csrf

                @error('id_kursi')
                    <div class="notice danger">
                        <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"></use></svg>
                        <span>{{ $message }}</span>
                    </div>
                @enderror

                <div class="seat-grid">
                    @foreach ($seats as $seat)
                        @php($tersedia = $seat->status_kursi === \App\Models\Kursi::STATUS_TERSEDIA)

                        <label class="seat {{ $tersedia ? '' : 'unavailable' }}">
                            <input
                                type="radio"
                                name="id_kursi"
                                value="{{ $seat->id_kursi }}"
                                data-nomor="{{ $seat->nomor_kursi }}"
                                @checked((int) old('id_kursi', $kursiTerpilih?->id_kursi) === (int) $seat->id_kursi)
                                @disabled(! $tersedia)
                                required
                            >
                            {{ $seat->nomor_kursi }}
                        </label>
                    @endforeach
                </div>

                <div class="seat-legend">
                    <span><i class="seat-color available"></i> Tersedia</span>
                    <span><i class="seat-color selected"></i> Dipilih</span>
                    <span><i class="seat-color unavailable"></i> Terisi</span>
                </div>

                <div class="flex-between section">
                    <div>
                        <small class="muted">Kursi pilihan</small>
                        <h3 id="selected-seat-label">Belum dipilih</h3>
                    </div>
                    <strong class="price">Rp {{ number_format((float) $jadwal->harga_tiket, 0, ',', '.') }}</strong>
                </div>

                <button
                    type="submit"
                    class="btn primary block disabled-link"
                    id="seat-continue"
                    disabled
                >
                    Pilih Kursi Ini
                </button>
            </form>

            @if ($kursiTerpilih)
                <div class="notice success">
                    <svg class="icon" aria-hidden="true"><use href="#i-info"></use></svg>
                    <span>Kursi {{ $kursiTerpilih->nomor_kursi }} terpilih.</span>
                </div>

                <a href="{{ route('buyer.booking.passenger', $jadwal) }}" class="btn primary block">
                    Lengkapi Pesanan
                    <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
                </a>
            @endif
        @endif
    </section>
@endsection

@push('page-scripts')
    <style>
        .seat { display: grid; place-items: center; position: relative; }
        .seat input[type="radio"] { position: absolute; inset: 0; margin: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
    </style>

    <script>
        const pilihKursi = (input) => {
            document.querySelectorAll('.seat').forEach((seat) => seat.classList.remove('selected'));
            input.closest('.seat').classList.add('selected');

            const label = document.getElementById('selected-seat-label');

            if (label) {
                label.textContent = 'Kursi ' + input.dataset.nomor;
            }

            const button = document.getElementById('seat-continue');

            if (button) {
                button.disabled = false;
                button.classList.remove('disabled-link');
            }
        };

        document.addEventListener('change', (event) => {
            if (event.target.matches('input[name="id_kursi"]')) {
                pilihKursi(event.target);
            }
        });

        const kursiTerpilih = document.querySelector('input[name="id_kursi"]:checked');

        if (kursiTerpilih) {
            pilihKursi(kursiTerpilih);
        }
    </script>
@endpush
