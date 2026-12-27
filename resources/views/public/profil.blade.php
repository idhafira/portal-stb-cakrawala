@extends('layouts.public')

@section('title', 'Profil — STB Cakrawala')

@section('content')
    <x-page-header title="Tentang STB Cakrawala"
                   description="Mengenal jati diri, arah strategis, serta komitmen kami dalam mencetak wirausahawan dan pemimpin bisnis masa depan."
                   :breadcrumbs="['Profil' => null]" />

    {{-- Sambutan Direktur --}}
    <section class="bg-white py-14 md:py-20">
        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-8">
            <div class="relative mx-auto w-full max-w-sm lg:col-span-5">
                <div class="absolute -left-4 -top-4 h-24 w-24 rounded-tl-2xl border-l-4 border-t-4 border-navy-900/20" aria-hidden="true"></div>
                <div class="absolute -bottom-4 -right-4 h-24 w-24 rounded-br-2xl border-b-4 border-r-4 border-gold-400/70" aria-hidden="true"></div>
                <div class="relative rounded-2xl border border-slate-200 bg-white p-3 shadow-card">
                    <img src="{{ asset('images/placeholders/direktur.svg') }}"
                         alt="Ilustrasi Direktur STB Cakrawala, Dr. Ratna Prameswari, M.M."
                         width="800"
                         height="1000"
                         class="aspect-[3/4] w-full rounded-xl object-cover">
                </div>
            </div>

            <div class="flex flex-col gap-4 lg:col-span-7">
                <x-section-heading eyebrow="Sambutan Direktur" title="Mencetak Pemimpin Bisnis yang Berdampak" />

                <p class="text-[15px] leading-relaxed text-slate-600 md:text-base">
                    Selamat datang di Sekolah Tinggi Bisnis Cakrawala. Dunia usaha saat ini menuntut lebih dari sekadar pemahaman teori di ruang kelas&mdash;ia membutuhkan ketangkasan membaca peluang, integritas kepemimpinan, dan keberanian mengeksekusi gagasan nyata.
                </p>
                <p class="text-[15px] leading-relaxed text-slate-600 md:text-base">
                    Sejak awal berdiri, STB Cakrawala merancang kurikulum berbasis praktik yang memadukan penguasaan manajemen, akuntansi, dan bisnis digital dengan bimbingan langsung dari praktisi industri. Setiap mahasiswa didorong untuk menguji ide sejak semester awal.
                </p>
                <p class="text-[15px] leading-relaxed text-slate-600 md:text-base">
                    Melalui inkubator bisnis aktif serta kemitraan dengan ratusan pelaku usaha dan korporasi, kami berkomitmen mendampingi mahasiswa bertumbuh menjadi pendiri usaha maupun profesional yang memberi nilai tambah bagi ekonomi nasional.
                </p>

                <div class="mt-2 border-t border-slate-200 pt-4">
                    <p class="text-lg font-bold text-navy-900">Dr. Ratna Prameswari, M.M.</p>
                    <p class="text-sm text-slate-600">Direktur STB Cakrawala</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="py-14 md:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading align="center" eyebrow="Arah Strategis" title="Visi & Misi Institusi" />

            <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <article class="relative flex flex-col overflow-hidden rounded-2xl bg-navy-900 p-6 text-white shadow-card md:p-8">
                    <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full border border-gold-400/20" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -bottom-20 -left-12 h-48 w-48 rounded-full border border-white/5" aria-hidden="true"></div>

                    <div class="relative flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-gold-500 text-navy-950" aria-hidden="true">
                            <x-icon name="light-bulb" class="h-6 w-6" />
                        </span>
                        <h3 class="text-xl font-bold tracking-tight text-white md:text-2xl">Visi</h3>
                    </div>

                    <blockquote class="relative mt-6 border-l-4 border-gold-400 pl-5">
                        <p class="text-lg font-semibold leading-relaxed text-white md:text-xl">
                            &ldquo;Menjadi sekolah tinggi bisnis unggulan yang melahirkan wirausahawan berintegritas dan berdaya saing global.&rdquo;
                        </p>
                    </blockquote>

                    <p class="relative mt-auto pt-8 text-xs font-bold uppercase tracking-[0.18em] text-gold-400">
                        Peta Jalan Akademik 2025&ndash;2030
                    </p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
                    <div class="flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-navy-50 text-navy-900" aria-hidden="true">
                            <x-icon name="flag" class="h-6 w-6" />
                        </span>
                        <h3 class="text-xl font-bold tracking-tight text-navy-900 md:text-2xl">Misi</h3>
                    </div>

                    <ol class="mt-6 flex flex-col gap-4">
                        @foreach ([
                            'Menyelenggarakan pendidikan bisnis terapan yang relevan dengan kebutuhan industri.',
                            'Mengembangkan riset dan inovasi bisnis yang berdampak bagi masyarakat.',
                            'Membina startup mahasiswa melalui inkubator bisnis yang aktif.',
                            'Membangun kemitraan strategis dengan industri, pemerintah, dan komunitas.',
                        ] as $poin)
                            <li class="flex items-start gap-4">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gold-500 text-sm font-extrabold text-navy-950 tabular-nums" aria-hidden="true">
                                    {{ $loop->iteration }}
                                </span>
                                <p class="pt-1 text-[15px] leading-relaxed text-slate-700">{{ $poin }}</p>
                            </li>
                        @endforeach
                    </ol>
                </article>
            </div>
        </div>
    </section>

    {{-- Nilai Kami --}}
    <section class="border-t border-slate-200 bg-white py-14 md:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading align="center" eyebrow="Nilai Kami" title="Budaya Belajar dan Berkarya"
                               description="Tiga prinsip utama yang menjadi landasan budaya belajar dan berkarya di lingkungan STB Cakrawala." />

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ([
                    ['icon' => 'shield-check', 'title' => 'Integritas', 'description' => 'Menjunjung tinggi etika bisnis, kejujuran akademik, dan akuntabilitas dalam setiap keputusan.'],
                    ['icon' => 'users', 'title' => 'Kolaborasi', 'description' => 'Mempertemukan mahasiswa, dosen, dan mentor industri untuk tumbuh bersama dalam ekosistem terbuka.'],
                    ['icon' => 'trending-up', 'title' => 'Berdampak', 'description' => 'Mengarahkan setiap inovasi bisnis agar memberi manfaat nyata bagi masyarakat dan perekonomian lokal.'],
                ] as $nilai)
                    <article class="group flex h-full flex-col gap-4 rounded-2xl border border-slate-200 bg-surface p-6 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-white hover:shadow-card-hover md:p-7">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-navy-900 text-gold-400 shadow-sm transition-colors group-hover:bg-gold-500 group-hover:text-navy-950" aria-hidden="true">
                            <x-icon :name="$nilai['icon']" class="h-7 w-7" />
                        </span>
                        <h3 class="text-lg font-bold tracking-tight text-navy-900 md:text-xl">{{ $nilai['title'] }}</h3>
                        <p class="text-[15px] leading-relaxed text-slate-600">{{ $nilai['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-14 md:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-cta-banner eyebrow="Penerimaan Mahasiswa Baru"
                          title="Siap Memulai Perjalanan Bisnismu?"
                          description="Konsultasikan pilihan program studi bersama tim admisi atau daftarkan dirimu untuk gelombang akademik terbaru."
                          primary-label="Daftar Sekarang"
                          primary-url="mailto:pmb@stbcakrawala.ac.id?subject=Informasi%20Pendaftaran"
                          secondary-label="Lihat Program Studi"
                          :secondary-url="route('prodi.index')" />
        </div>
    </section>
@endsection
