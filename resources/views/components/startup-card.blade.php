@props(['startup'])

@php
    $nama = trim((string) $startup->nama);
    $kata = preg_split('/\s+/u', $nama) ?: [];
    $inisial = count($kata) >= 2
        ? mb_substr($kata[0], 0, 1) . mb_substr($kata[1], 0, 1)
        : mb_substr($nama, 0, 2);
    $inisial = mb_strtoupper($inisial ?: 'ST');

    $status = (string) ($startup->status ?? '');
    $statusLabel = $startup->status_label ?? ucfirst($status);
    $statusClasses = match ($status) {
        'inkubasi' => 'bg-gold-100 text-gold-600 ring-1 ring-inset ring-gold-500/20',
        'aktif' => 'bg-navy-50 text-navy-800 ring-1 ring-inset ring-navy-900/10',
        'lulus' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20',
        default => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-500/15',
    };

    $url = route('inkubator.show', $startup->slug);
@endphp

<article class="group flex h-full flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 text-slate-900 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-navy-900/15 hover:shadow-card-hover">
    <header class="flex items-start justify-between gap-3">
        @if ($startup->logo_url)
            <img src="{{ $startup->logo_url }}"
                 alt="Logo {{ $startup->nama }}"
                 loading="lazy"
                 width="64"
                 height="64"
                 class="h-16 w-16 shrink-0 rounded-2xl border border-slate-200 object-cover">
        @else
            <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-navy-900 to-navy-700 text-xl font-extrabold tracking-wide text-gold-400 shadow-sm" aria-hidden="true">
                {{ $inisial }}
            </span>
        @endif

        <div class="flex flex-wrap justify-end gap-2">
            <span class="inline-flex items-center rounded-full bg-navy-50 px-3 py-1 text-xs font-semibold leading-none text-navy-800 ring-1 ring-inset ring-navy-900/10">
                {{ $startup->kategori }}
            </span>
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold leading-none {{ $statusClasses }}">
                {{ $statusLabel }}
            </span>
        </div>
    </header>

    <div class="flex flex-col gap-1">
        <h3 class="text-lg font-bold leading-snug tracking-tight text-navy-900 md:text-xl">
            <a href="{{ $url }}" class="rounded-sm transition-colors hover:text-navy-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                {{ $startup->nama }}
            </a>
        </h3>
        <p class="flex items-start gap-1.5 text-sm text-slate-600">
            <x-icon name="user" class="mt-0.5 h-4 w-4 text-gold-600" />
            <span>{{ $startup->founder }} &middot; {{ $startup->programStudi?->nama ?? 'STB Cakrawala' }}</span>
        </p>
    </div>

    <p class="line-clamp-2 flex-1 text-sm leading-relaxed text-slate-600 md:text-[15px]">
        {{ $startup->deskripsi }}
    </p>

    <div class="mt-auto pt-1">
        <a href="{{ $url }}"
           class="inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2 sm:min-h-0">
            Lihat Profil
            <x-icon name="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" />
        </a>
    </div>
</article>
