@props(['prodi', 'index' => 0, 'detailed' => false])

@php
    $nama = strtolower((string) $prodi->nama);
    $icon = str_contains($nama, 'akuntansi')
        ? 'calculator'
        : (str_contains($nama, 'digital') ? 'rocket-launch' : 'chart-bar');

    $akreditasi = filled($prodi->akreditasi ?? null) ? $prodi->akreditasi : 'Baik Sekali';
    $gelar = filled($prodi->gelar ?? null) ? $prodi->gelar : '-';
    $jenjang = filled($prodi->jenjang ?? null) ? $prodi->jenjang : 'S1';
@endphp

<article class="group relative flex h-full flex-col gap-4 overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-card-hover {{ $detailed ? 'border-t-4 border-t-gold-500 md:p-7' : '' }}">
    <div class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gold-500 opacity-0 transition-opacity duration-200 group-hover:opacity-100" aria-hidden="true"></div>

    <header class="flex items-start justify-between gap-3">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-navy-50 text-navy-900 {{ $detailed ? 'h-14 w-14' : '' }}">
            <x-icon :name="$icon" class="h-6 w-6 {{ $detailed ? 'h-7 w-7' : '' }}" />
        </span>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-gold-100 px-3 py-1 text-xs font-semibold leading-none text-navy-900 ring-1 ring-inset ring-gold-500/30">
            <x-icon name="check-circle" class="h-3.5 w-3.5 text-gold-600" />
            Akreditasi: {{ $akreditasi }}
        </span>
    </header>

    <div class="flex flex-1 flex-col gap-2">
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-500">Jenjang {{ $jenjang }}</p>
        <h3 class="text-lg font-bold leading-snug tracking-tight text-navy-900 md:text-xl">{{ $prodi->nama }}</h3>
        <p class="text-sm font-semibold text-navy-700">{{ $gelar }}</p>
        <p class="mt-1 text-sm leading-relaxed text-slate-600 md:text-[15px]">{{ $prodi->deskripsi }}</p>
    </div>

    @if ($detailed)
        <dl class="grid grid-cols-2 gap-3 rounded-xl border border-slate-200 bg-surface p-3.5 text-xs">
            <div>
                <dt class="font-medium text-slate-500">Jenjang</dt>
                <dd class="mt-0.5 font-semibold text-navy-900">{{ $jenjang }}</dd>
            </div>
            <div>
                <dt class="font-medium text-slate-500">Masa Studi</dt>
                <dd class="mt-0.5 font-semibold text-navy-900">8 Semester</dd>
            </div>
            <div class="col-span-2">
                <dt class="font-medium text-slate-500">Gelar</dt>
                <dd class="mt-0.5 font-semibold text-navy-900">Gelar: {{ $gelar }}</dd>
            </div>
        </dl>

        <div class="mt-auto pt-1">
            <a href="mailto:pmb@stbcakrawala.ac.id?subject=Konsultasi%20Program%20Studi%20{{ rawurlencode($prodi->nama) }}"
               class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-3 text-sm font-semibold text-navy-950 transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                Konsultasi Program
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    @else
        <div class="mt-auto pt-1">
            <a href="{{ route('prodi.index') }}"
               class="inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2 sm:min-h-0">
                Pelajari Program
                <x-icon name="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" />
            </a>
        </div>
    @endif
</article>
