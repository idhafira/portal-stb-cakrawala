@extends('layouts.public')

@section('title', 'Pengumuman — STB Cakrawala')

@section('content')
    <x-page-header title="Pengumuman"
                   description="Informasi resmi terbaru untuk mahasiswa dan civitas akademika Sekolah Tinggi Bisnis Cakrawala."
                   :breadcrumbs="['Pengumuman' => null]" />

    <section class="py-14 md:py-20">
        <div class="mx-auto flex w-full max-w-4xl flex-col gap-6 px-4 sm:px-6 lg:px-8">
            @forelse ($pengumumans as $pengumuman)
                <x-pengumuman-item :pengumuman="$pengumuman" />
            @empty
                <x-empty-state title="Belum ada pengumuman."
                               description="Belum ada pengumuman resmi yang diterbitkan saat ini. Silakan kembali lagi nanti."
                               icon="bell">
                    <a href="{{ route('home') }}"
                       class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-navy-900/20 px-5 py-3 text-sm font-semibold text-navy-900 transition-colors hover:bg-navy-900/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        Kembali ke Beranda
                    </a>
                </x-empty-state>
            @endforelse

            @if ($pengumumans->hasPages())
                <div class="pt-2">
                    {{ $pengumumans->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
