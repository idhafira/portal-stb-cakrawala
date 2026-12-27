@props(['color' => 'navy'])

@php
    $colors = [
        'navy' => 'bg-navy-50 text-navy-800 ring-1 ring-inset ring-navy-900/10',
        'gold' => 'bg-gold-100 text-gold-600 ring-1 ring-inset ring-gold-500/20',
        'green' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20',
        'slate' => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-500/15',
    ];
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold leading-none '
        . ($colors[$color] ?? $colors['navy']),
]) }}>{{ $slot }}</span>
