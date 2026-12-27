@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'align' => 'left',
    'light' => false,
])

@php
    $alignment = $align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl';
@endphp

<div {{ $attributes->merge(['class' => "flex flex-col gap-3 {$alignment}"]) }}>
    @if ($eyebrow)
        <p class="text-xs font-bold uppercase tracking-[0.18em] {{ $light ? 'text-gold-400' : 'text-gold-600' }}">
            {{ $eyebrow }}
        </p>
    @endif

    <h2 class="text-[28px] font-bold leading-tight tracking-tight md:text-4xl {{ $light ? 'text-white' : 'text-navy-900' }}">
        {{ $title }}
    </h2>

    @if ($description)
        <p class="text-[15px] leading-relaxed md:text-base {{ $light ? 'text-white/80' : 'text-slate-600' }}">
            {{ $description }}
        </p>
    @endif

    {{ $slot }}
</div>
