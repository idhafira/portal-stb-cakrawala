@php
    $isEdit = $berita->exists;
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.berita.update', $berita) : route('admin.berita.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-extrabold text-navy-900">Konten Berita</h2>
                <p class="mt-1 text-sm text-slate-500">Tulis judul, ringkasan, dan isi berita dalam bahasa Indonesia.</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="judul" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Judul <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <input id="judul"
                               name="judul"
                               type="text"
                               value="{{ old('judul', $berita->judul) }}"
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
                               value="{{ old('slug', $berita->slug) }}"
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
                                  placeholder="Ringkasan singkat yang tampil pada kartu berita..."
                                  class="block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm leading-relaxed text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('ringkasan') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20' }}"
                                  @error('ringkasan') aria-invalid="true" aria-describedby="ringkasan-error" @enderror>{{ old('ringkasan', $berita->ringkasan) }}</textarea>
                        @error('ringkasan')
                            <p id="ringkasan-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="isi" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Isi Berita <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <textarea id="isi"
                                  name="isi"
                                  rows="12"
                                  required
                                  placeholder="Tulis isi berita di sini..."
                                  class="block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm leading-relaxed text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('isi') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20' }}"
                                  @error('isi') aria-invalid="true" aria-describedby="isi-error isi-hint" @else aria-describedby="isi-hint" @enderror>{{ old('isi', $berita->isi) }}</textarea>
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
                            <option value="draft" @selected(old('status', $berita->status ?? 'draft') === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', $berita->status ?? 'draft') === 'published')>Terbit</option>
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
                               value="{{ old('published_at', $berita->published_at?->format('Y-m-d\TH:i')) }}"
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
                <h2 class="text-base font-extrabold text-navy-900">Gambar Sampul</h2>
                <p class="mt-1 text-sm text-slate-500">Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>

                <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                    <img src="{{ $berita->image_url ?? asset('images/placeholders/berita.svg') }}"
                         alt="Pratinjau gambar berita {{ $berita->judul ?: 'baru' }}"
                         class="aspect-[16/9] w-full object-cover">
                </div>

                @if ($isEdit && $berita->gambar)
                    <p class="mt-2.5 flex items-start gap-1.5 text-xs text-slate-600">
                        <x-icon name="photo" class="mt-0.5 h-4 w-4 shrink-0 text-gold-600" />
                        <span class="min-w-0 break-all">Gambar saat ini: {{ $berita->gambar }}</span>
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
        <a href="{{ route('admin.berita.index') }}"
           class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-navy-900 shadow-sm transition-colors hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
            Batal
        </a>
        <button type="submit"
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-bold text-navy-950 shadow-sm transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
            <x-icon name="check" class="h-4 w-4" />
            {{ $isEdit ? 'Perbarui Berita' : 'Simpan Berita' }}
        </button>
    </div>
</form>
