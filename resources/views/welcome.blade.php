<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SIARPU NT II - Sistem Arsip Digital Dokumen Pekerjaan</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased pu-page-bg text-slate-800">
        <div class="min-h-screen flex flex-col">
            @include('partials.public.header')

            <main class="flex-1">
                <section class="relative overflow-hidden">
                    {{-- Hiasan latar: bulatan lembut, titik melayang, ombak --}}
                    <div class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-pu-navy/5 blur-2xl pu-float" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute right-0 -top-20 h-96 w-96 rounded-full bg-pu-gold/10 blur-3xl pu-float" style="--d: 900ms; --float-speed: 9s" aria-hidden="true"></div>
                    <span class="pointer-events-none absolute left-[46%] top-24 h-2.5 w-2.5 rounded-full bg-pu-gold pu-float hidden lg:block" style="--d: 400ms" aria-hidden="true"></span>
                    <span class="pointer-events-none absolute left-[40%] bottom-40 h-2 w-2 rounded-full bg-pu-navy-300 pu-float hidden lg:block" style="--d: 1200ms; --float-speed: 8s" aria-hidden="true"></span>
                    <x-pu-wave class="bottom-0 h-24" />

                    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-24 lg:pt-16 lg:pb-28 grid grid-cols-1 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)] gap-10 lg:gap-14 items-start">
                        {{-- Kiri: judul, cari, statistik --}}
                        <div class="pu-card min-w-0 p-6 sm:p-8 lg:p-10">
                            <div class="flex items-center gap-3 anim-up">
                                <img src="{{ asset('images/logo-pu-mark-192.png') }}" alt="" class="h-11 w-11 rounded-lg">
                                <div class="leading-tight">
                                    <p class="text-lg font-extrabold tracking-tight text-pu-navy">SIARPU <span class="text-pu-gold-600">NT II</span></p>
                                    <p class="text-[11px] text-slate-500">Balai Besar Wilayah Sungai Nusa Tenggara II</p>
                                </div>
                            </div>

                            <p class="mt-8 pu-badge anim-up" style="--d: 80ms">
                                <span class="h-1.5 w-1.5 rounded-full bg-pu-gold pu-pulse"></span>
                                Arsip Digital Dokumen Pekerjaan
                            </p>

                            <h1 class="mt-4 text-3xl sm:text-4xl lg:text-[2.6rem] font-extrabold tracking-tight leading-[1.15] text-slate-900 anim-up" style="--d: 140ms">
                                <span class="block">Satu pintu untuk</span>
                                <span class="block">
                                    <span class="relative inline-block text-pu-navy-400">
                                        <span class="pu-rotator" data-rotate-words='["arsip pekerjaan","dokumen teknis","laporan & DED","kontrak & gambar"]'>arsip pekerjaan</span>
                                        <span class="absolute -bottom-1 left-0 h-1.5 w-full rounded-full bg-pu-gold/70" aria-hidden="true"></span>
                                    </span>
                                </span>
                                <span class="block">sumber daya air NTT</span>
                            </h1>

                            <p class="mt-5 max-w-xl text-[15px] leading-relaxed text-slate-600 anim-up" style="--d: 200ms">
                                SIARPU NT II menghimpun dokumen pekerjaan BBWS Nusa Tenggara II dalam satu arsip digital: dari survei dan desain, kontrak, hingga laporan pelaksanaan. Dokumen yang dipublikasikan dapat dicari dan dipinjam oleh masyarakat.
                            </p>

                            <form action="{{ route('public.library.index') }}" method="GET" class="mt-6 flex items-center gap-2 rounded-2xl bg-slate-50 p-1.5 ring-1 ring-slate-200 focus-within:ring-pu-navy-300 anim-up" style="--d: 260ms">
                                <svg class="ml-3 h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                                <label for="home-search" class="sr-only">Cari dokumen</label>
                                <input id="home-search" type="search" name="q" placeholder="Cari nama pekerjaan, kode, atau judul dokumen..." class="min-w-0 flex-1 border-0 bg-transparent px-1 text-sm focus:ring-0">
                                <button type="submit" class="pu-btn !rounded-xl !px-4 sm:!px-5 shrink-0">Cari</button>
                            </form>

                            <dl class="mt-8 grid grid-cols-3 divide-x divide-slate-200 rounded-2xl bg-slate-50/80 ring-1 ring-slate-100 anim-up" style="--d: 320ms">
                                @foreach ([
                                    ['value' => $stats['works'], 'label' => 'Pekerjaan publik'],
                                    ['value' => $stats['documents'], 'label' => 'Dokumen publik'],
                                    ['value' => $stats['regencies'], 'label' => 'Kab/Kota'],
                                ] as $stat)
                                    <div class="min-w-0 px-3 py-4 sm:px-5">
                                        <dd class="text-2xl sm:text-3xl font-extrabold tabular-nums text-pu-navy" data-count-to="{{ $stat['value'] }}">{{ number_format($stat['value'], 0, ',', '.') }}</dd>
                                        <dt class="mt-1 text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 leading-tight">{{ $stat['label'] }}</dt>
                                    </div>
                                @endforeach
                            </dl>
                        </div>

                        {{-- Kanan: tab pekerjaan terbaru / jenis / layanan --}}
                        <div class="pu-card min-w-0 p-3 sm:p-4 anim-up" style="--d: 180ms" data-tabs>
                            <div class="grid grid-cols-3 gap-1 rounded-xl bg-slate-100 p-1 text-sm font-semibold" role="tablist">
                                @foreach (['terbaru' => ['Terbaru', $latestWorks->count()], 'jenis' => ['Jenis Pekerjaan', $workTypes->count()], 'layanan' => ['Layanan', 3]] as $key => [$label, $count])
                                    <button type="button" role="tab" data-tab="{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                        class="{{ $loop->first ? 'is-active' : '' }} truncate rounded-lg px-2 py-2 text-slate-500 transition hover:text-pu-navy [&.is-active]:bg-white [&.is-active]:text-pu-navy [&.is-active]:shadow-sm">
                                        {{ $label }} <span class="ml-1 text-[11px] text-slate-400">{{ $count }}</span>
                                    </button>
                                @endforeach
                            </div>

                            {{-- Panel: pekerjaan terbaru --}}
                            <div data-panel="terbaru" class="mt-2">
                                @forelse ($latestWorks as $work)
                                    <a href="{{ route('public.library.work', $work) }}" class="group flex items-center gap-4 rounded-xl p-3 transition hover:bg-pu-navy-50/60">
                                        <span class="pu-zoom relative h-16 w-12 shrink-0 overflow-hidden rounded-lg bg-pu-navy-50 ring-1 ring-slate-200">
                                            @if ($work->coverUrl())
                                                <img src="{{ $work->coverUrl() }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
                                            @else
                                                <img src="{{ asset('images/logo-pu-mark-192.png') }}" alt="" class="absolute inset-0 m-auto h-6 w-6 opacity-40">
                                            @endif
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block truncate font-bold text-slate-900 group-hover:text-pu-navy">{{ $work->name }}</span>
                                            <span class="block truncate text-xs text-slate-500">
                                                {{ collect([$work->workType?->name, $work->regency, $work->fiscal_year ? 'TA ' . $work->fiscal_year : null])->filter()->implode(' · ') }}
                                            </span>
                                        </span>
                                        <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">{{ $work->public_documents_count }} dok</span>
                                    </a>
                                @empty
                                    <p class="px-3 py-10 text-center text-sm text-slate-400">Belum ada pekerjaan yang dipublikasikan.</p>
                                @endforelse

                                <a href="{{ route('public.library.index') }}" class="mt-1 flex items-center justify-center gap-1 rounded-xl px-3 py-3 text-sm font-semibold text-pu-navy hover:bg-slate-50">
                                    Lihat semua di Perpustakaan Digital <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>

                            {{-- Panel: jenis pekerjaan --}}
                            <div data-panel="jenis" class="mt-2" hidden>
                                <div class="grid sm:grid-cols-2 gap-2 p-1">
                                    @forelse ($workTypes as $type)
                                        <a href="{{ route('public.library.index', ['jenis' => $type->id]) }}" class="flex items-center justify-between gap-3 rounded-xl px-4 py-3 ring-1 ring-slate-100 transition hover:bg-pu-navy-50/60 hover:ring-pu-navy-100">
                                            <span class="font-semibold text-slate-800">{{ $type->name }}</span>
                                            <span class="rounded-full bg-pu-navy-50 px-2 py-0.5 text-xs font-bold text-pu-navy">{{ $type->works_count }}</span>
                                        </a>
                                    @empty
                                        <p class="sm:col-span-2 px-3 py-10 text-center text-sm text-slate-400">Belum ada data.</p>
                                    @endforelse
                                </div>
                            </div>

                            {{-- Panel: layanan --}}
                            <div data-panel="layanan" class="mt-2" hidden>
                                @foreach ([
                                    ['title' => 'Perpustakaan Digital', 'desc' => 'Cari dan lihat dokumen pekerjaan yang dipublikasikan.', 'url' => route('public.library.index'), 'icon' => 'M4 5a2 2 0 0 1 2-2h9l5 5v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zM14 3v5h5M8 13h8M8 17h5'],
                                    ['title' => 'Peminjaman Dokumen', 'desc' => 'Ajukan peminjaman arsip fisik dari halaman detail dokumen.', 'url' => route('public.library.index'), 'icon' => 'M12 6v12M6 12h12M4 4h16v16H4z'],
                                    ['title' => 'Login Staf', 'desc' => 'Kelola pekerjaan, dokumen, surat, dan arsip fisik.', 'url' => route('login'), 'icon' => 'M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3'],
                                ] as $service)
                                    <a href="{{ $service['url'] }}" class="group flex items-start gap-4 rounded-xl p-3 transition hover:bg-pu-navy-50/60">
                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-pu-navy-50 text-pu-navy ring-1 ring-pu-navy-100 group-hover:bg-pu-gold-100">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $service['icon'] }}"/></svg>
                                        </span>
                                        <span>
                                            <span class="block font-bold text-slate-900 group-hover:text-pu-navy">{{ $service['title'] }}</span>
                                            <span class="block text-sm text-slate-500">{{ $service['desc'] }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Alur singkat --}}
                <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                    <div class="grid sm:grid-cols-3 gap-4">
                        @foreach ([
                            ['n' => '01', 'title' => 'Cari pekerjaan', 'desc' => 'Telusuri berdasarkan nama, jenis pekerjaan, tahun anggaran, atau lokasi.'],
                            ['n' => '02', 'title' => 'Buka dokumen', 'desc' => 'Dokumen dikelompokkan per fase: survei, desain, konstruksi, hingga O&P.'],
                            ['n' => '03', 'title' => 'Ajukan peminjaman', 'desc' => 'Butuh arsip fisiknya? Ajukan peminjaman langsung dari halaman dokumen.'],
                        ] as $step)
                            <div class="pu-card pu-card-hover p-6 anim-scroll">
                                <span class="text-sm font-extrabold text-pu-gold-600">{{ $step['n'] }}</span>
                                <h2 class="mt-2 text-lg font-extrabold tracking-tight text-pu-navy">{{ $step['title'] }}</h2>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $step['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>
            </main>

            @include('partials.public.footer')
        </div>
    </body>
</html>
