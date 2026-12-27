@props([
    'title',
    'description' => null,
    'breadcrumbs' => [],
    'width' => 'wide',
])

<section {{ $attributes->merge(['class' => 'border-b border-slate-200 bg-surface pt-8 pb-8 md:pt-10 md:pb-10']) }}>
    <div class="mx-auto w-full {{ $width === 'narrow' ? 'max-w-3xl' : 'max-w-7xl' }} px-4 sm:px-6 lg:px-8">
        @if (count($breadcrumbs) > 0)
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-500">
                    <li>
                        <a href="{{ route('home') }}"
                           class="inline-flex min-h-11 items-center rounded-md font-medium text-slate-600 transition-colors hover:text-navy-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 sm:min-h-0">
                            Beranda
                        </a>
                    </li>
                    @foreach ($breadcrumbs as $label => $url)
                        <li aria-hidden="true" class="text-slate-400">/</li>
                        <li class="min-w-0">
                            @if (is_string($url) && $url !== '')
                                <a href="{{ $url }}"
                                   class="inline-flex min-h-11 items-center rounded-md font-medium text-slate-600 transition-colors hover:text-navy-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 sm:min-h-0">
                                    {{ $label }}
                                </a>
                            @else
                                <span class="inline-flex min-h-11 items-center font-semibold text-navy-900 sm:min-h-0" aria-current="page">
                                    {{ $label }}
                                </span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif

        <h1 class="mt-4 text-[34px] font-extrabold leading-tight tracking-tight text-navy-900 text-balance md:text-5xl">
            {{ $title }}
        </h1>

        @if ($description)
            <p class="mt-3 max-w-2xl text-[15px] leading-relaxed text-slate-600 md:text-base">
                {{ $description }}
            </p>
        @endif

        {{ $slot }}
    </div>
</section>
