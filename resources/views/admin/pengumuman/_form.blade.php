@php
    $isEdit = $pengumuman->exists;
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.pengumuman.update', $pengumuman) : route('admin.pengumuman.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-extrabold text-navy-900">Konten Pengumuman</h2>
                <p class="mt-1 text-sm text-slate-500">Tulis judul, ringkasan, dan isi pengumuman untuk sivitas akademika.</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="judul" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Judul <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <input id="judul"
                               name="judul"
                               type="text"
                               value="{{ old('judul', $pengumuman->judul) }}"
                               required
                               maxlength="255"
                               class="block min-h-11 w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('judul') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20' }}"
                               @error('judul') aria-invalid="true" aria-describedby="judul-error" @enderror>
                        @error('judul')
                            <p id="judul-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="slug" class="mb-1.5 block text-sm font-semibold text-navy-900">Slug</label>
                        <input id="slug"
                               name="slug"
                               type="text"
                               value="{{ old('slug', $pengumuman->slug) }}"
                               maxlength="255"
                               placeholder="kosongkan-untuk-dibuat-otomatis"
                               class="block min-h-11 w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('slug') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20' }}"
                               @error('slug') aria-invalid="true" aria-describedby="slug-error slug-hint" @else aria-describedby="slug-hint" @enderror>
                        <p id="slug-hint" class="mt-1.5 text-xs text-slate-500">
                            Opsional. Hanya huruf, angka, tanda hubung, dan garis bawah. Kosongkan agar dibuat otomatis dan unik dari judul.
                        </p>
                        @error('slug')
                            <p id="slug-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="ringkasan" class="mb-1.5 block text-sm font-semibold text-navy-900">Ringkasan</label>
                        <textarea id="ringkasan"
                                  name="ringkasan"
                                  rows="3"
                                  maxlength="500"
                                  placeholder="Ringkasan singkat pengumuman..."
                                  class="block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm leading-relaxed text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('ringkasan') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20' }}"
                                  @error('ringkasan') aria-invalid="true" aria-describedby="ringkasan-error" @enderror>{{ old('ringkasan', $pengumuman->ringkasan) }}</textarea>
                        @error('ringkasan')
                            <p id="ringkasan-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="isi" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Isi Pengumuman <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <textarea id="isi"
                                  name="isi"
                                  rows="12"
                                  required
                                  placeholder="Tulis isi pengumuman di sini..."
                                  class="block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm leading-relaxed text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('isi') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20' }}"
                                  @error('isi') aria-invalid="true" aria-describedby="isi-error isi-hint" @else aria-describedby="isi-hint" @enderror>{{ old('isi', $pengumuman->isi) }}</textarea>
                        <p id="isi-hint" class="mt-1.5 text-xs text-slate-500">
                            Pisahkan setiap paragraf dengan satu baris kosong. Teks ditampilkan aman tanpa HTML.
                        </p>
                        @error('isi')
                            <p id="isi-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>
        </div>

        <div class="space-y-6">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-extrabold text-navy-900">Publikasi</h2>

                <div class="mt-4 space-y-5">
                    <div>
                        <label for="status" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Status <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <select id="status"
                                name="status"
                                required
                                class="block min-h-11 w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:outline-none focus:ring-2 {{ $errors->has('status') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20' }}"
                                @error('status') aria-invalid="true" aria-describedby="status-error" @enderror>
                            <option value="draft" @selected(old('status', $pengumuman->status ?? 'draft') === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', $pengumuman->status ?? 'draft') === 'published')>Terbit</option>
                        </select>
                        @error('status')
                            <p id="status-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="published_at" class="mb-1.5 block text-sm font-semibold text-navy-900">Tanggal Terbit</label>
                        <input id="published_at"
                               name="published_at"
                               type="datetime-local"
                               value="{{ old('published_at', $pengumuman->published_at?->format('Y-m-d\TH:i')) }}"
                               class="block min-h-11 w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:outline-none focus:ring-2 {{ $errors->has('published_at') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20' }}"
                               @error('published_at') aria-invalid="true" aria-describedby="published_at-error published_at-hint" @else aria-describedby="published_at-hint" @enderror>
                        <p id="published_at-hint" class="mt-1.5 text-xs text-slate-500">
                            Opsional. Jika status Terbit dan tanggal dikosongkan, sistem mengisi waktu saat ini.
                        </p>
                        @error('published_at')
                            <p id="published_at-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-extrabold text-navy-900">Lampiran PDF</h2>
                <p class="mt-1 text-sm text-slate-500">Opsional. Format PDF, maksimal 5 MB.</p>

                @if ($isEdit && $pengumuman->lampiran)
                    <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                        <p class="flex items-start gap-2 text-xs font-semibold text-navy-900">
                            <x-icon name="paper-clip" class="mt-0.5 h-4 w-4 shrink-0 text-gold-600" />
                            <span class="min-w-0 break-all">{{ $pengumuman->lampiran }}</span>
                        </p>
                        @if ($pengumuman->lampiran_url)
                            <a href="{{ $pengumuman->lampiran_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mt-2 inline-flex min-h-11 items-center gap-1.5 rounded-xl text-xs font-semibold text-navy-900 underline underline-offset-4 hover:text-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                                Lihat lampiran saat ini
                                <x-icon name="arrow-up-right" class="h-4 w-4" />
                            </a>
                        @endif
                    </div>
                @endif

                <div class="mt-4">
                    <label for="lampiran" class="mb-1.5 block text-sm font-semibold text-navy-900">Pilih Lampiran</label>
                    <input id="lampiran"
                           name="lampiran"
                           type="file"
                           accept=".pdf,application/pdf"
                           class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-3 file:cursor-pointer file:rounded-l-xl file:border-0 file:border-r file:border-slate-200 file:bg-slate-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-navy-900 hover:file:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-navy-700/20 {{ $errors->has('lampiran') ? 'border-rose-400' : '' }}"
                           @error('lampiran') aria-invalid="true" aria-describedby="lampiran-error" @enderror>
                    @error('lampiran')
                        <p id="lampiran-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                    @if ($isEdit && $pengumuman->lampiran)
                        <p class="mt-1.5 text-xs text-slate-500">Unggah file baru untuk mengganti lampiran lama.</p>
                    @endif
                </div>
            </section>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.pengumuman.index') }}"
           class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-navy-900 shadow-sm transition-colors hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
            Batal
        </a>
        <button type="submit"
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-bold text-navy-950 shadow-sm transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
            <x-icon name="check" class="h-4 w-4" />
            {{ $isEdit ? 'Perbarui Pengumuman' : 'Simpan Pengumuman' }}
        </button>
    </div>
</form>
