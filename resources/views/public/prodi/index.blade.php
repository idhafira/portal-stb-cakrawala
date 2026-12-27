@extends('layouts.public')

@section('title', 'Program Studi — STB Cakrawala')

@section('content')
    <x-page-header title="Program Studi"
                   description="Tiga pilihan program sarjana terapan dengan kurikulum berbasis proyek bisnis, sertifikasi profesi, dan akses penuh ke inkubator startup."
                   :breadcrumbs="['Program Studi' => null]" />

    <section class="py-14 md:py-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($programStudis->isNotEmpty())
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($programStudis as $prodi)
                        <x-prodi-card :prodi="$prodi" :index="$loop->index" detailed />
                    @endforeach
                </div>
            @else
                <x-empty-state title="Belum ada program studi."
                               description="Informasi program studi akan segera ditambahkan. Silakan kembali lagi nanti."
                               icon="academic-cap">
                    <a href="{{ route('home') }}"
                       class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-navy-900/20 px-5 py-3 text-sm font-semibold text-navy-900 transition-colors hover:bg-navy-900/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        Kembali ke Beranda
                    </a>
                </x-empty-state>
            @endif
        </div>
    </section>

    <section class="border-t border-slate-200 bg-white pt-14 pb-14 md:pt-20 md:pb-20">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-cta-banner eyebrow="Bantuan Pemilihan Jurusan"
                          title="Masih Menentukan Program yang Tepat?"
                          description="Jadwalkan sesi konsultasi gratis bersama penasihat akademik STB Cakrawala untuk mengenal kurikulum dan prospek karier tiap prodi."
                          primary-label="Konsultasi Program"
                          primary-url="mailto:pmb@stbcakrawala.ac.id?subject=Konsultasi%20Program%20Studi"
                          secondary-label="Lihat Inkubator Bisnis"
                          :secondary-url="route('inkubator.index')" />
        </div>
    </section>
@endsection
