@extends('layouts.public')

@section('title', 'Fasilitas Kampus — STB Cakrawala')

@section('content')
    <x-page-header title="Fasilitas Kampus"
                   description="Ekosistem fisik modern yang dirancang untuk mendukung riset pasar, simulasi bisnis, dan kolaborasi startup mahasiswa."
                   :breadcrumbs="['Fasilitas' => null]" />

    <section class="py-14 md:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($fasilitas->isNotEmpty())
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($fasilitas as $item)
                        <x-fasilitas-card :fasilitas="$item" large />
                    @endforeach
                </div>
            @else
                <x-empty-state title="Belum ada fasilitas kampus."
                               description="Informasi fasilitas kampus akan segera ditambahkan. Silakan kembali lagi nanti."
                               icon="building-office">
                    <a href="{{ route('home') }}"
                       class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-navy-900/20 px-5 py-3 text-sm font-semibold text-navy-900 transition-colors hover:bg-navy-900/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        Kembali ke Beranda
                    </a>
                </x-empty-state>
            @endif
        </div>
    </section>

    {{-- Strip statistik singkat --}}
    <section class="border-y border-slate-200 bg-white py-10 md:py-12" aria-label="Statistik fasilitas">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                @foreach ([
                    ['nilai' => '4', 'label' => 'Fasilitas Unggulan'],
                    ['nilai' => '3', 'label' => 'Laboratorium'],
                    ['nilai' => '24 Jam', 'label' => 'Akses Co-working'],
                ] as $item)
                    <div class="flex flex-col items-center justify-center rounded-2xl bg-surface px-4 py-6 text-center">
                        <p class="text-2xl font-extrabold tracking-tight text-navy-900 tabular-nums md:text-3xl">{{ $item['nilai'] }}</p>
                        <p class="mt-1 text-sm font-medium text-slate-600">{{ $item['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-14 md:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-cta-banner eyebrow="Kunjungan Kampus"
                          title="Ingin Melihat Langsung Suasana Kampus?"
                          description="Jadwalkan tur kampus bersama tim STB Cakrawala dan rasakan langsung pengalaman belajar di ruang inkubator dan laboratorium kami."
                          primary-label="Jadwalkan Kunjungan"
                          primary-url="mailto:info@stbcakrawala.ac.id?subject=Jadwalkan%20Kunjungan%20Kampus"
                          secondary-label="Daftar Sekarang"
                          secondary-url="mailto:pmb@stbcakrawala.ac.id?subject=Informasi%20Pendaftaran" />
        </div>
    </section>
@endsection
