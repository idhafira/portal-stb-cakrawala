@props([
    'title',
    'description' => null,
    'icon' => 'inbox',
])

<div {{ $attributes->merge([
    'class' => 'flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-white px-6 py-12 text-center shadow-sm',
]) }}>
    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-navy-50 text-navy-700" aria-hidden="true">
        <x-icon :name="$icon" class="h-7 w-7" />
    </span>

    <h3 class="mt-4 text-lg font-bold text-navy-900">{{ $title }}</h3>

    @if ($description)
        <p class="mt-2 max-w-md text-sm leading-relaxed text-slate-600">{{ $description }}</p>
    @endif

    @if (! $slot->isEmpty())
        <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
            {{ $slot }}
        </div>
    @endif
</div>
