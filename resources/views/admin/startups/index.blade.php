@extends('layouts.admin')

@section('title', 'Kelola Inkubator Bisnis')

@section('content')
    <div x-data="{ deleteOpen: false, deleteName: '', deleteAction: '' }"
         x-on:keydown.escape.window="deleteOpen = false"
         class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-600">
                {{ $startups->total() }} startup terdaftar beserta produknya. Kelola data startup binaan Inkubator Bisnis Mahasiswa.
            </p>
            <a href="{{ route('admin.startups.create') }}"
               class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-bold text-navy-950 shadow-sm transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Startup
            </a>
        </div>

        <form method="GET" action="{{ route('admin.startups.index') }}"
              class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_180px_180px_auto] xl:items-end">
                <div class="sm:col-span-2 xl:col-span-1">
                    <label for="startup-q" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Cari Startup</label>
                    <input id="startup-q"
                           name="q"
                           type="search"
                           value="{{ $q }}"
                           placeholder="Nama startup atau founder..."
                           class="block min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20">
                </div>

                <div>
                    <label for="startup-kategori" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Kategori</label>
                    <select id="startup-kategori"
                            name="kategori"
                            class="block min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $item)
                            <option value="{{ $item }}" @selected($kategori === $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="startup-status" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Status</label>
                    <select id="startup-status"
                            name="status"
                            class="block min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2.5 sm:col-span-2 xl:col-span-1">
                    <button type="submit"
                            class="inline-flex min-h-11 flex-1 items-center justify-center rounded-xl bg-navy-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-navy-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2 xl:flex-none">
                        Terapkan
                    </button>
                    @if ($q || $kategori || $status)
                        <a href="{{ route('admin.startups.index') }}"
                           class="inline-flex min-h-11 flex-1 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-navy-900 transition-colors hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 xl:flex-none">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">Startup</th>
                            <th scope="col" class="px-5 py-3.5">Kategori</th>
                            <th scope="col" class="px-5 py-3.5">Status</th>
                            <th scope="col" class="px-5 py-3.5">Program Studi</th>
                            <th scope="col" class="px-5 py-3.5">Produk</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($startups as $startup)
                            <tr class="align-top hover:bg-slate-50/70">
                                <td class="min-w-[220px] max-w-[300px] px-5 py-4">
                                    <div class="flex items-start gap-3">
                                        @if ($startup->logo_url)
                                            <img src="{{ $startup->logo_url }}"
                                                 alt="Logo {{ $startup->nama }}"
                                                 class="h-10 w-10 shrink-0 rounded-xl border border-slate-200 bg-white object-cover">
                                        @else
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-navy-50 text-xs font-extrabold text-navy-900" aria-hidden="true">
                                                {{ strtoupper(mb_substr($startup->nama, 0, 2)) }}
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-bold text-navy-900">{{ $startup->nama }}</p>
                                            <p class="mt-0.5 text-xs text-slate-500">{{ $startup->founder }} &middot; {{ $startup->tahun_berdiri }}</p>
                                            @if ($startup->is_featured)
                                                <span class="mt-1.5 inline-flex"><x-badge color="gold">Unggulan</x-badge></span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $startup->kategori }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <x-badge :color="$startup->status === 'aktif' ? 'green' : ($startup->status === 'lulus' ? 'navy' : 'gold')">
                                        {{ $startup->status_label }}
                                    </x-badge>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    {{ $startup->programStudi->nama ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    {{ $startup->products_count }} produk
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.startups.edit', $startup) }}"
                                           class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-navy-900 transition-colors hover:border-gold-400 hover:bg-gold-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500"
                                           aria-label="Edit startup {{ $startup->nama }}">
                                            <x-icon name="pencil-square" class="h-4 w-4" />
                                            Edit
                                        </a>
                                        <button type="button"
                                                x-on:click="deleteOpen = true; deleteName = @js('Startup: ' . $startup->nama . ' beserta produknya'); deleteAction = @js(route('admin.startups.destroy', $startup));"
                                                class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-xs font-semibold text-rose-700 transition-colors hover:bg-rose-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500"
                                                aria-label="Hapus startup {{ $startup->nama }}">
                                            <x-icon name="trash" class="h-4 w-4" />
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <p class="text-sm font-semibold text-slate-700">
                                        {{ ($q || $kategori || $status) ? 'Startup tidak ditemukan.' : 'Belum ada startup.' }}
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ ($q || $kategori || $status) ? 'Coba ubah kata kunci atau filter, lalu terapkan kembali.' : 'Mulai dengan menambahkan startup pertama.' }}
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($startups->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $startups->links() }}
                </div>
            @endif
        </div>

        <x-admin.delete-modal />
    </div>
@endsection
