@extends('layouts.public')

@section('title', $pengumuman->judul . ' — STB Cakrawala')
@section('meta_description', \Illuminate\Support\Str::limit($pengumuman->ringkasan ?: strip_tags((string) $pengumuman->isi), 155))

@section('content')
    @php
        $tanggal = \Illuminate\Support\Carbon::parse($pengumuman->published_at ?? $pengumuman->created_at ?? now())->locale('id');
        $namaLampiran = null;
        if ($pengumuman->lampiran_url) {
            $pathLampiran = parse_url($pengumuman->lampiran_url, PHP_URL_PATH) ?: '';
            $namaLampiran = rawurldecode(basename($pathLampiran)) ?: 'Lampiran Pengumuman';
        }
    @endphp

    <article class="bg-surface py-10 md:py-16">
        <div class="mx-auto w-full max-w-3xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-500">
                    <li>
                        <a href="{{ route('home') }}"
                           class="inline-flex min-h-11 items-center rounded-md font-medium transition-colors hover:text-navy-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 sm:min-h-0">
                            Beranda
                        </a>
                    </li>
                    <li aria-hidden="true" class="text-slate-400">/</li>
                    <li>
                        <a href="{{ route('pengumuman.index') }}"
                           class="inline-flex min-h-11 items-center rounded-md font-medium transition-colors hover:text-navy-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 sm:min-h-0">
                            Pengumuman
                        </a>
                    </li>
                    <li aria-hidden="true" class="text-slate-400">/</li>
                    <li class="min-w-0">
                        <span class="inline-flex min-h-11 items-center font-semibold text-navy-900 sm:min-h-0" aria-current="page">{{ $pengumuman->judul }}</span>
                    </li>
                </ol>
            </nav>

            <div class="mt-8 flex items-start gap-4 sm:gap-5">
                <span class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-2xl bg-gold-100 text-navy-950 ring-1 ring-inset ring-gold-400/40 sm:h-24 sm:w-24"
                      aria-hidden="true">
                    <span class="text-3xl font-extrabold leading-none tabular-nums sm:text-4xl">{{ $tanggal->format('d') }}</span>
                    <span class="mt-1 text-xs font-bold uppercase tracking-wider text-navy-700 sm:text-[13px]">{{ $tanggal->translatedFormat('M') }}</span>
                    <span class="text-[11px] font-semibold text-navy-700/80">{{ $tanggal->format('Y') }}</span>
                </span>

                <div class="min-w-0 pt-1">
                    <x-badge color="gold">Pengumuman Resmi</x-badge>
                    <h1 class="mt-3 text-[28px] font-extrabold leading-tight tracking-tight text-navy-900 text-balance md:text-4xl">
                        {{ $pengumuman->judul }}
                    </h1>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 border-b border-slate-200 pb-6 text-sm text-slate-600">
                <span class="inline-flex items-center gap-2">
                    <x-icon name="calendar" class="h-4 w-4 text-gold-600" />
                    Diterbitkan <x-date :date="$pengumuman->published_at ?? $pengumuman->created_at" />
                </span>
                <span class="inline-flex items-center gap-2">
                    <x-icon name="user" class="h-4 w-4 text-gold-600" />
                    {{ $pengumuman->user->name ?? 'Humas STB Cakrawala' }}
                </span>
            </div>

            @if (filled($pengumuman->ringkasan))
                <p class="mt-6 text-base font-medium leading-relaxed text-navy-900 md:text-lg">
                    {{ $pengumuman->ringkasan }}
                </p>
            @endif

            <x-prose :content="$pengumuman->isi" class="mt-6" />

            @if ($pengumuman->lampiran_url)
                <div class="mt-10 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
                    <div class="flex min-w-0 items-center gap-4">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-navy-50 text-navy-900" aria-hidden="true">
                            <x-icon name="document-text" class="h-6 w-6" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-gold-600">Lampiran</p>
                            <p class="mt-0.5 truncate text-sm font-semibold text-navy-900" title="{{ $namaLampiran }}">
                                {{ $namaLampiran }}
                            </p>
                        </div>
                    </div>

                    <a href="{{ $pengumuman->lampiran_url }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-semibold text-navy-950 transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                        <x-icon name="arrow-down-tray" class="h-4 w-4" />
                        Unduh Lampiran
                    </a>
                </div>
            @endif

            <div class="mt-10 border-t border-slate-200 pt-6">
                <a href="{{ route('pengumuman.index') }}"
                   class="inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali ke Pengumuman
                </a>
            </div>
        </div>
    </article>

    <section class="border-t border-slate-200 bg-white py-14 md:py-20">
        <div class="mx-auto w-full max-w-3xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-[28px] font-bold leading-tight tracking-tight text-navy-900 md:text-4xl">Pengumuman Lainnya</h2>

            <div class="mt-8 flex flex-col gap-3">
                @forelse ($pengumumanLain as $lain)
                    <x-pengumuman-item :pengumuman="$lain" compact />
                @empty
                    <x-empty-state title="Belum ada pengumuman lainnya."
                                   description="Pengumuman resmi lain akan tampil di sini setelah diterbitkan."
                                   icon="bell" />
                @endforelse
            </div>
        </div>
    </section>
@endsection
