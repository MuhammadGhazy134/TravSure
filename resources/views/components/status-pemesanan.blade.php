{{-- Dikerjakan oleh Muhammad Ghazy (134) --}}
@props(['status'])

@php
    $label = match ($status) {
        \App\Models\PemesananTravel::STATUS_PENDING => 'Menunggu Pembayaran',
        \App\Models\PemesananTravel::STATUS_DIKONFIRMASI => 'Dikonfirmasi',
        \App\Models\PemesananTravel::STATUS_SELESAI => 'Selesai',
        \App\Models\PemesananTravel::STATUS_DIBATALKAN => 'Dibatalkan',
        default => ucfirst($status),
    };

    $kelas = match ($status) {
        \App\Models\PemesananTravel::STATUS_PENDING => 'warning',
        \App\Models\PemesananTravel::STATUS_DIKONFIRMASI => 'success',
        \App\Models\PemesananTravel::STATUS_DIBATALKAN => 'danger',
        default => 'blue',
    };
@endphp

<span {{ $attributes->merge(['class' => 'pill '.$kelas]) }}>{{ $label }}</span>
