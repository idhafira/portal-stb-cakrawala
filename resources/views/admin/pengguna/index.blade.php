@extends('layouts.admin')

@section('title', 'Kelola Pengguna')

@section('content')
    <div x-data="{ deleteOpen: false, deleteName: '', deleteAction: '' }"
         x-on:keydown.escape.window="deleteOpen = false"
         class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-600">
                {{ $penggunas->total() }} pengguna panel admin terdaftar. Atur akun admin dan editor portal.
            </p>
            <a href="{{ route('admin.pengguna.create') }}"
               class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-bold text-navy-950 shadow-sm transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Pengguna
            </a>
        </div>

        <form method="GET" action="{{ route('admin.pengguna.index') }}"
              class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,1fr)_180px_auto] sm:items-end">
                <div>
                    <label for="pengguna-q" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Cari Pengguna</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400" aria-hidden="true">
                            <x-icon name="magnifying-glass" class="h-4 w-4" />
                        </span>
                        <input id="pengguna-q"
                               name="q"
                               type="search"
                               value="{{ $q }}"
                               placeholder="Nama atau email pengguna..."
                               class="block min-h-11 w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20">
                    </div>
                </div>

                <div>
                    <label for="pengguna-role" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Role</label>
                    <select id="pengguna-role"
                            name="role"
                            class="block min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20">
                        <option value="">Semua Role</option>
                        <option value="admin" @selected($role === 'admin')>Admin</option>
                        <option value="editor" @selected($role === 'editor')>Editor</option>
                    </select>
                </div>

                <div class="flex gap-2.5">
                    <button type="submit"
                            class="inline-flex min-h-11 flex-1 items-center justify-center rounded-xl bg-navy-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-navy-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2 sm:flex-none">
                        Terapkan
                    </button>
                    @if ($q || $role)
                        <a href="{{ route('admin.pengguna.index') }}"
                           class="inline-flex min-h-11 flex-1 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-navy-900 transition-colors hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 sm:flex-none">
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
                            <th scope="col" class="px-5 py-3.5">Nama</th>
                            <th scope="col" class="px-5 py-3.5">Email</th>
                            <th scope="col" class="px-5 py-3.5">Role</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($penggunas as $pengguna)
                            <tr class="align-top hover:bg-slate-50/70">
                                <td class="min-w-[200px] px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-navy-50 text-sm font-extrabold text-navy-900" aria-hidden="true">
                                            {{ strtoupper(mb_substr($pengguna->name, 0, 2)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-bold text-navy-900">{{ $pengguna->name }}</p>
                                            @if ($pengguna->is(auth()->user()))
                                                <p class="mt-0.5 text-xs text-slate-500">Akun Anda</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $pengguna->email }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    @if ($pengguna->role === 'admin')
                                        <x-badge color="navy">Admin</x-badge>
                                    @else
                                        <x-badge color="gold">Editor</x-badge>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.pengguna.edit', $pengguna) }}"
                                           class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-navy-900 transition-colors hover:border-gold-400 hover:bg-gold-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500"
                                           aria-label="Edit pengguna {{ $pengguna->name }}">
                                            <x-icon name="pencil-square" class="h-4 w-4" />
                                            Edit
                                        </a>
                                        @if (! $pengguna->is(auth()->user()))
                                            <button type="button"
                                                    x-on:click="deleteOpen = true; deleteName = @js('Pengguna: ' . $pengguna->name); deleteAction = @js(route('admin.pengguna.destroy', $pengguna));"
                                                    class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-xs font-semibold text-rose-700 transition-colors hover:bg-rose-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500"
                                                    aria-label="Hapus pengguna {{ $pengguna->name }}">
                                                <x-icon name="trash" class="h-4 w-4" />
                                                Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center">
                                    <p class="text-sm font-semibold text-slate-700">
                                        {{ ($q || $role) ? 'Pengguna tidak ditemukan.' : 'Belum ada pengguna.' }}
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ ($q || $role) ? 'Coba ubah kata kunci atau filter role, lalu terapkan kembali.' : 'Mulai dengan menambahkan pengguna pertama.' }}
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($penggunas->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $penggunas->links() }}
                </div>
            @endif
        </div>

        <x-admin.delete-modal />
    </div>
@endsection
