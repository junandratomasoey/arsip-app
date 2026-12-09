@props(['tone' => 'light', 'fade' => true])
{{-- Dua lapis ombak bergerak pelan. tone: light (di atas latar terang) / dark (di atas navy). --}}
@php
    [$back, $front] = $tone === 'dark'
        ? ['rgba(138,157,201,0.14)', 'rgba(255,255,255,0.07)']
        : ['rgba(32,51,104,0.05)', 'rgba(32,51,104,0.07)'];
    $path = 'M0 40 C 120 10, 240 70, 360 40 S 600 10, 720 40 S 960 70, 1080 40 S 1320 10, 1440 40 V 100 H 0 Z';
@endphp
<div {{ $attributes->merge(['class' => 'pointer-events-none absolute inset-x-0 overflow-hidden']) }}
    @if ($fade) style="-webkit-mask-image: linear-gradient(to bottom, #000 35%, transparent); mask-image: linear-gradient(to bottom, #000 35%, transparent);" @endif
    aria-hidden="true">
    <svg class="pu-wave pu-wave--slow" viewBox="0 0 2880 100" preserveAspectRatio="none">
        <path fill="{{ $back }}" d="{{ $path }}" transform="translate(0 6)"/>
        <path fill="{{ $back }}" d="{{ $path }}" transform="translate(1440 6)"/>
    </svg>
    <svg class="pu-wave" viewBox="0 0 2880 100" preserveAspectRatio="none">
        <path fill="{{ $front }}" d="{{ $path }}" transform="translate(0 22)"/>
        <path fill="{{ $front }}" d="{{ $path }}" transform="translate(1440 22)"/>
    </svg>
</div>
