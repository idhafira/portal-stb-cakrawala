@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="mx-auto max-w-5xl space-y-5">
        <div>
            <a href="{{ route('admin.pengguna.index') }}"
               class="inline-flex min-h-11 items-center gap-1.5 rounded-xl text-sm font-semibold text-navy-900 transition-colors hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke daftar pengguna
            </a>
            <p class="mt-2 text-sm text-slate-600">
                Perbarui akun "{{ $pengguna->name }}". Biarkan password kosong jika tidak ingin menggantinya.
            </p>
        </div>

        @include('admin.pengguna._form', ['pengguna' => $pengguna])
    </div>
@endsection
