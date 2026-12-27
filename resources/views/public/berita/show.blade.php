@extends('layouts.public')

@section('title', $berita->judul . ' — STB Cakrawala')
@section('meta_description', \Illuminate\Support\Str::limit($berita->ringkasan ?: strip_tags((string) $berita->isi), 155))

@section('content')
    @php
        $tanggal = $berita->published_at ?? $berita->created_at;
        $jumlahKata = count(preg_split('/\s+/u', trim(strip_tags((string) $berita->isi))) ?: []);
        $menitBaca = max(1, (int) ceil($jumlahKata / 200));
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
                        <a href="{{ route('berita.index') }}"
                           class="inline-flex min-h-11 items-center rounded-md font-medium transition-colors hover:text-navy-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 sm:min-h-0">
                            Berita
                        </a>
                    </li>
                    <li aria-hidden="true" class="text-slate-400">/</li>
                    <li class="min-w-0">
                        <span class="inline-flex min-h-11 items-center font-semibold text-navy-900 sm:min-h-0" aria-current="page">{{ $berita->judul }}</span>
                    </li>
                </ol>
            </nav>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                <x-badge color="gold">Berita</x-badge>
                <span class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <x-icon name="calendar" class="h-4 w-4 text-gold-600" />
                    <x-date :date="$tanggal" />
                </span>
            </div>

            <h1 class="mt-4 text-[32px] font-extrabold leading-tight tracking-tight text-navy-900 text-balance md:text-4xl lg:text-[44px]">
                {{ $berita->judul }}
            </h1>

            <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-slate-600">
                <span class="inline-flex items-center gap-2">
                    <x-icon name="user" class="h-4 w-4 text-gold-600" />
                    {{ $berita->user->name ?? 'Humas STB Cakrawala' }}
                </span>
                <span class="inline-flex items-center gap-2">
                    <x-icon name="clock" class="h-4 w-4 text-gold-600" />
                    <x-date :date="$tanggal" format="short" /> &middot; {{ $menitBaca }} menit baca
                </span>
            </div>

            <figure class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                @if ($berita->image_url)
                    <img src="{{ $berita->image_url }}"
                         alt="Foto utama berita: {{ $berita->judul }}"
                         width="1200"
                         height="675"
                         class="aspect-[16/9] w-full object-cover">
                @else
                    <img src="{{ asset('images/placeholders/berita.svg') }}"
                         alt="Ilustrasi berita: {{ $berita->judul }}"
                         width="1200"
                         height="675"
                         class="aspect-[16/9] w-full object-cover">
                @endif
            </figure>

            <x-prose :content="$berita->isi" class="mt-8" />

            <div class="mt-10 flex flex-col gap-4 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2 text-sm text-slate-600">
                    <span class="mr-1 inline-flex items-center gap-1.5">
                        <x-icon name="share" class="h-4 w-4 text-gold-600" />
                        Bagikan:
                    </span>
                    <a href="https://wa.me/?text={{ rawurlencode($berita->judul . ' — ' . route('berita.show', $berita->slug)) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Bagikan berita ke WhatsApp"
                       class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-navy-900 transition-colors hover:border-gold-400 hover:bg-gold-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12.04 2a9.9 9.9 0 0 0-8.5 14.98L2 22l5.16-1.5A9.9 9.9 0 1 0 12.04 2Zm0 1.8a8.1 8.1 0 1 1-4.16 15.05l-.3-.18-3.06.9.9-3-.19-.31A8.1 8.1 0 0 1 12.04 3.8Zm-3.5 4.3c-.2 0-.5.07-.76.36-.26.28-.99.97-.99 2.36 0 1.4 1.01 2.75 1.15 2.94.15.2 2 3.18 4.96 4.33 2.46.97 2.96.78 3.5.73.53-.05 1.72-.7 1.96-1.38.24-.68.24-1.26.17-1.38-.07-.12-.27-.2-.56-.34-.29-.14-1.72-.85-1.98-.95-.27-.1-.47-.14-.67.14-.2.29-.77.96-.95 1.16-.17.2-.35.22-.63.08-.29-.15-1.22-.45-2.33-1.44-.86-.77-1.44-1.72-1.6-2.01-.17-.29-.02-.45.12-.59.13-.13.3-.34.44-.5.15-.17.2-.29.3-.48.1-.2.05-.36-.03-.5-.07-.14-.66-1.6-.9-2.18-.24-.57-.48-.5-.66-.5h-.54Z" />
                        </svg>
                    </a>
                    <a href="mailto:?subject={{ rawurlencode($berita->judul) }}&amp;body={{ rawurlencode(route('berita.show', $berita->slug)) }}"
                       aria-label="Bagikan berita lewat email"
                       class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-navy-900 transition-colors hover:border-gold-400 hover:bg-gold-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                        <x-icon name="envelope" class="h-5 w-5" />
                    </a>
                </div>

                <a href="{{ route('berita.index') }}"
                   class="inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali ke Berita
                </a>
            </div>
        </div>
    </article>

    <section class="border-t border-slate-200 bg-white py-14 md:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-[28px] font-bold leading-tight tracking-tight text-navy-900 md:text-4xl">Berita Lainnya</h2>

            @if ($beritaLain->isNotEmpty())
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($beritaLain as $lain)
                        <x-berita-card :berita="$lain" />
                    @endforeach
                </div>
            @else
                <div class="mt-8">
                    <x-empty-state title="Belum ada berita lainnya." description="Berita lain akan tampil di sini setelah diterbitkan." icon="inbox" />
                </div>
            @endif
        </div>
    </section>
@endsection
