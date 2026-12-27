@extends('layouts.public')

@section('title', 'Inkubator Bisnis — STB Cakrawala')

@section('content')
    @php
        $statuses = $statuses ?? ['inkubasi' => 'Inkubasi', 'aktif' => 'Aktif', 'lulus' => 'Lulus'];
        $kategoris = $kategoris ?? [];
        $filterAktif = filled(request('q')) || filled(request('kategori')) || filled(request('status'));
        $labelStatus = $statuses[request('status')] ?? null;
        $queryDasar = array_filter([
            'q' => request('q'),
            'kategori' => request('kategori'),
            'status' => request('status'),
        ], fn ($nilai) => filled($nilai));
    @endphp

    {{-- Hero Inkubator --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-navy-900 via-navy-900 to-navy-950 pt-14 pb-28 text-white md:pt-20 md:pb-32">
        <div class="pointer-events-none absolute inset-0" aria-hidden="true"
             style="background-image: radial-gradient(circle at 15% 20%, rgba(201, 162, 39, 0.2), transparent 36%);"></div>
        <div class="pointer-events-none absolute opacity-60" aria-hidden="true"
             style="background-image: linear-gradient(to right, rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.03) 1px, transparent 1px); background-size: 56px 56px; inset: 0;"></div>
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full border border-gold-400/20" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-20 left-1/4 h-64 w-64 rounded-full border border-white/5" aria-hidden="true"></div>

        <div class="relative mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-white/60">
                    <li>
                        <a href="{{ route('home') }}"
                           class="inline-flex min-h-11 items-center rounded-md font-medium text-white/80 transition-colors hover:text-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 sm:min-h-0">
                            Beranda
                        </a>
                    </li>
                    <li aria-hidden="true">/</li>
                    <li>
                        <span class="inline-flex min-h-11 items-center font-semibold text-white sm:min-h-0" aria-current="page">Inkubator</span>
                    </li>
                </ol>
            </nav>

            <div class="mt-4 max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">Inkubator Bisnis Mahasiswa</p>
                <h1 class="mt-4 text-[34px] font-extrabold leading-tight tracking-tight text-white text-balance md:text-5xl lg:text-[56px] lg:leading-[1.08]">
                    Dari Ide Kampus Menjadi Bisnis Nyata
                </h1>
                <p class="mt-5 max-w-2xl text-[15px] leading-relaxed text-white/80 md:text-base">
                    Direktori usaha rintisan mahasiswa STB Cakrawala yang dibina bersama mentor industri hingga siap memasuki pasar nasional.
                </p>
            </div>

            <dl class="mt-10 grid max-w-3xl grid-cols-1 gap-4 sm:grid-cols-3">
                @foreach ([
                    ['nilai' => $stats['startups'] ?? '48', 'label' => 'Startup Binaan'],
                    ['nilai' => $stats['products'] ?? '36', 'label' => 'Produk Aktif'],
                    ['nilai' => $stats['mentors'] ?? '12', 'label' => 'Mentor Industri'],
                ] as $item)
                    <div class="rounded-2xl border border-white/15 bg-white/10 px-5 py-4 backdrop-blur-sm">
                        <dd class="text-2xl font-extrabold tracking-tight text-white tabular-nums md:text-3xl">{{ $item['nilai'] }}</dd>
                        <dt class="mt-1 text-sm font-medium text-white/75">{{ $item['label'] }}</dt>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- Filter bar --}}
    <section class="-mt-16 relative z-10 md:-mt-20" aria-label="Filter startup">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('inkubator.index') }}"
                  class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card md:p-6">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
                    <div class="md:col-span-5">
                        <label for="inkubator-q" class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Cari Startup</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400" aria-hidden="true">
                                <x-icon name="magnifying-glass" class="h-5 w-5" />
                            </span>
                            <input id="inkubator-q"
                                   type="search"
                                   name="q"
                                   value="{{ request('q') }}"
                                   placeholder="Cari startup atau founder..."
                                   class="min-h-11 w-full rounded-xl border border-slate-300 bg-white py-2.5 pr-4 pl-11 text-sm text-slate-900 placeholder:text-slate-400 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/30 focus:outline-none">
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <label for="inkubator-kategori" class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Kategori</label>
                        <select id="inkubator-kategori"
                                name="kategori"
                                class="min-h-11 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/30 focus:outline-none">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori }}" @selected((string) request('kategori') === (string) $kategori)>{{ $kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="inkubator-status" class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Status</label>
                        <select id="inkubator-status"
                                name="status"
                                class="min-h-11 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/30 focus:outline-none">
                            <option value="">Semua Status</option>
                            @foreach ($statuses as $nilai => $label)
                                <option value="{{ $nilai }}" @selected((string) request('status') === (string) $nilai)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit"
                                class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-semibold text-navy-950 transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                            <x-icon name="magnifying-glass" class="h-4 w-4" />
                            Terapkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- Hasil --}}
    <section class="pt-10 pb-14 md:pt-12 md:pb-20">
        <div class="mx-auto flex w-full max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-2 text-sm text-slate-600">
                    <span>
                        Menampilkan <span class="font-semibold text-navy-900 tabular-nums">{{ $startups->total() }}</span> startup
                    </span>

                    @if (filled(request('q')))
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-navy-50 py-1 pr-1 pl-3 text-xs font-semibold text-navy-800 ring-1 ring-inset ring-navy-900/10">
                            <span class="max-w-44 truncate">Cari: &ldquo;{{ request('q') }}&rdquo;</span>
                            <a href="{{ route('inkubator.index', array_filter(array_merge($queryDasar, ['q' => null]))) }}"
                               aria-label="Hapus filter pencarian {{ request('q') }}"
                               class="inline-flex h-7 w-7 items-center justify-center rounded-full transition-colors hover:bg-navy-900/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500">
                                <x-icon name="x-mark" class="h-3.5 w-3.5" />
                            </a>
                        </span>
                    @endif

                    @if (filled(request('kategori')))
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-navy-50 py-1 pr-1 pl-3 text-xs font-semibold text-navy-800 ring-1 ring-inset ring-navy-900/10">
                            Kategori: {{ request('kategori') }}
                            <a href="{{ route('inkubator.index', array_filter(array_merge($queryDasar, ['kategori' => null]))) }}"
                               aria-label="Hapus filter kategori {{ request('kategori') }}"
                               class="inline-flex h-7 w-7 items-center justify-center rounded-full transition-colors hover:bg-navy-900/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500">
                                <x-icon name="x-mark" class="h-3.5 w-3.5" />
                            </a>
                        </span>
                    @endif

                    @if (filled(request('status')))
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gold-100 py-1 pr-1 pl-3 text-xs font-semibold text-navy-900 ring-1 ring-inset ring-gold-500/30">
                            Status: {{ $labelStatus ?? ucfirst((string) request('status')) }}
                            <a href="{{ route('inkubator.index', array_filter(array_merge($queryDasar, ['status' => null]))) }}"
                               aria-label="Hapus filter status {{ $labelStatus ?? request('status') }}"
                               class="inline-flex h-7 w-7 items-center justify-center rounded-full transition-colors hover:bg-navy-900/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500">
                                <x-icon name="x-mark" class="h-3.5 w-3.5" />
                            </a>
                        </span>
                    @endif
                </div>

                @if ($filterAktif)
                    <a href="{{ route('inkubator.index') }}"
                       class="inline-flex min-h-11 w-fit items-center gap-1.5 text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2 sm:min-h-0">
                        <x-icon name="x-mark" class="h-4 w-4" />
                        Reset Filter
                    </a>
                @endif
            </div>

            @if ($startups->isNotEmpty())
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($startups as $startup)
                        <x-startup-card :startup="$startup" />
                    @endforeach
                </div>
            @else
                <x-empty-state title="Startup tidak ditemukan."
                               description="Tidak ada startup yang sesuai dengan filter yang dipilih. Coba ubah kata kunci, kategori, atau status."
                               icon="rocket-launch">
                    <a href="{{ route('inkubator.index') }}"
                       class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-3 text-sm font-semibold text-navy-950 transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        Reset Filter
                    </a>
                </x-empty-state>
            @endif

            @if ($startups->hasPages())
                <div class="pt-2">
                    {{ $startups->links() }}
                </div>
            @endif
        </div>
    </section>

    {{-- CTA penutup --}}
    <section class="pb-14 md:pb-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-cta-banner variant="navy"
                          eyebrow="Pendaftaran Batch Baru"
                          title="Punya Ide Bisnis? Ajukan Startup-mu"
                          description="Tim Inkubator Bisnis STB Cakrawala siap mendampingi tim mahasiswa dari validasi ide hingga siap masuk pasar. Kirim proposal singkatmu melalui email resmi kami."
                          primary-label="Hubungi Inkubator"
                          primary-url="mailto:inkubator@stbcakrawala.ac.id?subject=Pengajuan%20Startup%20Inkubator"
                          secondary-label="Tentang STB Cakrawala"
                          :secondary-url="route('profil')" />
        </div>
    </section>
@endsection
