@props(['berita', 'featured' => false])

@php
    $url = route('berita.show', $berita->slug);
    $tanggal = $berita->published_at ?? $berita->created_at;
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-navy-900/15 hover:shadow-card-hover">
    <div class="aspect-[16/10] w-full overflow-hidden bg-navy-50">
        @if ($berita->image_url)
            <img src="{{ $berita->image_url }}"
                 alt="Foto sampul berita: {{ $berita->judul }}"
                 loading="lazy"
                 width="640"
                 height="400"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
        @else
            <img src="{{ asset('images/placeholders/berita.svg') }}"
                 alt="Ilustrasi berita: {{ $berita->judul }}"
                 loading="lazy"
                 width="640"
                 height="400"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
        @endif
    </div>

    <div class="flex flex-1 flex-col gap-3 p-5 md:p-6">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-xs font-medium text-slate-600">
            <x-badge color="gold">Berita</x-badge>
            <span class="inline-flex items-center gap-1.5">
                <x-icon name="calendar" class="h-4 w-4 text-gold-600" />
                <x-date :date="$tanggal" format="short" />
            </span>
            <span class="inline-flex items-center gap-1.5">
                <x-icon name="user" class="h-4 w-4 text-gold-600" />
                {{ $berita->user->name ?? 'Humas STB Cakrawala' }}
            </span>
        </div>

        <h3 class="text-lg font-bold leading-snug tracking-tight text-navy-900 md:text-xl {{ $featured ? '' : 'line-clamp-2' }}">
            <a href="{{ $url }}" class="rounded-sm transition-colors hover:text-navy-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                {{ $berita->judul }}
            </a>
        </h3>

        @if (filled($berita->ringkasan))
            <p class="line-clamp-2 flex-1 text-sm leading-relaxed text-slate-600 md:text-[15px]">
                {{ $berita->ringkasan }}
            </p>
        @else
            <p class="line-clamp-2 flex-1 text-sm leading-relaxed text-slate-600 md:text-[15px]">
                {{ \Illuminate\Support\Str::limit(strip_tags((string) $berita->isi), 140) }}
            </p>
        @endif

        <div class="mt-auto pt-1">
            <a href="{{ $url }}"
               class="inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2 sm:min-h-0">
                Baca selengkapnya
                <x-icon name="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" />
            </a>
        </div>
    </div>
</article>
