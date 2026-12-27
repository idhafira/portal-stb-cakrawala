@props(['product'])

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-card-hover">
    <div class="aspect-[4/3] w-full overflow-hidden bg-gold-100">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}"
                 alt="Foto produk: {{ $product->nama }}"
                 loading="lazy"
                 width="600"
                 height="450"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
        @else
            <img src="{{ asset('images/placeholders/produk.svg') }}"
                 alt="Ilustrasi produk: {{ $product->nama }}"
                 loading="lazy"
                 width="600"
                 height="450"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
        @endif
    </div>

    <div class="flex flex-1 flex-col gap-2 p-5">
        <div>
            <span class="inline-flex items-center rounded-full bg-navy-50 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-navy-800">
                Produk
            </span>
        </div>

        <h3 class="text-base font-bold leading-snug tracking-tight text-navy-900 md:text-lg">{{ $product->nama }}</h3>

        @if (filled($product->deskripsi))
            <p class="line-clamp-3 flex-1 text-sm leading-relaxed text-slate-600">{{ $product->deskripsi }}</p>
        @else
            <div class="flex-1"></div>
        @endif

        <p class="pt-2 text-base font-extrabold tracking-tight text-navy-900 tabular-nums">
            @if ($product->harga !== null && $product->harga !== '')
                Rp{{ number_format((float) $product->harga, 0, ',', '.') }}
            @else
                <span class="text-sm font-semibold text-slate-600">Hubungi startup</span>
            @endif
        </p>
    </div>
</article>
