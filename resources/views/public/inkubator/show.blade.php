@extends('layouts.public')

@section('title', $startup->nama . ' — Inkubator STB Cakrawala')
@section('meta_description', \Illuminate\Support\Str::limit((string) $startup->deskripsi, 155))

@section('content')
    @php
        $namaStartup = trim((string) $startup->nama);
        $kataNama = preg_split('/\s+/u', $namaStartup) ?: [];
        $inisial = count($kataNama) >= 2
            ? mb_substr($kataNama[0], 0, 1) . mb_substr($kataNama[1], 0, 1)
            : mb_substr($namaStartup, 0, 2);
        $inisial = mb_strtoupper($inisial ?: 'ST');

        $statusNilai = (string) ($startup->status ?? '');
        $statusTeks = $startup->status_label ?? ucfirst($statusNilai);
        $statusKelas = match ($statusNilai) {
            'inkubasi' => 'bg-gold-100 text-gold-600 ring-1 ring-inset ring-gold-500/20',
            'aktif' => 'bg-navy-50 text-navy-800 ring-1 ring-inset ring-navy-900/10',
            'lulus' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20',
            default => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-500/15',
        };
        $namaProdi = $startup->programStudi->nama ?? '-';

        $instagramUrl = null;
        $instagramHandle = null;

        if (filled($startup->instagram)) {
            $ig = trim((string) $startup->instagram);

            if (preg_match('#^https?://#i', $ig)) {
                $instagramUrl = $ig;
                $path = trim((string) parse_url($ig, PHP_URL_PATH), '/');
                $username = ltrim(explode('/', $path)[0] ?? '', '@');
            } else {
                $username = ltrim($ig, '@');
                $instagramUrl = 'https://www.instagram.com/' . $username;
            }

            if ($username !== '') {
                $instagramHandle = '@' . $username;
            }
        }
    @endphp

    {{-- Header profil startup --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-navy-900 via-navy-900 to-navy-950 pt-10 pb-14 text-white md:pt-14 md:pb-16">
        <div class="pointer-events-none absolute inset-0" aria-hidden="true"
             style="background-image: radial-gradient(circle at 85% 10%, rgba(201, 162, 39, 0.22), transparent 36%);"></div>
        <div class="pointer-events-none absolute -left-24 bottom-0 h-64 w-64 rounded-full border border-white/10" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full border border-gold-400/20" aria-hidden="true"></div>

        <div class="relative mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-white/65">
                    <li>
                        <a href="{{ route('home') }}"
                           class="inline-flex min-h-11 items-center rounded-md font-medium text-white/85 transition-colors hover:text-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 sm:min-h-0">
                            Beranda
                        </a>
                    </li>
                    <li aria-hidden="true">/</li>
                    <li>
                        <a href="{{ route('inkubator.index') }}"
                           class="inline-flex min-h-11 items-center rounded-md font-medium text-white/85 transition-colors hover:text-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 sm:min-h-0">
                            Inkubator
                        </a>
                    </li>
                    <li aria-hidden="true">/</li>
                    <li class="min-w-0">
                        <span class="inline-flex min-h-11 items-center font-semibold text-white sm:min-h-0" aria-current="page">{{ $startup->nama }}</span>
                    </li>
                </ol>
            </nav>

            <div class="mt-6 flex flex-col gap-6 sm:flex-row sm:items-start lg:gap-8">
                @if ($startup->logo_url)
                    <img src="{{ $startup->logo_url }}"
                         alt="Logo {{ $startup->nama }}"
                         width="112"
                         height="112"
                         class="h-24 w-24 shrink-0 rounded-2xl border border-white/20 bg-white object-cover shadow-card sm:h-28 sm:w-28">
                @else
                    <span class="flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl bg-gold-500 text-3xl font-extrabold tracking-wide text-navy-950 shadow-card sm:h-28 sm:w-28 sm:text-4xl"
                          aria-hidden="true">
                        {{ $inisial }}
                    </span>
                @endif

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-semibold leading-none text-white ring-1 ring-inset ring-white/20">
                            {{ $startup->kategori }}
                        </span>
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold leading-none {{ $statusKelas }}">
                            {{ $statusTeks }}
                        </span>
                    </div>

                    <h1 class="mt-3 text-[32px] font-extrabold leading-tight tracking-tight text-white text-balance md:text-5xl">
                        {{ $startup->nama }}
                    </h1>

                    <p class="mt-3 max-w-2xl text-[15px] leading-relaxed text-white/80 md:text-base">
                        {{ $startup->deskripsi }}
                    </p>
                </div>
            </div>

            {{-- 4 fakta cepat --}}
            <dl class="mt-10 grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm">
                    <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.12em] text-gold-400">
                        <x-icon name="user" class="h-4 w-4" />
                        Founder
                    </dt>
                    <dd class="mt-2 text-sm font-bold text-white md:text-base">{{ $startup->founder }}</dd>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm">
                    <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.12em] text-gold-400">
                        <x-icon name="academic-cap" class="h-4 w-4" />
                        Program Studi
                    </dt>
                    <dd class="mt-2 text-sm font-bold text-white md:text-base">{{ $namaProdi }}</dd>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm">
                    <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.12em] text-gold-400">
                        <x-icon name="calendar" class="h-4 w-4" />
                        Tahun Berdiri
                    </dt>
                    <dd class="mt-2 text-sm font-bold text-white tabular-nums md:text-base">{{ $startup->tahun_berdiri ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm">
                    <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.12em] text-gold-400">
                        <x-icon name="shield-check" class="h-4 w-4" />
                        Status
                    </dt>
                    <dd class="mt-2 text-sm font-bold text-white md:text-base">{{ $statusTeks }}</dd>
                </div>
            </dl>
        </div>
    </section>

    {{-- Tentang startup --}}
    <section class="py-14 md:py-20">
        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
            <div class="lg:col-span-8">
                <x-section-heading eyebrow="Profil Startup" :title="'Tentang ' . $startup->nama" />

                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                    <x-prose :content="$startup->deskripsi" />

                    @if ($startup->website || $startup->instagram || $startup->kontak_email)
                        <div class="mt-8 border-t border-slate-200 pt-6">
                            <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-slate-500">Kontak & Tautan</h3>
                            <ul class="mt-4 flex flex-wrap gap-3">
                                @if ($startup->website)
                                    <li>
                                        <a href="{{ $startup->website }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-navy-900 transition-colors hover:border-gold-400 hover:bg-gold-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                                            <x-icon name="globe" class="h-4 w-4 text-gold-600" />
                                            {{ preg_replace('#^https?://(www\.)?#i', '', rtrim((string) $startup->website, '/')) }}
                                        </a>
                                    </li>
                                @endif

                                @if ($instagramUrl)
                                    <li>
                                        <a href="{{ $instagramUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-navy-900 transition-colors hover:border-gold-400 hover:bg-gold-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                                            <x-icon name="at-symbol" class="h-4 w-4 text-gold-600" />
                                            {{ $instagramHandle ?? $instagramUrl }}
                                        </a>
                                    </li>
                                @endif

                                @if ($startup->kontak_email)
                                    <li>
                                        <a href="mailto:{{ $startup->kontak_email }}"
                                           class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-navy-900 transition-colors hover:border-gold-400 hover:bg-gold-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                                            <x-icon name="envelope" class="h-4 w-4 text-gold-600" />
                                            {{ $startup->kontak_email }}
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            <aside class="lg:col-span-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold tracking-tight text-navy-900">Informasi Startup</h2>
                    <dl class="mt-4 flex flex-col divide-y divide-slate-200 text-sm">
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-600">Kategori</dt>
                            <dd class="font-semibold text-navy-900">{{ $startup->kategori }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-600">Status</dt>
                            <dd class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold leading-none {{ $statusKelas }}">{{ $statusTeks }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-600">Founder</dt>
                            <dd class="text-right font-semibold text-navy-900">{{ $startup->founder }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-600">Program Studi</dt>
                            <dd class="text-right font-semibold text-navy-900">{{ $namaProdi }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="text-slate-600">Tahun Berdiri</dt>
                            <dd class="font-semibold text-navy-900 tabular-nums">{{ $startup->tahun_berdiri ?? '-' }}</dd>
                        </div>
                    </dl>

                    <a href="{{ route('inkubator.index') }}"
                       class="mt-5 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-navy-900/20 px-5 py-3 text-sm font-semibold text-navy-900 transition-colors hover:bg-navy-900/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        Kembali ke Inkubator
                    </a>
                </div>
            </aside>
        </div>
    </section>

    {{-- Produk unggulan --}}
    <section class="border-y border-slate-200 bg-white py-14 md:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading eyebrow="Katalog Produk" title="Produk Unggulan"
                                   :description="'Produk dan layanan yang dikembangkan oleh tim ' . $startup->nama . '.'" />
                @if ($startup->products->isNotEmpty())
                    <p class="text-sm font-semibold text-slate-600 tabular-nums">
                        {{ $startup->products->count() }} Produk
                    </p>
                @endif
            </div>

            @if ($startup->products->isNotEmpty())
                <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($startup->products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @else
                <div class="mt-10">
                    <x-empty-state title="Belum ada produk yang ditampilkan."
                                   description="Produk unggulan dari startup ini akan segera dipublikasikan."
                                   icon="shopping-bag" />
                </div>
            @endif
        </div>
    </section>

    {{-- Startup lainnya --}}
    <section class="py-14 md:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <h2 class="text-[28px] font-bold leading-tight tracking-tight text-navy-900 md:text-4xl">Startup Lainnya</h2>
                <a href="{{ route('inkubator.index') }}"
                   class="inline-flex min-h-11 shrink-0 items-center gap-1.5 text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2 sm:min-h-0">
                    Lihat Semua Startup
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            @if ($startupLain->isNotEmpty())
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($startupLain as $lain)
                        <x-startup-card :startup="$lain" />
                    @endforeach
                </div>
            @else
                <div class="mt-8">
                    <x-empty-state title="Belum ada startup lainnya."
                                   description="Profil startup binaan lain akan tampil di sini."
                                   icon="rocket-launch" />
                </div>
            @endif
        </div>
    </section>
@endsection
