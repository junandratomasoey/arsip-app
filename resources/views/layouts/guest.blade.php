<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-800 antialiased">
        <div class="min-h-screen grid lg:grid-cols-2">
            {{-- Panel kiri: identitas (layar lebar saja) --}}
            <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-pu-navy p-12 text-white">
                <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-pu-navy-300/20 blur-3xl pu-float" aria-hidden="true"></div>
                <div class="pointer-events-none absolute left-16 top-1/3 h-3 w-3 rounded-full bg-pu-gold/70 pu-float" style="--d: 600ms" aria-hidden="true"></div>
                <div class="pointer-events-none absolute right-24 top-1/2 h-2 w-2 rounded-full bg-white/50 pu-float" style="--d: 1400ms; --float-speed: 9s" aria-hidden="true"></div>
                <x-pu-wave tone="dark" :fade="false" class="bottom-0 h-40" />

                <a href="/" class="relative inline-flex w-fit items-center gap-3 rounded-xl bg-white px-4 py-3 anim-up">
                    <img src="{{ asset('images/logo-kemenpu.png') }}" alt="Kementerian Pekerjaan Umum" class="h-9 w-auto">
                </a>

                <div class="relative max-w-md">
                    <img src="{{ asset('images/logo-pu-mark-192.png') }}" alt="" class="h-16 w-16 rounded-xl ring-1 ring-white/20 pu-pulse">
                    <h1 class="mt-6 text-4xl font-extrabold tracking-tight leading-tight anim-up" style="--d: 120ms">
                        SIARPU <span class="text-pu-gold">NT II</span>
                    </h1>
                    <p class="mt-3 text-white/70 anim-up" style="--d: 220ms">
                        Sistem Arsip Digital Dokumen Pekerjaan Balai Besar Wilayah Sungai Nusa Tenggara II.
                    </p>
                </div>

                <p class="relative text-xs text-white/50">&copy; {{ now()->year }} BBWS Nusa Tenggara II · Kementerian Pekerjaan Umum</p>
            </aside>

            {{-- Panel kanan: formulir --}}
            <main class="relative flex flex-col items-center justify-center pu-page-bg px-6 py-10">
                <a href="/" class="lg:hidden mb-8 anim-up">
                    <img src="{{ asset('images/logo-kemenpu.png') }}" alt="Kementerian Pekerjaan Umum" class="h-10 w-auto">
                </a>

                <div class="w-full sm:max-w-md pu-card px-6 py-7 sm:px-8 anim-up" style="--d: 100ms">
                    {{ $slot }}
                </div>

                <a href="/" class="mt-6 text-sm text-slate-500 hover:text-pu-navy">&larr; Kembali ke beranda</a>
            </main>
        </div>
    </body>
</html>
