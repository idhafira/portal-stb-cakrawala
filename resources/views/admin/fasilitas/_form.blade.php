@php
    $isEdit = $fasilitasItem->exists;

    $inputBase = 'block min-h-11 w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2';
    $inputNormal = 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20';
    $inputError = 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20';
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.fasilitas.update', $fasilitasItem) : route('admin.fasilitas.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="min-w-0 space-y-6 xl:col-span-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-extrabold text-navy-900">Data Fasilitas</h2>
                <p class="mt-1 text-sm text-slate-500">Informasi ini tampil di beranda dan halaman Fasilitas kampus.</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="nama" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Nama Fasilitas <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <input id="nama"
                               name="nama"
                               type="text"
                               value="{{ old('nama', $fasilitasItem->nama) }}"
                               required
                               maxlength="150"
                               placeholder="Contoh: Laboratorium Bisnis Digital"
                               class="{{ $inputBase }} {{ $errors->has('nama') ? $inputError : $inputNormal }}"
                               @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
                        @error('nama')
                            <p id="nama-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="deskripsi" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Deskripsi <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <textarea id="deskripsi"
                                  name="deskripsi"
                                  rows="7"
                                  required
                                  placeholder="Jelaskan fungsi dan keunggulan fasilitas..."
                                  class="{{ $inputBase }} leading-relaxed {{ $errors->has('deskripsi') ? $inputError : $inputNormal }}"
                                  @error('deskripsi') aria-invalid="true" aria-describedby="deskripsi-error deskripsi-hint" @else aria-describedby="deskripsi-hint" @enderror>{{ old('deskripsi', $fasilitasItem->deskripsi) }}</textarea>
                        <p id="deskripsi-hint" class="mt-1.5 text-xs text-slate-500">
                            Pisahkan setiap paragraf dengan satu baris kosong. Teks ditampilkan aman tanpa HTML.
                        </p>
                        @error('deskripsi')
                            <p id="deskripsi-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>
        </div>

        <div class="min-w-0">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-extrabold text-navy-900">Gambar Fasilitas</h2>
                <p class="mt-1 text-sm text-slate-500">Opsional. JPG, PNG, atau WebP, maksimal 2 MB.</p>

                <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                    <img src="{{ $fasilitasItem->image_url ?? asset('images/placeholders/fasilitas.svg') }}"
                         alt="Pratinjau gambar fasilitas {{ $fasilitasItem->nama ?: 'baru' }}"
                         class="aspect-[16/10] w-full object-cover">
                </div>

                @if ($isEdit && $fasilitasItem->gambar)
                    <p class="mt-2.5 flex items-start gap-1.5 text-xs text-slate-600">
                        <x-icon name="photo" class="mt-0.5 h-4 w-4 shrink-0 text-gold-600" />
                        <span class="min-w-0 break-all">Gambar saat ini: {{ $fasilitasItem->gambar }}</span>
                    </p>
                @endif

                <div class="mt-4">
                    <label for="gambar" class="mb-1.5 block text-sm font-semibold text-navy-900">Pilih Gambar</label>
                    <input id="gambar"
                           name="gambar"
                           type="file"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-3 file:cursor-pointer file:rounded-l-xl file:border-0 file:border-r file:border-slate-200 file:bg-slate-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-navy-900 hover:file:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-navy-700/20 {{ $errors->has('gambar') ? 'border-rose-400' : '' }}"
                           @error('gambar') aria-invalid="true" aria-describedby="gambar-error" @enderror>
                    @error('gambar')
                        <p id="gambar-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.fasilitas.index') }}"
           class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-navy-900 shadow-sm transition-colors hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
            Batal
        </a>
        <button type="submit"
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-bold text-navy-950 shadow-sm transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
            <x-icon name="check" class="h-4 w-4" />
            {{ $isEdit ? 'Perbarui Fasilitas' : 'Simpan Fasilitas' }}
        </button>
    </div>
</form>
