@extends('layouts.public')

@section('title', 'STB Cakrawala — Tumbuhkan Ide, Bangun Bisnis Nyata')

@section('content')
    {{-- 1. Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-navy-900 via-navy-900 to-navy-950 pt-14 pb-24 text-white md:pt-20 md:pb-28">
        <div class="pointer-events-none absolute inset-0" aria-hidden="true"
             style="background-image: radial-gradient(circle at 85% 15%, rgba(201, 162, 39, 0.22), transparent 38%);"></div>
        <div class="pointer-events-none absolute inset-0 opacity-70" aria-hidden="true"
             style="background-image: linear-gradient(to right, rgba(255,255,255,0.035) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.035) 1px, transparent 1px); background-size: 56px 56px;"></div>
        <div class="pointer-events-none absolute -left-24 top-20 h-72 w-72 rounded-full border border-white/10" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-20 -top-24 h-96 w-96 rounded-full border border-gold-400/20" aria-hidden="true"></div>
        <div class="pointer-events-none absolute bottom-10 left-1/3 h-40 w-40 rounded-full border border-white/5" aria-hidden="true"></div>

        <div class="relative mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-10 lg:px-8">
            <div class="lg:col-span-7">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">
                    Sekolah Tinggi Bisnis Cakrawala
                </p>
                <h1 class="mt-5 text-[34px] font-extrabold leading-tight tracking-tight text-white text-balance md:text-5xl lg:text-[56px] lg:leading-[1.08]">
                    Tumbuhkan Ide, Bangun Bisnis Nyata
                </h1>
                <p class="mt-5 max-w-xl text-[15px] leading-relaxed text-white/80 md:text-base">
                    STB Cakrawala memadukan kurikulum bisnis terapan, mentor industri, dan inkubator startup untuk melahirkan wirausahawan yang berintegritas dan berdaya saing global.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    <a href="{{ route('prodi.index') }}"
                       class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-gold-500 px-6 py-3.5 text-sm font-semibold text-navy-950 transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-900">
                        Jelajahi Program Studi
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('inkubator.index') }}"
                       class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-white/40 bg-transparent px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-900">
                        Lihat Startup Mahasiswa
                    </a>
                </div>

                <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-3 text-sm font-medium text-white/90">
                    <li class="flex items-center gap-2">
                        <x-icon name="check-circle" class="h-5 w-5 text-gold-400" />
                        Kurikulum berbasis praktik
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check-circle" class="h-5 w-5 text-gold-400" />
                        Mentor industri
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check-circle" class="h-5 w-5 text-gold-400" />
                        Inkubator bisnis aktif
                    </li>
                </ul>
            </div>

            <div class="relative mx-auto w-full max-w-lg pb-4 lg:col-span-5 lg:max-w-none">
                <div class="absolute -inset-4 rounded-[2rem] bg-gold-400/10 blur-2xl" aria-hidden="true"></div>
                <div class="relative overflow-hidden rounded-3xl border border-white/15 bg-white/10 p-2 shadow-2xl">
                    <img src="{{ asset('images/placeholders/hero.svg') }}"
                         alt="Ilustrasi kampus STB Cakrawala dengan gedung modern, grafik pertumbuhan bisnis, dan produk startup mahasiswa"
                         width="960"
                         height="720"
                         class="aspect-[4/3] w-full rounded-[1.25rem] object-cover">
                </div>

                <div class="absolute -bottom-2 left-2 right-2 rounded-2xl border border-slate-200 bg-white p-4 text-slate-900 shadow-card-hover sm:left-auto sm:right-4 sm:w-64">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gold-100 text-navy-900">
                            <x-icon name="rocket-launch" class="h-6 w-6" />
                        </span>
                        <div>
                            <p class="text-base font-extrabold leading-tight tracking-tight text-navy-900 tabular-nums">
                                {{ $stats['startup'] ?? '48' }} Startup Binaan
                            </p>
                            <p class="mt-0.5 text-xs text-slate-600">Aktif di Inkubator Cakrawala</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Strip statistik --}}
    <section class="-mt-12 relative z-10 md:-mt-14" aria-label="Statistik STB Cakrawala">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-card md:grid-cols-4 md:gap-6 md:p-8">
                @foreach ([
                    ['nilai' => $stats['mahasiswa'] ?? '1.250+', 'label' => 'Mahasiswa'],
                    ['nilai' => $stats['prodi'] ?? '3', 'label' => 'Program Studi'],
                    ['nilai' => $stats['startup'] ?? '48', 'label' => 'Startup Binaan'],
                    ['nilai' => $stats['mitra'] ?? '120+', 'label' => 'Mitra Industri'],
                ] as $item)
                    <div class="flex flex-col items-center justify-center rounded-xl bg-surface px-3 py-4 text-center md:bg-transparent md:p-0">
                        <p class="text-2xl font-extrabold tracking-tight text-navy-900 tabular-nums md:text-3xl">{{ $item['nilai'] }}</p>
                        <p class="mt-1 text-xs font-medium text-slate-600 md:text-sm">{{ $item['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Sambutan Direktur --}}
    <section class="py-14 md:py-20">
        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-8">
            <div class="relative mx-auto w-full max-w-sm lg:col-span-5">
                <div class="absolute -left-4 -top-4 h-24 w-24 rounded-tl-2xl border-l-4 border-t-4 border-navy-900/20" aria-hidden="true"></div>
                <div class="absolute -bottom-4 -right-4 h-24 w-24 rounded-br-2xl border-b-4 border-r-4 border-gold-400/70" aria-hidden="true"></div>
                <div class="relative rounded-2xl border border-slate-200 bg-white p-3 shadow-card">
                    <img src="{{ asset('images/placeholders/direktur.svg') }}"
                         alt="Ilustrasi Direktur STB Cakrawala, Dr. Ratna Prameswari, M.M."
                         width="800"
                         height="1000"
                         loading="lazy"
                         class="aspect-[3/4] w-full rounded-xl object-cover">
                </div>
            </div>

            <div class="flex flex-col gap-4 lg:col-span-7">
                <x-section-heading eyebrow="Sambutan Direktur" title="Mencetak Pemimpin Bisnis yang Berdampak" />

                <blockquote class="border-l-4 border-gold-500 py-1 pl-5">
                    <p class="text-[15px] italic leading-relaxed text-navy-900 md:text-base">
                        &ldquo;Pendidikan bisnis terbaik bukan hanya mengajarkan teori di ruang kelas, melainkan menempa keberanian mahasiswa untuk mengeksekusi ide menjadi solusi nyata bagi masyarakat.&rdquo;
                    </p>
                </blockquote>

                <p class="text-[15px] leading-relaxed text-slate-600 md:text-base">
                    Di Sekolah Tinggi Bisnis Cakrawala, setiap mahasiswa dibimbing langsung oleh praktisi industri dan mentor startup sejak semester pertama. Kami memastikan lulusan memiliki ketajaman analisis finansial, kepekaan digital, dan integritas kepemimpinan.
                </p>
                <p class="text-[15px] leading-relaxed text-slate-600 md:text-base">
                    Melalui ekosistem inkubator kampus yang aktif dan jejaring lebih dari 120 mitra industri, kami membuka jalur akselerasi karier maupun pendirian usaha mandiri yang berkelanjutan.
                </p>

                <div class="flex flex-col gap-2 border-t border-slate-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-lg font-bold text-navy-900">Dr. Ratna Prameswari, M.M.</p>
                        <p class="text-sm text-slate-600">Direktur STB Cakrawala</p>
                    </div>
                    <a href="{{ route('profil') }}"
                       class="inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2 sm:min-h-0">
                        Selengkapnya tentang STB Cakrawala
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Berita & Kegiatan --}}
    <section class="border-y border-slate-200 bg-white py-14 md:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <x-section-heading title="Berita & Kegiatan"
                                   description="Kabar terbaru seputar prestasi mahasiswa, agenda akademik, dan kolaborasi industri." />
                <a href="{{ route('berita.index') }}"
                   class="inline-flex min-h-11 shrink-0 items-center gap-1.5 text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2 sm:min-h-0">
                    Lihat Semua Berita
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            @if ($beritas->isNotEmpty())
                <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ($beritas as $berita)
                        <x-berita-card :berita="$berita" />
                    @endforeach
                </div>
            @else
                <div class="mt-10">
                    <x-empty-state title="Belum ada berita terbaru." description="Kabar dan kegiatan kampus akan segera hadir di halaman ini." icon="inbox" />
                </div>
            @endif
        </div>
    </section>

    {{-- 5. Pengumuman --}}
    <section class="py-14 md:py-20">
        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 items-start gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
            <div class="flex flex-col gap-3 lg:col-span-4">
                <x-section-heading title="Pengumuman"
                                   description="Informasi akademik resmi, jadwal penting, dan pembaruan program beasiswa untuk seluruh sivitas akademika." />
                <a href="{{ route('pengumuman.index') }}"
                   class="inline-flex min-h-11 w-fit items-center gap-1.5 text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2 sm:min-h-0">
                    Lihat Semua Pengumuman
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="flex flex-col gap-4 lg:col-span-8">
                @forelse ($pengumumans as $pengumuman)
                    <x-pengumuman-item :pengumuman="$pengumuman" />
                @empty
                    <x-empty-state title="Belum ada pengumuman." description="Pengumuman resmi terbaru akan tampil di halaman ini." icon="bell" />
                @endforelse
            </div>
        </div>
    </section>

    {{-- 6. Program Studi --}}
    <section class="border-t border-slate-200 bg-white py-14 md:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading align="center" title="Program Studi"
                               description="Tiga program sarjana terapan yang dirancang bersama pemimpin industri untuk menjawab kebutuhan ekonomi modern." />

            @if ($programStudis->isNotEmpty())
                <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ($programStudis as $prodi)
                        <x-prodi-card :prodi="$prodi" :index="$loop->index" />
                    @endforeach
                </div>
            @else
                <div class="mt-10">
                    <x-empty-state title="Belum ada program studi." description="Informasi program studi akan segera ditambahkan." icon="academic-cap" />
                </div>
            @endif
        </div>
    </section>

    {{-- 7. Inkubator Bisnis (modul khusus) --}}
    <section class="relative overflow-hidden bg-navy-900 py-14 text-white md:py-20">
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full border border-white/10" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full border border-gold-400/20" aria-hidden="true"></div>
        <div class="pointer-events-none absolute right-1/4 top-10 h-40 w-40 rounded-full bg-gold-400/5 blur-2xl" aria-hidden="true"></div>

        <div class="relative mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading align="center" eyebrow="Inkubator Bisnis" :light="true"
                               title="Startup Mahasiswa yang Sedang Bertumbuh"
                               description="Usaha rintisan karya mahasiswa STB Cakrawala yang mendapatkan pendampingan bisnis, validasi pasar, dan akses mitra." />

            @if ($featuredStartups->isNotEmpty())
                <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ($featuredStartups as $startup)
                        <x-startup-card :startup="$startup" />
                    @endforeach
                </div>
            @else
                <div class="mt-10">
                    <x-empty-state title="Belum ada startup unggulan." description="Profil startup mahasiswa binaan akan segera tampil di sini." icon="rocket-launch" />
                </div>
            @endif

            <div class="mt-10 flex justify-center">
                <a href="{{ route('inkubator.index') }}"
                   class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-gold-500 px-6 py-3.5 text-sm font-semibold text-navy-950 transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-900">
                    Jelajahi Semua Startup
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </section>

    {{-- 8. Fasilitas Kampus --}}
    <section class="py-14 md:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <x-section-heading title="Fasilitas Kampus"
                                   description="Lingkungan belajar modern yang dirancang untuk mendukung riset, kolaborasi tim, dan simulasi bisnis nyata." />
                <a href="{{ route('fasilitas.index') }}"
                   class="inline-flex min-h-11 shrink-0 items-center gap-1.5 text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2 sm:min-h-0">
                    Lihat Semua Fasilitas
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            @if ($fasilitas->isNotEmpty())
                <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($fasilitas as $item)
                        <x-fasilitas-card :fasilitas="$item" />
                    @endforeach
                </div>
            @else
                <div class="mt-10">
                    <x-empty-state title="Belum ada fasilitas kampus." description="Informasi fasilitas akan segera ditambahkan." icon="building-office" />
                </div>
            @endif
        </div>
    </section>

    {{-- 9. CTA banner --}}
    <section class="pb-14 md:pb-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-cta-banner variant="gold"
                          eyebrow="Penerimaan Mahasiswa Baru"
                          title="Siap Memulai Perjalanan Bisnismu?"
                          description="Pendaftaran mahasiswa baru tahun akademik 2026/2027 telah dibuka. Konsultasikan pilihan program studimu hari ini."
                          primary-label="Hubungi Kami"
                          primary-url="mailto:info@stbcakrawala.ac.id?subject=Informasi%20Penerimaan%20Mahasiswa%20Baru"
                          secondary-label="Lihat Program Studi"
                          :secondary-url="route('prodi.index')" />
        </div>
    </section>
@endsection
