<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Perpustakaan Digital Arsip Pekerjaan - BBWS NT II</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased pu-page-bg text-slate-800">
        <div class="min-h-screen flex flex-col">
            @include('partials.public.header')

            @if (isset($header))
                <div class="relative overflow-hidden border-b border-slate-200/70 bg-gradient-to-br from-white via-white to-pu-navy-50">
                    <div class="pointer-events-none absolute -right-10 -top-16 h-56 w-56 rounded-full bg-pu-gold/10 blur-2xl pu-float" aria-hidden="true"></div>
                    <x-pu-wave class="bottom-0 h-12" />
                    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-12 anim-up">
                        {{ $header }}
                    </div>
                </div>
            @endif

            <main class="flex-1">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    {{ $slot }}
                </div>
            </main>

            @include('partials.public.footer')
        </div>

        @stack('scripts')
    </body>
</html>
