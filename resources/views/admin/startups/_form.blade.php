@php
    $isEdit = $startup->exists;

    $oldProducts = old('products');

    if (is_array($oldProducts)) {
        $existingRows = collect($initialProducts)->keyBy(fn ($row) => (string) ($row['id'] ?? ''));

        $productRows = collect($oldProducts)
            ->values()
            ->map(function ($item, $index) use ($existingRows) {
                $item = is_array($item) ? $item : [];
                $id = $item['id'] ?? null;
                $existing = filled($id) ? $existingRows->get((string) $id) : null;

                return [
                    'key' => 'p-'.$index,
                    'id' => filled($id) ? (int) $id : null,
                    'nama' => (string) ($item['nama'] ?? ''),
                    'deskripsi' => (string) ($item['deskripsi'] ?? ''),
                    'harga' => (string) ($item['harga'] ?? ''),
                    'gambar_url' => $existing['gambar_url'] ?? null,
                ];
            })
            ->all();
    } else {
        $productRows = array_map(fn ($row) => [
            'key' => $row['key'],
            'id' => $row['id'],
            'nama' => $row['nama'],
            'deskripsi' => $row['deskripsi'],
            'harga' => $row['harga'],
            'gambar_url' => $row['gambar_url'],
        ], $initialProducts);
    }

    if (count($productRows) === 0) {
        $productRows = [[
            'key' => 'p-0',
            'id' => null,
            'nama' => '',
            'deskripsi' => '',
            'harga' => '',
            'gambar_url' => null,
        ]];
    }

    $productErrors = collect($errors->getMessages())
        ->filter(fn ($messages, $key) => str_starts_with((string) $key, 'products'))
        ->flatten()
        ->values();

    $inputBase = 'block min-h-11 w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2';
    $inputNormal = 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20';
    $inputError = 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20';
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.startups.update', $startup) : route('admin.startups.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="min-w-0 space-y-6 xl:col-span-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-extrabold text-navy-900">Profil Startup</h2>
                <p class="mt-1 text-sm text-slate-500">Informasi dasar startup binaan Inkubator Bisnis Mahasiswa.</p>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="nama" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Nama Startup <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <input id="nama"
                               name="nama"
                               type="text"
                               value="{{ old('nama', $startup->nama) }}"
                               required
                               maxlength="150"
                               class="{{ $inputBase }} {{ $errors->has('nama') ? $inputError : $inputNormal }}"
                               @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
                        @error('nama')
                            <p id="nama-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="slug" class="mb-1.5 block text-sm font-semibold text-navy-900">Slug</label>
                        <input id="slug"
                               name="slug"
                               type="text"
                               value="{{ old('slug', $startup->slug) }}"
                               maxlength="255"
                               placeholder="kosongkan-untuk-dibuat-otomatis"
                               class="{{ $inputBase }} {{ $errors->has('slug') ? $inputError : $inputNormal }}"
                               @error('slug') aria-invalid="true" aria-describedby="slug-error slug-hint" @else aria-describedby="slug-hint" @enderror>
                        <p id="slug-hint" class="mt-1.5 text-xs text-slate-500">
                            Opsional. Kosongkan agar dibuat otomatis dan unik dari nama startup.
                        </p>
                        @error('slug')
                            <p id="slug-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="founder" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Founder <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <input id="founder"
                               name="founder"
                               type="text"
                               value="{{ old('founder', $startup->founder) }}"
                               required
                               maxlength="150"
                               class="{{ $inputBase }} {{ $errors->has('founder') ? $inputError : $inputNormal }}"
                               @error('founder') aria-invalid="true" aria-describedby="founder-error" @enderror>
                        @error('founder')
                            <p id="founder-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="program_studi_id" class="mb-1.5 block text-sm font-semibold text-navy-900">Program Studi</label>
                        <select id="program_studi_id"
                                name="program_studi_id"
                                class="{{ $inputBase }} {{ $errors->has('program_studi_id') ? $inputError : $inputNormal }}"
                                @error('program_studi_id') aria-invalid="true" aria-describedby="program_studi_id-error" @enderror>
                            <option value="">— Tidak dipilih —</option>
                            @foreach ($programStudis as $prodi)
                                <option value="{{ $prodi->id }}" @selected((string) old('program_studi_id', $startup->program_studi_id) === (string) $prodi->id)>
                                    {{ $prodi->nama }} ({{ $prodi->jenjang }})
                                </option>
                            @endforeach
                        </select>
                        @error('program_studi_id')
                            <p id="program_studi_id-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kategori" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Kategori <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <select id="kategori"
                                name="kategori"
                                required
                                class="{{ $inputBase }} {{ $errors->has('kategori') ? $inputError : $inputNormal }}"
                                @error('kategori') aria-invalid="true" aria-describedby="kategori-error" @enderror>
                            <option value="" disabled @selected(blank(old('kategori', $startup->kategori)))>Pilih kategori</option>
                            @foreach (\App\Models\Startup::KATEGORI as $item)
                                <option value="{{ $item }}" @selected(old('kategori', $startup->kategori) === $item)>{{ $item }}</option>
                            @endforeach
                        </select>
                        @error('kategori')
                            <p id="kategori-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Status <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <select id="status"
                                name="status"
                                required
                                class="{{ $inputBase }} {{ $errors->has('status') ? $inputError : $inputNormal }}"
                                @error('status') aria-invalid="true" aria-describedby="status-error" @enderror>
                            @foreach (\App\Models\Startup::STATUSES as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $startup->status ?? 'inkubasi') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p id="status-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tahun_berdiri" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Tahun Berdiri <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <input id="tahun_berdiri"
                               name="tahun_berdiri"
                               type="number"
                               min="2000"
                               max="2100"
                               step="1"
                               value="{{ old('tahun_berdiri', $startup->tahun_berdiri) }}"
                               required
                               class="{{ $inputBase }} {{ $errors->has('tahun_berdiri') ? $inputError : $inputNormal }}"
                               @error('tahun_berdiri') aria-invalid="true" aria-describedby="tahun_berdiri-error" @enderror>
                        @error('tahun_berdiri')
                            <p id="tahun_berdiri-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="deskripsi" class="mb-1.5 block text-sm font-semibold text-navy-900">
                            Deskripsi <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <textarea id="deskripsi"
                                  name="deskripsi"
                                  rows="6"
                                  required
                                  placeholder="Ceritakan tentang startup, masalah yang diselesaikan, dan keunggulannya..."
                                  class="{{ $inputBase }} leading-relaxed {{ $errors->has('deskripsi') ? $inputError : $inputNormal }}"
                                  @error('deskripsi') aria-invalid="true" aria-describedby="deskripsi-error deskripsi-hint" @else aria-describedby="deskripsi-hint" @enderror>{{ old('deskripsi', $startup->deskripsi) }}</textarea>
                        <p id="deskripsi-hint" class="mt-1.5 text-xs text-slate-500">
                            Pisahkan setiap paragraf dengan satu baris kosong. Teks ditampilkan aman tanpa HTML.
                        </p>
                        @error('deskripsi')
                            <p id="deskripsi-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="is_featured" class="flex min-h-11 cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                            <input id="is_featured"
                                   name="is_featured"
                                   type="checkbox"
                                   value="1"
                                   @checked(old('is_featured', $startup->is_featured))
                                   class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-navy-900 focus:ring-navy-700">
                            <span class="min-w-0">
                                <span class="block text-sm font-semibold text-navy-900">Tampilkan sebagai Startup Unggulan</span>
                                <span class="block text-xs text-slate-500">Startup unggulan diprioritaskan tampil pada bagian Inkubator di beranda.</span>
                            </span>
                        </label>
                        @error('is_featured')
                            <p class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <section x-data="startupForm(@js($productRows))"
                     class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h2 class="text-base font-extrabold text-navy-900">Produk &amp; Layanan</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Minimal satu produk. Tambahkan produk yang sedang atau akan dijual startup.
                        </p>
                    </div>
                    <span class="inline-flex shrink-0 items-center rounded-full bg-navy-50 px-3 py-1 text-xs font-semibold text-navy-900">
                        <span x-text="products.length"></span>&nbsp;produk
                    </span>
                </div>

                @if ($productErrors->isNotEmpty())
                    <div role="alert" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <p class="font-bold">Periksa kembali data produk:</p>
                        <ul class="mt-1 list-disc space-y-0.5 pl-5">
                            @foreach ($productErrors as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mt-5 space-y-4">
                    <template x-for="(product, index) in products" :key="product.key">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-sm font-extrabold text-navy-900">
                                    Produk <span x-text="index + 1"></span>
                                </p>
                                <button type="button"
                                        x-on:click="removeProduct(index)"
                                        x-show="products.length > 1"
                                        class="inline-flex min-h-9 items-center justify-center gap-1.5 rounded-xl border border-rose-200 bg-white px-3 py-1.5 text-xs font-semibold text-rose-700 transition-colors hover:bg-rose-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500">
                                    <x-icon name="trash" class="h-4 w-4" />
                                    Hapus Produk
                                </button>
                            </div>

                            <input type="hidden" :name="'products[' + index + '][id]'" :value="product.id ?? ''">

                            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label :for="'produk-nama-' + index" class="mb-1.5 block text-sm font-semibold text-navy-900">
                                        Nama Produk <span class="text-rose-600" aria-hidden="true">*</span>
                                    </label>
                                    <input :id="'produk-nama-' + index"
                                           type="text"
                                           :name="'products[' + index + '][nama]'"
                                           x-model="product.nama"
                                           required
                                           maxlength="150"
                                           placeholder="Contoh: Kopi Arabika Gayo 200g"
                                           class="{{ $inputBase }} {{ $inputNormal }}">
                                </div>

                                <div>
                                    <label :for="'produk-harga-' + index" class="mb-1.5 block text-sm font-semibold text-navy-900">Harga (Rp)</label>
                                    <input :id="'produk-harga-' + index"
                                           type="number"
                                           min="0"
                                           step="0.01"
                                           :name="'products[' + index + '][harga]'"
                                           x-model="product.harga"
                                           placeholder="Contoh: 65000"
                                           class="{{ $inputBase }} {{ $inputNormal }}">
                                    <p class="mt-1.5 text-xs text-slate-500">Opsional. Kosongkan jika harga tidak ditampilkan.</p>
                                </div>

                                <div class="sm:col-span-2">
                                    <label :for="'produk-deskripsi-' + index" class="mb-1.5 block text-sm font-semibold text-navy-900">Deskripsi Produk</label>
                                    <textarea :id="'produk-deskripsi-' + index"
                                              :name="'products[' + index + '][deskripsi]'"
                                              x-model="product.deskripsi"
                                              rows="3"
                                              maxlength="2000"
                                              placeholder="Jelaskan keunggulan dan isi produk..."
                                              class="{{ $inputBase }} leading-relaxed {{ $inputNormal }}"></textarea>
                                </div>

                                <div class="sm:col-span-2">
                                    <p class="mb-1.5 block text-sm font-semibold text-navy-900">Gambar Produk</p>
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start">
                                        <img :src="product.preview || product.gambar_url || '{{ asset('images/placeholders/produk.svg') }}'"
                                             :alt="'Pratinjau gambar produk ' + (product.nama || (index + 1))"
                                             class="h-20 w-20 shrink-0 rounded-xl border border-slate-200 bg-white object-cover">
                                        <div class="min-w-0 flex-1">
                                            <input type="file"
                                                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                                   :name="'products[' + index + '][gambar]'"
                                                   x-on:change="previewFile($event, product)"
                                                   class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-3 file:cursor-pointer file:rounded-l-xl file:border-0 file:border-r file:border-slate-200 file:bg-slate-50 file:px-3.5 file:py-2.5 file:text-xs file:font-semibold file:text-navy-900 hover:file:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-navy-700/20">
                                            <p class="mt-1.5 text-xs text-slate-500">
                                                JPG, PNG, atau WebP. Maksimal 2 MB. Biarkan kosong untuk mempertahankan gambar lama.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="mt-5">
                    <button type="button"
                            x-on:click="addProduct()"
                            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-dashed border-navy-700/40 bg-white px-4 py-2.5 text-sm font-semibold text-navy-900 transition-colors hover:bg-navy-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2 sm:w-auto">
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah Produk
                    </button>
                </div>
            </section>
        </div>

        <div class="min-w-0 space-y-6">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-extrabold text-navy-900">Kontak &amp; Tautan</h2>
                <p class="mt-1 text-sm text-slate-500">Semua kolom opsional. Tampil di halaman detail startup.</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="website" class="mb-1.5 block text-sm font-semibold text-navy-900">Website</label>
                        <input id="website"
                               name="website"
                               type="url"
                               value="{{ old('website', $startup->website) }}"
                               maxlength="255"
                               placeholder="https://contoh.id"
                               class="{{ $inputBase }} {{ $errors->has('website') ? $inputError : $inputNormal }}"
                               @error('website') aria-invalid="true" aria-describedby="website-error" @enderror>
                        @error('website')
                            <p id="website-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="instagram" class="mb-1.5 block text-sm font-semibold text-navy-900">Instagram</label>
                        <input id="instagram"
                               name="instagram"
                               type="url"
                               value="{{ old('instagram', $startup->instagram) }}"
                               maxlength="255"
                               placeholder="https://www.instagram.com/namausaha"
                               class="{{ $inputBase }} {{ $errors->has('instagram') ? $inputError : $inputNormal }}"
                               @error('instagram') aria-invalid="true" aria-describedby="instagram-error instagram-hint" @else aria-describedby="instagram-hint" @enderror>
                        <p id="instagram-hint" class="mt-1.5 text-xs text-slate-500">Tempel URL lengkap halaman Instagram, diawali https://</p>
                        @error('instagram')
                            <p id="instagram-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kontak_email" class="mb-1.5 block text-sm font-semibold text-navy-900">Email Kontak</label>
                        <input id="kontak_email"
                               name="kontak_email"
                               type="email"
                               value="{{ old('kontak_email', $startup->kontak_email) }}"
                               maxlength="255"
                               placeholder="halo@contoh.id"
                               class="{{ $inputBase }} {{ $errors->has('kontak_email') ? $inputError : $inputNormal }}"
                               @error('kontak_email') aria-invalid="true" aria-describedby="kontak_email-error" @enderror>
                        @error('kontak_email')
                            <p id="kontak_email-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-extrabold text-navy-900">Logo Startup</h2>
                <p class="mt-1 text-sm text-slate-500">Opsional. Format JPG, PNG, atau WebP, maksimal 2 MB.</p>

                <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                    <img src="{{ $startup->logo_url ?? asset('images/placeholders/startup.svg') }}"
                         alt="Pratinjau logo startup {{ $startup->nama ?: 'baru' }}"
                         class="aspect-square w-full max-w-[220px] object-cover">
                </div>

                @if ($isEdit && $startup->logo)
                    <p class="mt-2.5 flex items-start gap-1.5 text-xs text-slate-600">
                        <x-icon name="photo" class="mt-0.5 h-4 w-4 shrink-0 text-gold-600" />
                        <span class="min-w-0 break-all">Logo saat ini: {{ $startup->logo }}</span>
                    </p>
                @endif

                <div class="mt-4">
                    <label for="logo" class="mb-1.5 block text-sm font-semibold text-navy-900">Pilih Logo</label>
                    <input id="logo"
                           name="logo"
                           type="file"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-3 file:cursor-pointer file:rounded-l-xl file:border-0 file:border-r file:border-slate-200 file:bg-slate-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-navy-900 hover:file:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-navy-700/20 {{ $errors->has('logo') ? 'border-rose-400' : '' }}"
                           @error('logo') aria-invalid="true" aria-describedby="logo-error" @enderror>
                    @error('logo')
                        <p id="logo-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.startups.index') }}"
           class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-navy-900 shadow-sm transition-colors hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
            Batal
        </a>
        <button type="submit"
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-2.5 text-sm font-bold text-navy-950 shadow-sm transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
            <x-icon name="check" class="h-4 w-4" />
            {{ $isEdit ? 'Perbarui Startup' : 'Simpan Startup' }}
        </button>
    </div>
</form>

@push('scripts')
    <script>
        window.startupForm = function (initialProducts) {
            const normalize = (items) => (items || []).map((item, index) => ({
                key: item.key || ('p-' + index),
                id: item.id ?? null,
                nama: item.nama ?? '',
                deskripsi: item.deskripsi ?? '',
                harga: item.harga ?? '',
                gambar_url: item.gambar_url ?? null,
                preview: null,
            }));

            return {
                products: normalize(initialProducts && initialProducts.length ? initialProducts : [{
                    key: 'p-0',
                    id: null,
                    nama: '',
                    deskripsi: '',
                    harga: '',
                    gambar_url: null,
                }]),
                nextKey: 1,
                addProduct() {
                    this.products.push({
                        key: 'p-baru-' + this.nextKey++,
                        id: null,
                        nama: '',
                        deskripsi: '',
                        harga: '',
                        gambar_url: null,
                        preview: null,
                    });
                },
                removeProduct(index) {
                    if (this.products.length > 1) {
                        this.products.splice(index, 1);
                    }
                },
                previewFile(event, product) {
                    const file = event.target.files && event.target.files[0];
                    product.preview = file ? URL.createObjectURL(file) : null;
                },
            };
        };
    </script>
@endpush
