@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('content')
    <div class="mx-auto max-w-5xl space-y-5">
        <div>
            <a href="{{ route('admin.berita.index') }}"
               class="inline-flex min-h-11 items-center gap-1.5 rounded-xl text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke daftar berita
            </a>
            <p class="mt-2 text-sm text-slate-600">
                Lengkapi data berita baru. Berita berstatus Draft tidak akan tampil di halaman publik.
            </p>
        </div>

        @include('admin.berita._form', ['berita' => $berita])
    </div>
@endsection
