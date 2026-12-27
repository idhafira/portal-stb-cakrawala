@extends('layouts.admin')

@section('title', 'Kelola Berita')

@section('content')
    <div x-data="{ deleteOpen: false, deleteName: '', deleteAction: '' }"
         x-on:keydown.escape.window="deleteOpen = false"
         class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-600">
                {{ $beritas->total() }} berita tersimpan. Kelola berita dan pengumuman kegiatan kampus STB Cakrawala.
            </p>
            <a href="{{ route('admin.berita.create') }}"
               class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-bold text-navy-950 shadow-sm transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Berita
            </a>
        </div>

        <form method="GET" action="{{ route('admin.berita.index') }}"
              class="flex flex-col gap-2.5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
            <label for="berita-q" class="sr-only">Cari berita</label>
            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400" aria-hidden="true">
                    <x-icon name="magnifying-glass" class="h-4 w-4" />
                </span>
                <input id="berita-q"
                       name="q"
                       type="search"
                       value="{{ $q }}"
                       placeholder="Cari judul atau slug berita..."
                       class="block min-h-11 w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20">
            </div>
            <div class="flex gap-2.5">
                <button type="submit"
                        class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-xl bg-navy-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-navy-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2 sm:flex-none">
                    Cari
                </button>
                @if ($q)
                    <a href="{{ route('admin.berita.index') }}"
                       class="inline-flex min-h-11 flex-1 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-navy-900 transition-colors hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 sm:flex-none">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">Judul</th>
                            <th scope="col" class="px-5 py-3.5">Status</th>
                            <th scope="col" class="px-5 py-3.5">Penulis</th>
                            <th scope="col" class="px-5 py-3.5">Tanggal Terbit</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($beritas as $berita)
                            <tr class="align-top hover:bg-slate-50/70">
                                <td class="min-w-[220px] max-w-[320px] px-5 py-4">
                                    <p class="line-clamp-2 font-bold text-navy-900">{{ $berita->judul }}</p>
                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $berita->slug }}</p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    @if ($berita->status === 'published')
                                        <x-badge color="green">Terbit</x-badge>
                                    @else
                                        <x-badge color="gold">Draft</x-badge>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    {{ $berita->user->name ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    @if ($berita->published_at)
                                        <x-date :date="$berita->published_at" format="short" />
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.berita.edit', $berita) }}"
                                           class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-navy-900 transition-colors hover:border-gold-400 hover:bg-gold-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500"
                                           aria-label="Edit berita {{ $berita->judul }}">
                                            <x-icon name="pencil-square" class="h-4 w-4" />
                                            Edit
                                        </a>
                                        <button type="button"
                                                x-on:click="deleteOpen = true; deleteName = @js('Berita: ' . $berita->judul); deleteAction = @js(route('admin.berita.destroy', $berita));"
                                                class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-xs font-semibold text-rose-700 transition-colors hover:bg-rose-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500"
                                                aria-label="Hapus berita {{ $berita->judul }}">
                                            <x-icon name="trash" class="h-4 w-4" />
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center">
                                    <p class="text-sm font-semibold text-slate-700">
                                        {{ $q ? 'Berita tidak ditemukan.' : 'Belum ada berita.' }}
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $q ? 'Coba kata kunci lain atau reset pencarian.' : 'Mulai dengan menambahkan berita pertama.' }}
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($beritas->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $beritas->links() }}
                </div>
            @endif
        </div>

        <x-admin.delete-modal />
    </div>
@endsection
