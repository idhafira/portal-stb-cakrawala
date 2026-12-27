@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profil', 'active' => request()->routeIs('profil')],
        ['label' => 'Program Studi', 'route' => 'prodi.index', 'active' => request()->routeIs('prodi.*')],
        ['label' => 'Berita', 'route' => 'berita.index', 'active' => request()->routeIs('berita.*')],
        ['label' => 'Pengumuman', 'route' => 'pengumuman.index', 'active' => request()->routeIs('pengumuman.*')],
        ['label' => 'Inkubator', 'route' => 'inkubator.index', 'active' => request()->routeIs('inkubator.*')],
        ['label' => 'Fasilitas', 'route' => 'fasilitas.index', 'active' => request()->routeIs('fasilitas.*')],
    ];
@endphp

<header
    x-data="{ open: false, scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 8"
    @keydown.escape.window="open = false"
    :class="(scrolled || open) ? 'border-slate-200 bg-white/95 shadow-sm backdrop-blur-md' : 'border-transparent bg-white'"
    class="sticky top-0 z-50 border-b transition-[background-color,border-color,box-shadow] duration-200"
>
    <div class="mx-auto flex h-20 w-full max-w-7xl items-center justify-between gap-3 px-4 sm:gap-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}"
           class="group inline-flex min-h-11 min-w-0 items-center gap-3 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2"
           aria-label="STB Cakrawala — Beranda">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-xl font-extrabold text-gold-400 shadow-sm" aria-hidden="true">C</span>
            <span class="flex min-w-0 flex-col leading-none">
                <span class="truncate text-[17px] font-extrabold tracking-tight text-navy-900">STB Cakrawala</span>
                <span class="mt-1 truncate text-[11px] font-medium text-slate-500">Sekolah Tinggi Bisnis</span>
            </span>
        </a>

        <nav class="hidden items-center gap-6 lg:flex" aria-label="Navigasi utama">
            @foreach ($navItems as $item)
                @if ($item['active'])
                    <a href="{{ route($item['route']) }}"
                       aria-current="page"
                       class="inline-flex min-h-11 items-center border-b-2 border-gold-500 text-sm font-semibold text-navy-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                        {{ $item['label'] }}
                    </a>
                @else
                    <a href="{{ route($item['route']) }}"
                       class="inline-flex min-h-11 items-center border-b-2 border-transparent text-sm font-semibold text-slate-600 transition-colors hover:border-gold-400/60 hover:text-navy-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="flex shrink-0 items-center gap-2">
            <a href="mailto:pmb@stbcakrawala.ac.id?subject=Informasi%20Pendaftaran"
               class="hidden min-h-11 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-semibold text-navy-950 transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2 sm:inline-flex">
                Daftar Sekarang
            </a>

            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="menu-mobile"
                    :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-navy-900 transition-colors hover:bg-navy-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2 lg:hidden">
                <x-icon name="menu" class="h-6 w-6" x-show="! open" />
                <x-icon name="x-mark" class="h-6 w-6" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    <div id="menu-mobile"
         x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="border-t border-slate-200 bg-white lg:hidden">
        <nav class="mx-auto flex w-full max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6" aria-label="Navigasi seluler">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   @click="open = false"
                   @if ($item['active']) aria-current="page" @endif
                   class="flex min-h-11 items-center justify-between rounded-xl px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 {{ $item['active'] ? 'bg-navy-50 text-navy-900' : 'text-slate-700 hover:bg-slate-50 hover:text-navy-900' }}">
                    <span>{{ $item['label'] }}</span>
                    @if ($item['active'])
                        <span class="h-1.5 w-1.5 rounded-full bg-gold-500" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach

            <a href="mailto:pmb@stbcakrawala.ac.id?subject=Informasi%20Pendaftaran"
               @click="open = false"
               class="mt-3 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-3 text-sm font-semibold text-navy-950 transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                Daftar Sekarang
            </a>
        </nav>
    </div>
</header>
