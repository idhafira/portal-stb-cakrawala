@props(['content' => ''])

@php
    $paragraf = array_values(array_filter(
        array_map('trim', preg_split('/\R{2,}/u', trim((string) $content)) ?: []),
        fn ($teks) => $teks !== ''
    ));
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-5 text-[15px] leading-relaxed text-slate-700 md:text-base']) }}>
    @foreach ($paragraf as $teks)
        <p class="whitespace-pre-line">{{ $teks }}</p>
    @endforeach
</div>
