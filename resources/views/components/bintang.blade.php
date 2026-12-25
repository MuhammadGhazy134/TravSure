{{-- 5026241150_Muhammad Rafi Aryandono_Melihat Testimoni --}}
{{-- 5026241150_Muhammad Rafi Aryandono_Mengelola Testimoni --}}
@props(['nilai' => 0])

@php
    // Bintang terisi sesuai nilai, termasuk setengah. Contoh: 4.5 -> 90%.
    $persen = max(0, min(100, (float) $nilai / 5 * 100));
@endphp

<span role="img" aria-label="Rating {{ $nilai }} dari 5" {{ $attributes->style([
    'display: inline-block',
    'color: transparent',
    'white-space: nowrap',
    "background-image: linear-gradient(90deg, #edbb45 {$persen}%, #d5d9e4 {$persen}%)",
    '-webkit-background-clip: text',
    'background-clip: text',
]) }}>★★★★★</span>