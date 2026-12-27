@php
    $jelajahi = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Profil Kampus', 'route' => 'profil'],
        ['label' => 'Program Studi', 'route' => 'prodi.index'],
        ['label' => 'Berita & Kegiatan', 'route' => 'berita.index'],
        ['label' => 'Pengumuman', 'route' => 'pengumuman.index'],
        ['label' => 'Fasilitas', 'route' => 'fasilitas.index'],
    ];

    $layanan = [
        ['label' => 'Inkubator Bisnis', 'route' => 'inkubator.index'],
        ['label' => 'Program Studi', 'route' => 'prodi.index'],
        ['label' => 'Fasilitas Kampus', 'route' => 'fasilitas.index'],
        ['label' => 'Admisi Mahasiswa', 'url' => 'mailto:pmb@stbcakrawala.ac.id?subject=Informasi%20Pendaftaran'],
    ];
@endphp

<footer class="bg-navy-950 text-slate-300">
    <div class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 md:py-16 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12 lg:gap-8">
            <div class="lg:col-span-4">
                <a href="{{ route('home') }}"
                   class="inline-flex min-h-11 items-center gap-3 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-950">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-500 text-xl font-extrabold text-navy-950" aria-hidden="true">C</span>
                    <span class="flex flex-col leading-none">
                        <span class="text-[17px] font-extrabold tracking-tight text-white">STB Cakrawala</span>
                        <span class="mt-1 text-[11px] font-medium text-slate-400">Sekolah Tinggi Bisnis</span>
                    </span>
                </a>

                <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-300">
                    Mencetak wirausahawan dan pemimpin bisnis modern melalui kurikulum terapan, bimbingan mentor industri, dan inkubator startup aktif.
                </p>

                <div class="mt-6 flex items-center gap-2">
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram STB Cakrawala"
                       class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-200 transition-colors hover:border-gold-400/50 hover:bg-white/10 hover:text-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-950">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3.5" y="3.5" width="17" height="17" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.2" cy="6.8" r="0.8" fill="currentColor" stroke="none" />
                        </svg>
                    </a>
                    <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn STB Cakrawala"
                       class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-200 transition-colors hover:border-gold-400/50 hover:bg-white/10 hover:text-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-950">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M6.94 8.5H3.56V20h3.38V8.5ZM5.25 3.5a1.97 1.97 0 1 0 0 3.94 1.97 1.97 0 0 0 0-3.94ZM20.44 13.28c0-3.08-1.64-4.51-3.83-4.51a3.3 3.3 0 0 0-3 1.66V8.5H10.2V20h3.38v-6.07c0-1.6.3-3.15 2.29-3.15 1.95 0 1.97 1.83 1.97 3.25V20h3.38l.22-6.72Z" />
                        </svg>
                    </a>
                    <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube STB Cakrawala"
                       class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-200 transition-colors hover:border-gold-400/50 hover:bg-white/10 hover:text-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-950">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="2.75" y="5.5" width="18.5" height="13" rx="4" />
                            <path d="m10 9.25 5 2.75-5 2.75v-5.5Z" fill="currentColor" stroke="none" />
                        </svg>
                    </a>
                    <a href="mailto:info@stbcakrawala.ac.id" aria-label="Email STB Cakrawala"
                       class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-200 transition-colors hover:border-gold-400/50 hover:bg-white/10 hover:text-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-950">
                        <x-icon name="envelope" class="h-5 w-5" />
                    </a>
                </div>
            </div>

            <nav class="lg:col-span-2" aria-label="Jelajahi">
                <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-white">Jelajahi</h2>
                <ul class="mt-4 flex flex-col sm:gap-1">
                    @foreach ($jelajahi as $tautan)
                        <li>
                            <a href="{{ route($tautan['route']) }}"
                               class="inline-flex min-h-11 items-center text-sm text-slate-300 transition-colors hover:text-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 sm:min-h-0">
                                {{ $tautan['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <nav class="lg:col-span-3" aria-label="Layanan">
                <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-white">Layanan</h2>
                <ul class="mt-4 flex flex-col sm:gap-1">
                    @foreach ($layanan as $tautan)
                        <li>
                            <a href="{{ isset($tautan['route']) ? route($tautan['route']) : $tautan['url'] }}"
                               class="inline-flex min-h-11 items-center text-sm text-slate-300 transition-colors hover:text-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 sm:min-h-0">
                                {{ $tautan['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="lg:col-span-3">
                <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-white">Kontak</h2>
                <ul class="mt-4 flex flex-col gap-3 text-sm text-slate-300">
                    <li class="flex items-start gap-3">
                        <x-icon name="map-pin" class="mt-0.5 h-4 w-4 text-gold-400" />
                        <span>Jl. Cakrawala No. 21, Bandung</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-icon name="phone" class="mt-0.5 h-4 w-4 text-gold-400" />
                        <a href="tel:+622212345678"
                           class="inline-flex min-h-11 items-center transition-colors hover:text-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 sm:min-h-0">
                            (022) 1234-5678
                        </a>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-icon name="envelope" class="mt-0.5 h-4 w-4 text-gold-400" />
                        <a href="mailto:info@stbcakrawala.ac.id"
                           class="inline-flex min-h-11 items-center break-all transition-colors hover:text-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 sm:min-h-0">
                            info@stbcakrawala.ac.id
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; 2026 Sekolah Tinggi Bisnis Cakrawala. All rights reserved.</p>
            <p>Portal Resmi STB Cakrawala &middot; Bandung</p>
        </div>
    </div>
</footer>
