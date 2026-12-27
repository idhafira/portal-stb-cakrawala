@extends('layouts.admin')

@section('title', 'Edit Startup')

@section('content')
    <div class="mx-auto max-w-6xl space-y-5">
        <div>
            <a href="{{ route('admin.startups.index') }}"
               class="inline-flex min-h-11 items-center gap-1.5 rounded-xl text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke daftar startup
            </a>
            <p class="mt-2 text-sm text-slate-600">
                Perbarui profil startup "{{ $startup->nama }}" beserta produk-produknya.
            </p>
        </div>

        @include('admin.startups._form', [
            'startup' => $startup,
            'programStudis' => $programStudis,
            'initialProducts' => $initialProducts,
        ])
    </div>
@endsection
