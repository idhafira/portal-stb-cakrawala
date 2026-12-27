@props(['fasilitas', 'large' => false])

<article class="group relative aspect-[4/3] overflow-hidden rounded-2xl border border-slate-200 bg-navy-900 shadow-sm transition duration-200 hover:shadow-card-hover">
    @if ($fasilitas->image_url)
        <img src="{{ $fasilitas->image_url }}"
             alt="Foto fasilitas: {{ $fasilitas->nama }}"
             loading="lazy"
             width="800"
             height="600"
             class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
    @else
        <img src="{{ asset('images/placeholders/fasilitas.svg') }}"
             alt="Ilustrasi fasilitas: {{ $fasilitas->nama }}"
             loading="lazy"
             width="800"
             height="600"
             class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
    @endif

    <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-navy-950/55 to-transparent" aria-hidden="true"></div>

    <div class="absolute inset-x-0 bottom-0 flex flex-col gap-1.5 p-5 md:p-6 {{ $large ? 'lg:p-7' : '' }}">
        <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-gold-400">Fasilitas Kampus</span>
        <h3 class="text-lg font-bold leading-snug tracking-tight text-white md:text-xl">{{ $fasilitas->nama }}</h3>
        <p class="line-clamp-2 text-sm leading-relaxed text-white/85 md:line-clamp-3 {{ $large ? 'md:text-[15px]' : '' }}">
            {{ $fasilitas->deskripsi }}
        </p>
    </div>
</article>
