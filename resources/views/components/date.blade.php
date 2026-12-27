@props(['date' => null, 'format' => 'long'])

@php
    $tanggal = \Illuminate\Support\Carbon::parse($date ?? now())->locale('id');
    $teksTanggal = $format === 'short'
        ? $tanggal->translatedFormat('d M Y')
        : $tanggal->translatedFormat('d F Y');
@endphp

<time {{ $attributes->merge(['datetime' => $tanggal->toDateString()]) }}>{{ $teksTanggal }}</time>
