<footer class="relative mt-16 overflow-hidden bg-pu-navy text-white">
    <x-pu-wave tone="dark" :fade="false" class="top-0 h-16 -scale-y-100" />
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-8">
            <div class="flex items-start gap-4 max-w-md">
                <img src="{{ asset('images/logo-pu-mark-192.png') }}" alt="" class="h-12 w-12 rounded-lg ring-1 ring-white/20">
                <div>
                    <p class="font-extrabold tracking-tight">Balai Besar Wilayah Sungai Nusa Tenggara II</p>
                    <p class="mt-1 text-sm text-white/60">Direktorat Jenderal Sumber Daya Air · Kementerian Pekerjaan Umum</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-white/70">
                <a href="{{ route('home') }}" class="hover:text-pu-gold">Beranda</a>
                <a href="{{ route('public.library.index') }}" wire:navigate class="hover:text-pu-gold">Perpustakaan Digital</a>
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="hover:text-pu-gold">Login Staf</a>
                @endif
            </div>
        </div>
        <div class="mt-10 border-t border-white/10 pt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-white/50">
            <p>&copy; {{ now()->year }} BBWS Nusa Tenggara II · SIARPU NT II</p>
            <p class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-pu-gold"></span> Sigap Membangun Negeri untuk Rakyat</p>
        </div>
    </div>
</footer>
