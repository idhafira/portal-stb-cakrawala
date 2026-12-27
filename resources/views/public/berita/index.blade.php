@extends('layouts.public')

@section('title', 'Berita & Kegiatan — STB Cakrawala')

@section('content')
    <x-page-header title="Berita & Kegiatan"
                   description="Liputan prestasi mahasiswa, kolaborasi industri, serta agenda terbaru dari lingkungan kampus STB Cakrawala."
                   :breadcrumbs="['Berita' => null]">
        <form method="GET" action="{{ route('berita.index') }}" role="search" class="mt-6 flex max-w-xl flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative min-w-0 flex-1">
                <label for="berita-q" class="sr-only">Cari berita</label>
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400" aria-hidden="true">
                    <x-icon name="magnifying-glass" class="h-5 w-5" />
                </span>
                <input id="berita-q"
                       type="search"
                       name="q"
                       value="{{ $q }}"
                       placeholder="Cari judul atau ringkasan berita..."
                       class="min-h-11 w-full rounded-xl border border-slate-300 bg-white py-2.5 pr-4 pl-11 text-sm text-slate-900 placeholder:text-slate-400 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/30 focus:outline-none">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-semibold text-navy-950 transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                    <x-icon name="magnifying-glass" class="h-4 w-4" />
                    Cari
                </button>
                @if (filled($q))
                    <a href="{{ route('berita.index') }}"
                       class="inline-flex min-h-11 items-center justify-center rounded-xl border border-navy-900/20 px-4 py-2.5 text-sm font-semibold text-navy-900 transition-colors hover:bg-navy-900/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </x-page-header>

    <section class="py-14 md:py-20">
        <div class="mx-auto flex w-full max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <p class="text-sm text-slate-600">
                @if (filled($q))
                    Hasil pencarian untuk <span class="font-semibold text-navy-900">&ldquo;{{ $q }}&rdquo;</span> &middot;
                @endif
                Menampilkan <span class="font-semibold text-navy-900 tabular-nums">{{ $beritas->total() }}</span> berita
            </p>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($beritas as $berita)
                    <x-berita-card :berita="$berita" />
                @empty
                    <div class="md:col-span-2 lg:col-span-3">
                        <x-empty-state title="Belum ada berita yang cocok."
                                       icon="magnifying-glass"
                                       :description="filled($q)
                                           ? 'Coba gunakan kata kunci lain atau reset pencarian untuk melihat semua berita.'
                                           : 'Belum ada berita yang diterbitkan saat ini. Silakan kembali lagi nanti.'">
                            <a href="{{ route('berita.index') }}"
                               class="inline-flex min-h-11 items-center justify-center rounded-xl border border-navy-900/20 px-5 py-3 text-sm font-semibold text-navy-900 transition-colors hover:bg-navy-900/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                                Reset Pencarian
                            </a>
                        </x-empty-state>
                    </div>
                @endforelse
            </div>

            @if ($beritas->hasPages())
                <div class="pt-2">
                    {{ $beritas->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
