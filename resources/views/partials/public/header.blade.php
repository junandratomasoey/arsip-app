@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Perpustakaan', 'route' => 'public.library.index', 'active' => request()->routeIs('public.library.*')],
    ];
@endphp
<header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur supports-[backdrop-filter]:bg-white/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
            <img src="{{ asset('images/logo-kemenpu.png') }}" alt="Kementerian Pekerjaan Umum" class="h-8 sm:h-9 w-auto shrink-0">
            <span class="hidden md:block h-8 w-px bg-slate-200"></span>
            <span class="hidden md:block leading-tight min-w-0">
                <span class="block text-sm font-extrabold text-pu-navy tracking-tight">SIARPU NT II</span>
                <span class="block text-[11px] text-slate-500 truncate">Arsip Digital Dokumen Pekerjaan · BBWS NT II</span>
            </span>
        </a>

        <nav class="flex items-center gap-1 sm:gap-2">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}" @if ($item['route'] !== 'home') wire:navigate @endif
                   @class([
                       'hidden sm:inline-flex rounded-full px-3.5 py-2 text-sm font-semibold transition',
                       'bg-pu-navy-50 text-pu-navy' => $item['active'],
                       'text-slate-600 hover:text-pu-navy hover:bg-slate-100' => ! $item['active'],
                   ])>{{ $item['label'] }}</a>
            @endforeach
            @if (Route::has('login'))
                @auth
                    <a href="{{ route('dashboard') }}" class="pu-btn !px-4 !py-2">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="pu-btn !px-4 !py-2">Masuk</a>
                @endauth
            @endif
        </nav>
    </div>
</header>
