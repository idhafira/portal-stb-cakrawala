<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#081A33">
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title', 'Dashboard') — Panel Admin STB Cakrawala</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-surface font-sans text-slate-900 antialiased">
    @php
        $currentUser = auth()->user();
        $isAdmin = $currentUser?->isAdmin() ?? false;

        $menuUtama = [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'home'],
            ['label' => 'Berita', 'route' => 'admin.berita.index', 'pattern' => 'admin.berita.*', 'icon' => 'document-text'],
            ['label' => 'Pengumuman', 'route' => 'admin.pengumuman.index', 'pattern' => 'admin.pengumuman.*', 'icon' => 'bell'],
            ['label' => 'Inkubator', 'route' => 'admin.startups.index', 'pattern' => 'admin.startups.*', 'icon' => 'rocket-launch'],
        ];

        $menuKhususAdmin = $isAdmin ? [
            ['label' => 'Program Studi', 'route' => 'admin.prodi.index', 'pattern' => 'admin.prodi.*', 'icon' => 'academic-cap'],
            ['label' => 'Fasilitas', 'route' => 'admin.fasilitas.index', 'pattern' => 'admin.fasilitas.*', 'icon' => 'building-office'],
            ['label' => 'Pengguna', 'route' => 'admin.pengguna.index', 'pattern' => 'admin.pengguna.*', 'icon' => 'users'],
        ] : [];
    @endphp

    <div x-data="{ sidebarOpen: false }" x-on:keydown.escape.window="sidebarOpen = false" class="min-h-screen">
        <a href="#konten-admin"
           class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:inline-flex focus:min-h-11 focus:items-center focus:rounded-xl focus:bg-navy-900 focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-white focus:outline-none focus:ring-2 focus:ring-gold-400 focus:ring-offset-2">
            Lewati ke konten utama
        </a>

        {{-- Overlay sidebar mobile --}}
        <div x-show="sidebarOpen"
             x-cloak
             x-transition.opacity
             x-on:click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-navy-950/60 lg:hidden"
             aria-hidden="true"></div>

        {{-- Sidebar --}}
        <aside id="sidebar-admin"
               class="fixed inset-y-0 left-0 z-50 flex w-64 max-w-[85vw] flex-col bg-navy-950 text-slate-200 shadow-xl transition-transform duration-200 ease-out lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               aria-label="Navigasi panel admin">
            <div class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-white/10 px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-2.5 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gold-500 text-navy-950" aria-hidden="true">
                        <x-icon name="academic-cap" class="h-5 w-5" />
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-extrabold tracking-tight text-white">STB Cakrawala</span>
                        <span class="block text-[11px] font-semibold uppercase tracking-[0.14em] text-gold-400">Panel Admin</span>
                    </span>
                </a>

                <button type="button"
                        x-on:click="sidebarOpen = false"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-300 transition-colors hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 lg:hidden"
                        aria-label="Tutup menu navigasi">
                    <x-icon name="x-mark" />
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Menu utama panel admin">
                <p class="px-3 pb-2 text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Konten</p>

                @foreach ($menuUtama as $item)
                    @php $aktif = request()->routeIs($item['pattern']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="relative flex min-h-11 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 {{ $aktif ? 'bg-navy-800 pl-5 text-gold-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                       @if ($aktif) aria-current="page" @endif>
                        @if ($aktif)
                            <span class="absolute inset-y-2 left-1.5 w-1 rounded-full bg-gold-400" aria-hidden="true"></span>
                        @endif
                        <x-icon :name="$item['icon']" class="h-5 w-5" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach

                @if ($menuKhususAdmin !== [])
                    <p class="px-3 pb-2 pt-5 text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Khusus Admin</p>

                    @foreach ($menuKhususAdmin as $item)
                        @php $aktif = request()->routeIs($item['pattern']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="relative flex min-h-11 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 {{ $aktif ? 'bg-navy-800 pl-5 text-gold-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                           @if ($aktif) aria-current="page" @endif>
                            @if ($aktif)
                                <span class="absolute inset-y-2 left-1.5 w-1 rounded-full bg-gold-400" aria-hidden="true"></span>
                            @endif
                            <x-icon :name="$item['icon']" class="h-5 w-5" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                @endif
            </nav>

            <div class="shrink-0 border-t border-white/10 p-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-navy-800 text-sm font-extrabold text-gold-400" aria-hidden="true">
                        {{ strtoupper(mb_substr($currentUser?->name ?? 'U', 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-white">{{ $currentUser?->name }}</p>
                        <p class="truncate text-xs text-slate-400">{{ $currentUser?->email }}</p>
                    </div>
                    <span class="inline-flex shrink-0 items-center rounded-full bg-gold-500 px-2.5 py-1 text-[11px] font-bold text-navy-950">
                        {{ $isAdmin ? 'Admin' : 'Editor' }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit"
                            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400">
                        <x-icon name="arrow-right-on-rectangle" class="h-4 w-4" />
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area konten --}}
        <div class="flex min-h-screen min-w-0 flex-col lg:pl-64">
            <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center gap-3 border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
                <button type="button"
                        x-on:click="sidebarOpen = true"
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-navy-900 transition-colors hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 lg:hidden"
                        aria-label="Buka menu navigasi"
                        aria-controls="sidebar-admin">
                    <x-icon name="menu" />
                </button>

                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500">Panel Admin</p>
                    <h1 class="truncate text-base font-extrabold text-navy-900 sm:text-lg">@yield('title', 'Dashboard')</h1>
                </div>

                <div class="hidden items-center gap-2.5 sm:flex">
                    <div class="text-right">
                        <p class="max-w-[180px] truncate text-sm font-bold text-navy-900">{{ $currentUser?->name }}</p>
                        <p class="text-xs text-slate-500">{{ $isAdmin ? 'Administrator' : 'Editor Konten' }}</p>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-navy-50 px-3 py-1 text-xs font-bold text-navy-900">
                        {{ $isAdmin ? 'Admin' : 'Editor' }}
                    </span>
                </div>
            </header>

            <main id="konten-admin" tabindex="-1" class="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                @if (session('success'))
                    <div role="status"
                         class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm font-medium text-emerald-800">
                        <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
                        <p class="min-w-0">{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert"
                         class="mb-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm font-medium text-rose-800">
                        <x-icon name="exclamation-triangle" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" />
                        <p class="min-w-0">{{ session('error') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert"
                         class="mb-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-800">
                        <x-icon name="exclamation-triangle" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" />
                        <div class="min-w-0">
                            <p class="font-bold">Periksa kembali isian berikut:</p>
                            <ul class="mt-1 list-disc space-y-0.5 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white px-4 py-4 text-center text-xs text-slate-500 sm:px-6 lg:px-8">
                Portal Sekolah Tinggi Bisnis Cakrawala — Panel Admin
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
