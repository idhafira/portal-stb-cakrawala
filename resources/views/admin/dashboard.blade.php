@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-6">
        {{-- Sambutan dan aksi cepat --}}
        <section class="relative isolate overflow-hidden rounded-2xl bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 p-6 text-white shadow-card sm:p-8">
            <div class="pointer-events-none absolute -right-16 -top-20 -z-10 h-64 w-64 rounded-full bg-gold-500/15 blur-2xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/3 -z-10 h-56 w-56 rounded-full bg-navy-700/60 blur-2xl" aria-hidden="true"></div>

            <p class="text-xs font-bold uppercase tracking-[0.16em] text-gold-400">Ringkasan Panel</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Halo, {{ auth()->user()->name }}</h2>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-300">
                Kelola berita, pengumuman, dan data startup Inkubator Bisnis STB Cakrawala. Mulai dari aksi cepat berikut.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('admin.berita.create') }}"
                   class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-bold text-navy-950 shadow-sm transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-950">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Berita
                </a>
                <a href="{{ route('admin.pengumuman.create') }}"
                   class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-950">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Pengumuman
                </a>
                <a href="{{ route('admin.startups.create') }}"
                   class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-950">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Startup
                </a>
            </div>
        </section>

        {{-- Kartu statistik --}}
        @php
            $kartuStatistik = [
                ['label' => 'Berita', 'nilai' => $stats['berita'], 'ikon' => 'document-text', 'route' => 'admin.berita.index', 'keterangan' => 'Total berita tersimpan'],
                ['label' => 'Pengumuman', 'nilai' => $stats['pengumuman'], 'ikon' => 'bell', 'route' => 'admin.pengumuman.index', 'keterangan' => 'Total pengumuman tersimpan'],
                ['label' => 'Startup', 'nilai' => $stats['startup'], 'ikon' => 'rocket-launch', 'route' => 'admin.startups.index', 'keterangan' => 'Startup binaan inkubator'],
                ['label' => 'Produk', 'nilai' => $stats['produk'], 'ikon' => 'shopping-bag', 'route' => 'admin.startups.index', 'keterangan' => 'Produk milik startup'],
            ];
        @endphp

        <section aria-label="Statistik konten" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($kartuStatistik as $kartu)
                <a href="{{ route($kartu['route']) }}"
                   class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-all hover:-translate-y-0.5 hover:border-navy-700/30 hover:shadow-card-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
                    <div class="flex items-start justify-between gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-navy-50 text-navy-900" aria-hidden="true">
                            <x-icon :name="$kartu['ikon']" class="h-5 w-5" />
                        </span>
                        <x-icon name="arrow-up-right" class="h-4 w-4 text-slate-400 transition-colors group-hover:text-gold-600" />
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-navy-900">{{ number_format($kartu['nilai'], 0, ',', '.') }}</p>
                    <p class="mt-1 text-sm font-bold text-slate-900">{{ $kartu['label'] }}</p>
                    <p class="text-xs text-slate-500">{{ $kartu['keterangan'] }}</p>
                </a>
            @endforeach
        </section>

        {{-- Konten terbaru --}}
        <section class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="text-base font-extrabold text-navy-900">Berita Terbaru</h2>
                        <p class="text-xs text-slate-500">Lima berita yang terakhir ditambahkan.</p>
                    </div>
                    <a href="{{ route('admin.berita.index') }}"
                       class="inline-flex min-h-11 items-center gap-1.5 rounded-xl px-3 text-sm font-semibold text-navy-900 transition-colors hover:bg-navy-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                        Lihat semua
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3">Judul</th>
                                <th scope="col" class="px-5 py-3">Status</th>
                                <th scope="col" class="px-5 py-3">Tanggal</th>
                                <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($latestBeritas as $berita)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="max-w-[260px] px-5 py-3.5 sm:max-w-xs">
                                        <p class="truncate font-semibold text-slate-900">{{ $berita->judul }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $berita->slug }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5">
                                        @if ($berita->status === 'published')
                                            <x-badge color="green">Terbit</x-badge>
                                        @else
                                            <x-badge color="gold">Draft</x-badge>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">
                                        @if ($berita->published_at)
                                            <x-date :date="$berita->published_at" format="short" />
                                        @else
                                            <span class="text-slate-400">Belum terbit</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                        <a href="{{ route('admin.berita.edit', $berita) }}"
                                           class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-navy-900 transition-colors hover:border-gold-400 hover:bg-gold-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500"
                                           aria-label="Edit berita {{ $berita->judul }}">
                                            <x-icon name="pencil-square" class="h-4 w-4" />
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-10 text-center text-sm text-slate-500">
                                        Belum ada berita. Mulai dengan menambahkan berita pertama.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="text-base font-extrabold text-navy-900">Startup Terbaru</h2>
                        <p class="text-xs text-slate-500">Lima startup yang terakhir ditambahkan.</p>
                    </div>
                    <a href="{{ route('admin.startups.index') }}"
                       class="inline-flex min-h-11 items-center gap-1.5 rounded-xl px-3 text-sm font-semibold text-navy-900 transition-colors hover:bg-navy-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                        Lihat semua
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                <ul class="divide-y divide-slate-100">
                    @forelse ($latestStartups as $startup)
                        <li class="flex items-start gap-3 px-5 py-3.5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-navy-50 text-xs font-extrabold text-navy-900" aria-hidden="true">
                                {{ strtoupper(mb_substr($startup->nama, 0, 2)) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('admin.startups.edit', $startup) }}"
                                   class="block truncate text-sm font-bold text-navy-900 underline-offset-4 hover:text-gold-600 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                                    {{ $startup->nama }}
                                </a>
                                <p class="truncate text-xs text-slate-500">
                                    {{ $startup->kategori }} &middot; {{ $startup->products_count }} produk
                                </p>
                                <div class="mt-1.5 flex flex-wrap gap-1.5">
                                    <x-badge :color="$startup->status === 'aktif' ? 'green' : ($startup->status === 'lulus' ? 'navy' : 'gold')">
                                        {{ $startup->status_label }}
                                    </x-badge>
                                    @if ($startup->is_featured)
                                        <x-badge color="gold">Unggulan</x-badge>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="px-5 py-10 text-center text-sm text-slate-500">
                            Belum ada startup yang terdaftar.
                        </li>
                    @endforelse
                </ul>
            </div>
        </section>
    </div>
@endsection
