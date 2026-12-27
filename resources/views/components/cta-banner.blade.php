@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'variant' => 'navy',
    'primaryLabel' => 'Daftar Sekarang',
    'primaryUrl' => 'mailto:pmb@stbcakrawala.ac.id?subject=Informasi%20Pendaftaran',
    'secondaryLabel' => null,
    'secondaryUrl' => null,
])

@php
    $isGold = $variant === 'gold';
@endphp

<div {{ $attributes->merge([
    'class' => 'relative overflow-hidden rounded-2xl p-6 shadow-card sm:p-8 md:p-10 lg:p-12 '
        . ($isGold
            ? 'border border-gold-400/50 bg-gold-100'
            : 'border border-navy-700/60 bg-gradient-to-r from-navy-900 to-navy-950 text-white'),
]) }}>
    <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border {{ $isGold ? 'border-gold-500/25' : 'border-gold-400/20' }}" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-16 h-56 w-56 rounded-full {{ $isGold ? 'bg-navy-900/5' : 'bg-gold-400/5' }}" aria-hidden="true"></div>

    <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between lg:gap-10">
        <div class="max-w-2xl">
            @if ($eyebrow)
                <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.18em] {{ $isGold ? 'text-navy-700' : 'text-gold-400' }}">
                    <span class="inline-block h-1.5 w-1.5 rounded-full {{ $isGold ? 'bg-navy-700' : 'bg-gold-400' }}" aria-hidden="true"></span>
                    {{ $eyebrow }}
                </p>
            @endif

            <h2 class="mt-3 text-[26px] font-bold leading-tight tracking-tight text-balance sm:text-[28px] md:text-4xl {{ $isGold ? 'text-navy-950' : 'text-white' }}">
                {{ $title }}
            </h2>

            @if ($description)
                <p class="mt-4 text-[15px] leading-relaxed md:text-base {{ $isGold ? 'text-slate-700' : 'text-white/80' }}">
                    {{ $description }}
                </p>
            @endif
        </div>

        <div class="flex shrink-0 flex-col gap-3 sm:flex-row lg:flex-col xl:flex-row">
            <a href="{{ $primaryUrl }}"
               class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 {{ $isGold
                   ? 'bg-navy-900 text-white hover:bg-navy-800 focus-visible:ring-navy-900'
                   : 'bg-gold-500 text-navy-950 hover:bg-gold-400 focus-visible:ring-gold-400 focus-visible:ring-offset-navy-950' }}">
                {{ $primaryLabel }}
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>

            @if ($secondaryLabel && $secondaryUrl)
                <a href="{{ $secondaryUrl }}"
                   class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border px-5 py-3 text-sm font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 {{ $isGold
                       ? 'border-navy-900/25 text-navy-900 hover:bg-navy-900/5 focus-visible:ring-navy-900'
                       : 'border-white/40 text-white hover:bg-white/10 focus-visible:ring-gold-400 focus-visible:ring-offset-navy-950' }}">
                    {{ $secondaryLabel }}
                </a>
            @endif
        </div>
    </div>
</div>
