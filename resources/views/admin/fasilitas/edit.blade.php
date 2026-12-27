@extends('layouts.admin')

@section('title', 'Edit Fasilitas')

@section('content')
    <div class="mx-auto max-w-5xl space-y-5">
        <div>
            <a href="{{ route('admin.fasilitas.index') }}"
               class="inline-flex min-h-11 items-center gap-1.5 rounded-xl text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke daftar fasilitas
            </a>
            <p class="mt-2 text-sm text-slate-600">
                Perbarui data fasilitas "{{ $fasilitasItem->nama }}". Biarkan gambar kosong jika tidak ingin menggantinya.
            </p>
        </div>

        @include('admin.fasilitas._form', ['fasilitasItem' => $fasilitasItem])
    </div>
@endsection
