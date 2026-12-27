@props(['pengumuman', 'compact' => false])

@php
    $tanggal = \Illuminate\Support\Carbon::parse($pengumuman->published_at ?? $pengumuman->created_at ?? now())->locale('id');
    $url = route('pengumuman.show', $pengumuman->slug);
@endphp

<a href="{{ $url }}"
   class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:border-gold-400 hover:shadow-card-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2 {{ $compact ? '' : 'md:p-5' }}">
    <span class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-xl bg-gold-100 text-navy-950 ring-1 ring-inset ring-gold-400/30" aria-hidden="true">
        <span class="text-xl font-extrabold leading-none tabular-nums">{{ $tanggal->format('d') }}</span>
        <span class="mt-1 text-[11px] font-bold uppercase tracking-wider text-navy-700">{{ $tanggal->translatedFormat('M') }}</span>
    </span>

    <span class="min-w-0 flex-1">
        <span class="block text-base font-bold leading-snug tracking-tight text-navy-900 transition-colors group-hover:text-navy-700 {{ $compact ? '' : 'md:text-lg' }}">
            {{ $pengumuman->judul }}
        </span>

        @if ($compact)
            <span class="mt-1.5 inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">
                <x-icon name="calendar" class="h-3.5 w-3.5" />
                <x-date :date="$pengumuman->published_at ?? $pengumuman->created_at" format="short" />
            </span>
        @else
            @if (filled($pengumuman->ringkasan))
                <span class="mt-1 line-clamp-2 block text-sm leading-relaxed text-slate-600">
                    {{ $pengumuman->ringkasan }}
                </span>
            @endif
            <span class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-navy-900 transition-colors group-hover:text-gold-600">
                Lihat Detail
                <x-icon name="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" />
            </span>
        @endif
    </span>

    <span class="hidden h-10 w-10 shrink-0 items-center justify-center rounded-full bg-surface text-navy-900 transition-colors group-hover:bg-gold-100 sm:flex" aria-hidden="true">
        <x-icon name="chevron-right" class="h-5 w-5" />
    </span>
</a>
