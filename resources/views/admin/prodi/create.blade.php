@extends('layouts.admin')

@section('title', 'Tambah Program Studi')

@section('content')
    <div class="mx-auto max-w-5xl space-y-5">
        <div>
            <a href="{{ route('admin.prodi.index') }}"
               class="inline-flex min-h-11 items-center gap-1.5 rounded-xl text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke daftar program studi
            </a>
            <p class="mt-2 text-sm text-slate-600">
                Tambahkan program studi baru. Data langsung tampil di halaman publik Program Studi.
            </p>
        </div>

        @include('admin.prodi._form', ['prodi' => $prodi])
    </div>
@endsection
