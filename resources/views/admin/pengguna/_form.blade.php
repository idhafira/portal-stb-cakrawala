@php
    $isEdit = $pengguna->exists;
    $isSelf = $isEdit && $pengguna->is(auth()->user());

    $inputBase = 'block min-h-11 w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2';
    $inputNormal = 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20';
    $inputError = 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20';
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.store') }}"
      class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="min-w-0 space-y-6 xl:col-span-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-extrabold text-navy-900">Identitas Pengguna</h2>
                <p class="mt-1 text-sm text-slate-500">Data akun untuk masuk ke Panel Admin STB Cakrawala.</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Nama Lengkap <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <input id="name"
                               name="name"
                               type="text"
                               value="{{ old('name', $pengguna->name) }}"
                               required
                               maxlength="150"
                               placeholder="Contoh: Admin STB Cakrawala"
                               class="{{ $inputBase }} {{ $errors->has('name') ? $inputError : $inputNormal }}"
                               @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                        @error('name')
                            <p id="name-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Email <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <input id="email"
                               name="email"
                               type="email"
                               value="{{ old('email', $pengguna->email) }}"
                               required
                               maxlength="255"
                               autocomplete="off"
                               placeholder="nama@stbcakrawala.ac.id"
                               class="{{ $inputBase }} {{ $errors->has('email') ? $inputError : $inputNormal }}"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <p id="email-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-extrabold text-navy-900">{{ $isEdit ? 'Ganti Password' : 'Password' }}</h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $isEdit ? 'Opsional. Biarkan kosong jika tidak ingin mengganti password pengguna.' : 'Minimal 8 karakter. Gunakan kombinasi huruf dan angka yang kuat.' }}
                </p>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Password
                            @if (! $isEdit)
                                <span class="text-rose-600" aria-hidden="true">*</span>
                            @endif
                        </label>
                        <input id="password"
                               name="password"
                               type="password"
                               autocomplete="new-password"
                               minlength="8"
                               @if (! $isEdit) required @endif
                               placeholder="{{ $isEdit ? 'Kosongkan jika tetap' : 'Minimal 8 karakter' }}"
                               class="{{ $inputBase }} {{ $errors->has('password') ? $inputError : $inputNormal }}"
                               @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                        @error('password')
                            <p id="password-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Konfirmasi Password
                            @if (! $isEdit)
                                <span class="text-rose-600" aria-hidden="true">*</span>
                            @endif
                        </label>
                        <input id="password_confirmation"
                               name="password_confirmation"
                               type="password"
                               autocomplete="new-password"
                               minlength="8"
                               @if (! $isEdit) required @endif
                               placeholder="Ulangi password"
                               class="{{ $inputBase }} {{ $inputNormal }}">
                    </div>
                </div>
            </section>
        </div>

        <div class="min-w-0 space-y-6">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-extrabold text-navy-900">Role &amp; Hak Akses</h2>

                <fieldset class="mt-4 space-y-3">
                    <legend class="sr-only">Pilih role pengguna</legend>

                    <label for="role-admin" class="flex min-h-11 cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition-colors {{ old('role', $pengguna->role) === 'admin' ? 'border-navy-700 bg-navy-50' : 'border-slate-200 bg-white hover:bg-slate-50' }} {{ $isSelf ? 'cursor-not-allowed opacity-70' : '' }}">
                        <input id="role-admin"
                               name="role"
                               type="radio"
                               value="admin"
                               @checked(old('role', $pengguna->role) === 'admin')
                               @disabled($isSelf)
                               class="mt-0.5 h-4 w-4 border-slate-300 accent-navy-900 focus:ring-navy-700">
                        <span class="min-w-0">
                            <span class="block text-sm font-bold text-navy-900">Admin</span>
                            <span class="mt-0.5 block text-xs leading-relaxed text-slate-500">Akses penuh ke seluruh modul: berita, pengumuman, inkubator, program studi, fasilitas, dan pengguna.</span>
                        </span>
                    </label>

                    <label for="role-editor" class="flex min-h-11 cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition-colors {{ old('role', $pengguna->role) === 'editor' ? 'border-gold-500 bg-gold-50' : 'border-slate-200 bg-white hover:bg-slate-50' }} {{ $isSelf ? 'cursor-not-allowed opacity-70' : '' }}">
                        <input id="role-editor"
                               name="role"
                               type="radio"
                               value="editor"
                               @checked(old('role', $pengguna->role) === 'editor')
                               @disabled($isSelf)
                               class="mt-0.5 h-4 w-4 border-slate-300 accent-gold-600 focus:ring-gold-500">
                        <span class="min-w-0">
                            <span class="block text-sm font-bold text-navy-900">Editor</span>
                            <span class="mt-0.5 block text-xs leading-relaxed text-slate-500">Mengelola berita, pengumuman, dan startup beserta produknya. Tidak dapat mengakses program studi, fasilitas, dan pengguna.</span>
                        </span>
                    </label>
                </fieldset>

                @error('role')
                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                @enderror

                @if ($isSelf)
                    <div class="mt-4 flex items-start gap-2.5 rounded-xl border border-gold-500/30 bg-gold-50 px-3.5 py-3 text-xs leading-relaxed text-gold-700">
                        <x-icon name="lock-closed" class="mt-0.5 h-4 w-4 shrink-0" />
                        <p class="min-w-0">
                            Anda tidak dapat menurunkan role akun sendiri. Role terkunci sebagai Admin.
                        </p>
                    </div>
                @endif
            </section>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.pengguna.index') }}"
           class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-navy-900 shadow-sm transition-colors hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
            Batal
        </a>
        <button type="submit"
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-bold text-navy-950 shadow-sm transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
            <x-icon name="check" class="h-4 w-4" />
            {{ $isEdit ? 'Perbarui Pengguna' : 'Simpan Pengguna' }}
        </button>
    </div>
</form>
