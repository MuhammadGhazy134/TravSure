@extends('layouts.placeholder')
@section('page-title', 'Tulis Testimoni')
@section('user-role', 'buyer')
@section('active-nav', 'profil')
@section('content')
<div class="section-heading">
    <h1>Berikan Testimoni</h1>
    <p>Bagikan pengalaman perjalanan Anda.</p>
</div>

@if ($errors->any())
    <div class="notice danger">
        <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"></use></svg>
        <span>@foreach ($errors->all() as $error){{ $error }}<br>@endforeach</span>
    </div>
@endif

@if ($pemesanan->isEmpty())
    <section class="card">
        <h3>Belum ada perjalanan untuk diulas</h3>
        <p class="muted">Testimoni bisa diberikan setelah perjalananmu selesai, dan setiap perjalanan hanya bisa diulas satu kali.</p>
    </section>
    <a class="btn outline block" href="{{ route('buyer.testimoni.index') }}">Kembali ke Testimoni</a>
@else
    <form method="POST" action="{{ route('buyer.testimoni.store') }}" enctype="multipart/form-data">
        @csrf

        <section class="card">
            <label class="field">
                <span>Pilih Perjalanan</span>
                <select name="id_pemesanan" required>
                    @foreach ($pemesanan as $p)
                        <option value="{{ $p->id_pemesanan }}" @selected(old('id_pemesanan', $dipilih) == $p->id_pemesanan)>
                            {{ $p->kode_booking }} · {{ $p->kota_asal }} → {{ $p->kota_tujuan }} ({{ \Illuminate\Support\Carbon::parse($p->tanggal_berangkat)->translatedFormat('d M Y') }})
                        </option>
                    @endforeach
                </select>
            </label>
        </section>

        <section class="card">
            <h3>Bagaimana pengalaman Anda?</h3>
            <div class="star-input" data-star-rating data-value="{{ old('rating') }}">
                @for ($i = 1; $i <= 5; $i++)
                    <button type="button" data-rate="{{ $i }}" class="{{ old('rating') >= $i ? 'active' : '' }}" aria-label="{{ $i }} bintang">★</button>
                @endfor
            </div>
            <input type="hidden" name="rating" id="rating-input" value="{{ old('rating') }}">
            <small class="muted">Pilih 1–5 bintang.</small>

            <label class="field" style="margin-top:14px">
                <span>Tulis Ulasan</span>
                <textarea name="teks_testimoni" rows="4" maxlength="1000" placeholder="Ceritakan pengalamanmu...">{{ old('teks_testimoni') }}</textarea>
            </label>

            <label class="field" style="margin-top:14px">
                <span>Foto Perjalanan (opsional, maks. 2 MB)</span>
                <input type="file" name="foto_perjalanan" accept="image/png,image/jpeg,image/webp">
            </label>

            <button type="submit" class="btn primary block">Kirim Testimoni</button>
        </section>
    </form>
    <a class="btn outline block" href="{{ route('buyer.testimoni.index') }}">Batal</a>
@endif
@endsection

@push('page-scripts')
<script>
    // Salin nilai bintang yang dipilih ke input hidden "rating"
    document.addEventListener('click', function (e) {
        const star = e.target.closest('[data-rate]');
        if (!star) return;
        const input = document.getElementById('rating-input');
        if (input) input.value = star.dataset.rate;
    });
</script>
@endpush