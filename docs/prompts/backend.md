# Prompt Backend — Portal Sekolah Tinggi Bisnis Cakrawala

Prompt ini dipakai di **OpenCode** atau **Antigravity IDE** untuk membangun migration, model, autentikasi, role, CRUD admin, modul Inkubator Bisnis, seeder, dan feature test.

**Cara pakai:** jalankan setelah prompt frontend (`docs/prompts/frontend.md`) agar layout publik dan komponen Blade sudah tersedia. Salin bagian "PROMPT" ke agen.

---

## PROMPT

```text
Kamu adalah backend engineer Laravel 13 yang membangun database, autentikasi, role, CRUD admin, modul khusus, dan feature test untuk portal Sekolah Tinggi Bisnis Cakrawala (STB Cakrawala).

## Baca Dulu
1. AGENTS.md (wajib)
2. docs/PRD.md jika ada
3. docs/prompts/frontend.md (kontrak route, variabel view, dan atribut model yang HARUS kamu sediakan)
4. resources/views/layouts/public.blade.php dan resources/views/components/ jika sudah ada
5. composer.json untuk melihat versi Laravel dan paket yang terpasang

## Batasan
- Jangan mengubah tampilan publik yang sudah dibuat prompt frontend kecuali perbaikan kecil agar kompatibel dengan data nyata.
- Jangan menaruh rahasia di file mana pun. Hanya perbarui .env.example dengan nama variabel kosong. Jangan pernah commit .env.
- Jangan mengubah .env milik pengguna tanpa diminta; jika perlu variabel baru, catat di laporan akhir.
- Jangan menurunkan/menghapus test agar lulus. Semua test harus lulus.
- Jangan memakai fitur khusus MySQL atau PostgreSQL di migration; harus jalan di keduanya (SQLite untuk test, MySQL lokal, PostgreSQL Supabase).
- Jika layout publik belum ada, buat view publik minimal sementara agar route dapat dirender, lalu tandai di laporan agar diganti oleh prompt frontend.

## 1. Skema Database (6 tabel baru selain users)
Gunakan string untuk role/status/kategori (bukan enum DB). Semua tabel memakai timestamps.

### users (tambahkan kolom role)
- role: string(20) default 'editor', index. Nilai valid: 'admin', 'editor'.

### beritas
- id
- user_id: foreignId nullable → users.id, nullOnDelete()
- judul: string(255)
- slug: string(255) unique
- ringkasan: string(500) nullable
- isi: longText
- gambar: string(255) nullable (path file di media disk)
- status: string(20) default 'draft', index. Nilai: 'draft', 'published'
- published_at: timestamp nullable, index
- index gabungan ['status', 'published_at']

### pengumumans
- id
- user_id: foreignId nullable → users.id, nullOnDelete()
- judul: string(255)
- slug: string(255) unique
- ringkasan: string(500) nullable
- isi: longText
- lampiran: string(255) nullable (path PDF di media disk)
- status: string(20) default 'draft', index
- published_at: timestamp nullable, index
- index gabungan ['status', 'published_at']

### program_studis
- id
- nama: string(150)
- jenjang: string(10) (mis. 'S1')
- gelar: string(100) (mis. 'Sarjana Manajemen (S.M.)')
- deskripsi: text
- akreditasi: string(50) nullable
- gambar: string(255) nullable

### fasilitas
- id
- nama: string(150)
- deskripsi: text
- gambar: string(255) nullable

### startups (modul khusus)
- id
- program_studi_id: foreignId nullable → program_studis.id, nullOnDelete()
- nama: string(150)
- slug: string(255) unique
- founder: string(150)
- kategori: string(30), index. Nilai: 'Teknologi', 'Kuliner', 'Fesyen', 'Jasa', 'Kreatif', 'Pendidikan'
- status: string(20) default 'inkubasi', index. Nilai: 'inkubasi', 'aktif', 'lulus'
- tahun_berdiri: unsignedSmallInteger
- deskripsi: text
- logo: string(255) nullable
- website: string(255) nullable
- instagram: string(255) nullable
- kontak_email: string(255) nullable
- is_featured: boolean default false
- index gabungan ['status', 'kategori']

### startup_products (modul khusus)
- id
- startup_id: foreignId → startups.id, cascadeOnDelete()
- nama: string(150)
- deskripsi: text nullable
- harga: decimal(12,2) nullable
- gambar: string(255) nullable

## 2. Konfigurasi Media Disk
- Di config/filesystems.php tambahkan key top-level: 'media_disk' => env('MEDIA_DISK', 'public').
- Semua upload/store/delete/url memakai disk config('filesystems.media_disk'), bukan hardcode 'public' atau 's3'.
- Tambahkan ke .env.example (nilai kosong/placeholder):
  MEDIA_DISK=public
  AWS_ACCESS_KEY_ID=
  AWS_SECRET_ACCESS_KEY=
  AWS_DEFAULT_REGION=
  AWS_BUCKET=
  AWS_URL=
  AWS_ENDPOINT=
  AWS_USE_PATH_STYLE_ENDPOINT=true

## 3. Model dan Aturan Bisnis
Buat model Eloquent dengan fillable, casts, relasi, accessor, dan scope berikut:

- App\Models\User: helper isAdmin(): bool dan hasRole(string ...$roles): bool. Cast password 'hashed'. Role default 'editor' (juga di UserFactory).
- App\Models\Berita:
  - fillable: user_id, judul, slug, ringkasan, isi, gambar, status, published_at
  - cast published_at => datetime
  - relasi user(): belongsTo(User)
  - scopePublished($query): status = 'published' DAN (published_at null ATAU published_at <= now())
  - getRouteKeyName(): slug
  - accessor image_url: null jika gambar kosong; selain itu Storage::disk(config('filesystems.media_disk'))->url($this->gambar)
- App\Models\Pengumuman: sama seperti Berita, ditambah kolom lampiran dan accessor lampiran_url dengan cara yang sama.
- App\Models\ProgramStudi: fillable nama, jenjang, gelar, deskripsi, akreditasi, gambar; accessor image_url; relasi startups(): hasMany(Startup).
- App\Models\Fasilitas: protected $table = 'fasilitas'; fillable nama, deskripsi, gambar; accessor image_url.
- App\Models\Startup:
  - konstanta KATEGORI = ['Teknologi', 'Kuliner', 'Fesyen', 'Jasa', 'Kreatif', 'Pendidikan']
  - konstanta STATUSES = ['inkubasi' => 'Inkubasi', 'aktif' => 'Aktif', 'lulus' => 'Lulus']
  - fillable: program_studi_id, nama, slug, founder, kategori, status, tahun_berdiri, deskripsi, logo, website, instagram, kontak_email, is_featured
  - casts: is_featured => boolean, tahun_berdiri => integer
  - relasi programStudi(): belongsTo(ProgramStudi) dan products(): hasMany(StartupProduct)
  - getRouteKeyName(): slug
  - accessor logo_url (seperti image_url memakai kolom logo) dan status_label (dari STATUSES, fallback ucfirst status)
- App\Models\StartupProduct: fillable startup_id, nama, deskripsi, harga, gambar; cast harga => decimal:2; relasi startup(): belongsTo(Startup); accessor image_url.

### Slug Unik
- Buat helper/trait, misalnya App\Support\GeneratesUniqueSlug::generateUniqueSlug(string $source, ?int $ignoreId = null): string.
- Algoritma: slug = Str::slug($source); jika kosong pakai 'item'; cek keunikan di tabel terkait (dengan mengabaikan $ignoreId saat update); jika sudah dipakai, coba "$slug-2", "$slug-3", dst sampai unik.
- Dipakai untuk Berita, Pengumuman, dan Startup. Jika pengguna mengisi field slug sendiri, validasi keunikannya dan pakai slug tersebut (tetap fallback ke helper bila kosong). Jika slug kosong, otomatis dari judul/nama.
- Agar dua posting dengan judul sama menghasilkan "judul" dan "judul-2".

## 4. Autentikasi dan Role
- Autentikasi manual memakai session guard Laravel (tanpa package tambahan):
  - GET /login → name 'login', middleware 'guest', tampilkan view auth.login.
  - POST /login → name 'login.store', middleware 'guest' + 'throttle:10,1'. Validasi email required|email dan password required|string. Auth::attempt dengan remember. Regenerasi session. Redirect intended ke route('admin.dashboard'). Jika gagal, kembali dengan error pada field email.
  - POST /logout → name 'logout', middleware 'auth'. Logout, invalidate session, regenerate token, redirect ke route('login').
  - Tidak ada route registrasi publik.
- Middleware App\Http\Middleware\EnsureUserRole dengan signature handle(Request $request, Closure $next, string ...$roles). Jika user belum login atau role tidak ada di daftar, abort(403). Daftarkan alias 'role' di bootstrap/app.php.
- Admin dan editor sama-sama boleh mengakses dashboard, berita, pengumuman, startups.
- Hanya admin yang boleh mengakses program-studi, fasilitas, pengguna. Lindungi dengan middleware role:admin DI ROUTE, bukan hanya menyembunyikan menu.

## 5. Daftar Route (nama harus persis)

### Publik
| Method | URI | Name | Aksi |
|---|---|---|---|
| GET | / | home | HomeController@index |
| GET | /berita | berita.index | BeritaController@index |
| GET | /berita/{slug} | berita.show | BeritaController@show |
| GET | /pengumuman | pengumuman.index | PengumumanController@index |
| GET | /pengumuman/{slug} | pengumuman.show | PengumumanController@show |
| GET | /profil | profil | ProfilController (atau closure/controller) |
| GET | /program-studi | prodi.index | ProdiController@index |
| GET | /fasilitas | fasilitas.index | FasilitasController@index |
| GET | /inkubator | inkubator.index | InkubatorController@index |
| GET | /inkubator/{slug} | inkubator.show | InkubatorController@show |

Catatan penting:
- Route detail publik memakai parameter {slug} dan controller melakukan query manual dengan scope published()/where slug lalu firstOrFail(). JANGAN memakai implicit route model binding untuk route publik, agar konten draft tidak bisa dibuka lewat tebakan slug (harus 404).
- route('berita.show', $berita) harus tetap menghasilkan /berita/{slug} (model punya getRouteKeyName slug).

### Admin (prefix /admin, name prefix admin., middleware ['auth', 'role:admin,editor'])
| Name | URI | Keterangan |
|---|---|---|
| admin.dashboard | GET /admin | DashboardController@index |
| admin.berita.index/create/store/edit/update/destroy | /admin/berita... | resource berita, except show |
| admin.pengumuman.index/create/store/edit/update/destroy | /admin/pengumuman... | resource pengumuman, except show |
| admin.startups.index/create/store/edit/update/destroy | /admin/startups... | resource startup (parameter {startup}), except show |

### Admin-only (middleware tambahan role:admin)
| Name | URI |
|---|---|
| admin.prodi.index/create/store/edit/update/destroy | /admin/program-studi... |
| admin.fasilitas.index/create/store/edit/update/destroy | /admin/fasilitas... |
| admin.pengguna.index/create/store/edit/update/destroy | /admin/pengguna... |

## 6. Controller Publik dan Data View
Controller publik wajib mengirim variabel persis seperti kontrak di docs/prompts/frontend.md:
- HomeController@index → view public.home dengan:
  - $beritas = Berita::published()->with('user')->latest('published_at')->take(3)->get()
  - $pengumumans = Pengumuman::published()->latest('published_at')->take(4)->get()
  - $programStudis = ProgramStudi::orderBy('nama')->get()
  - $fasilitas = Fasilitas::orderBy('nama')->get()
  - $featuredStartups = Startup::with('programStudi')->orderByDesc('is_featured')->latest()->take(3)->get()
  - $stats = ['mahasiswa' => '1.250+', 'prodi' => ProgramStudi::count(), 'startup' => Startup::count(), 'mitra' => '120+']
- BeritaController@index → $beritas = published + with user, filter pencarian q (judul LIKE atau ringkasan LIKE, group where), latest published_at, paginate(9)->withQueryString(); $q = request('q').
- BeritaController@show($slug) → $berita = Berita::published()->with('user')->where('slug',$slug)->firstOrFail(); $beritaLain = Berita::published()->where('id','!=',$berita->id)->latest('published_at')->take(3)->get(); view public.berita.show.
- PengumumanController@index → paginate(8)->withQueryString().
- PengumumanController@show($slug) → published firstOrFail + $pengumumanLain (take 3).
- Profil → view public.profil.
- ProdiController@index → $programStudis = ProgramStudi::orderBy('nama')->get().
- FasilitasController@index → $fasilitas = Fasilitas::orderBy('nama')->get().
- InkubatorController@index →
  - query Startup::with('programStudi')
  - filter q: (nama LIKE %q% OR founder LIKE %q%)
  - filter kategori jika ada di Startup::KATEGORI
  - filter status jika ada di array_keys(Startup::STATUSES)
  - latest()->paginate(9)->withQueryString()
  - $kategoris = Startup::KATEGORI; $statuses = Startup::STATUSES
  - $stats = ['startups' => Startup::count(), 'products' => StartupProduct::count(), 'mentors' => 12]
- InkubatorController@show($slug) → $startup = Startup::with(['programStudi','products'])->where('slug',$slug)->firstOrFail(); $startupLain = Startup::with('programStudi')->where('id','!=',$startup->id)->latest()->take(3)->get().

## 7. Validasi Server (FormRequest)
Buat FormRequest untuk Berita, Pengumuman, Startup, ProgramStudi, Fasilitas, Pengguna.
- BeritaRequest: judul required|string|max:255; slug nullable|string|max:255|alpha_dash + Rule::unique('beritas','slug')->ignore($beritaId); ringkasan nullable|string|max:500; isi required|string; gambar nullable|image|mimes:jpg,jpeg,png,webp|max:2048; status required|in:draft,published; published_at nullable|date. Saat status published dan published_at kosong, isi now() di controller.
- PengumumanRequest: sama seperti berita + lampiran nullable|file|mimes:pdf|max:5120 (ganti gambar).
- StartupRequest: nama required|string|max:150; slug nullable|string|max:255|alpha_dash + unique ignore; founder required|string|max:150; program_studi_id nullable|exists:program_studis,id; kategori required|in:<Startup::KATEGORI>; status required|in:<keys Startup::STATUSES>; tahun_berdiri required|integer|min:2000|max:2100; deskripsi required|string; logo nullable|image|mimes:jpg,jpeg,png,webp|max:2048; website nullable|url|max:255; instagram nullable|url|max:255; kontak_email nullable|email|max:255; is_featured nullable|boolean.
  Produk: products required|array|min:1; products.*.id nullable|integer + Rule::exists('startup_products','id')->where('startup_id', $startup?->id ?? 0); products.*.nama required|string|max:150; products.*.deskripsi nullable|string|max:2000; products.*.harga nullable|numeric|min:0|max:9999999999; products.*.gambar nullable|image|mimes:jpg,jpeg,png,webp|max:2048.
- ProgramStudiRequest: nama, jenjang, gelar, deskripsi required; akreditasi nullable|string|max:50; gambar nullable image.
- FasilitasRequest: nama required|string|max:150; deskripsi required|string; gambar nullable image.
- PenggunaRequest: name required|string|max:150; email required|email|max:255|unique users ignore; role required|in:admin,editor; password required|string|min:8|confirmed saat create; nullable|string|min:8|confirmed saat update. Cegah admin menonaktifkan/menghapus dirinya sendiri (validasi custom atau cek di controller).

## 8. CRUD Admin
- Semua controller admin di namespace App\Http\Controllers\Admin.
- Pesan sukses: redirect back/to route dengan with('success', '...'); pesan gagal validasi otomatis Laravel.
- Berita/Pengumuman:
  - store: set user_id = auth()->id(), buat slug via helper, upload gambar/lampiran ke folder 'berita'/'pengumuman' dengan nama hash (store()), simpan.
  - update: ganti file hanya jika ada upload baru; hapus file lama dari media disk. Jika slug kosong dan judul berubah, tetap generate slug unik baru; jika field slug diisi, gunakan itu.
  - destroy: hapus file (gambar/lampiran) lalu hapus record.
- ProgramStudi/Fasilitas: CRUD + upload gambar folder 'prodi'/'fasilitas', hapus file lama saat update/destroy.
- Startup:
  - index: with programStudi, withCount('products'), filter q/status/kategori opsional, paginate(10)->withQueryString().
  - store/update: upload logo ke folder 'startups/logo'. Sinkronisasi produk dalam DB::transaction:
    - produk dengan id di-update (ganti gambar jika upload baru, hapus gambar lama);
    - produk tanpa id dibuat baru, gambar disimpan di folder 'startups/produk';
    - produk lama milik startup yang tidak ada di daftar id yang dikirim dihapus beserta gambarnya.
  - Harga string kosong disimpan sebagai null.
  - destroy: hapus logo + semua gambar produk + record startup (produk terhapus via cascade FK).
- Pengguna (admin-only): CRUD user; hash password via cast model; cegah admin menghapus/menurunkan role akun dirinya sendiri dengan error validasi.

## 9. Seeder dan Factory
- DatabaseSeeder memanggil UserSeeder, ProdiSeeder, FasilitasSeeder, BeritaSeeder, PengumumanSeeder, StartupSeeder.
- UserSeeder: updateOrCreate by email. Admin: env('ADMIN_EMAIL', 'admin@stbcakrawala.test') dan env('ADMIN_PASSWORD') role admin, name 'Admin STB Cakrawala'. Editor: env('EDITOR_EMAIL', 'editor@stbcakrawala.test') dan env('EDITOR_PASSWORD') role editor, name 'Editor STB Cakrawala'. JANGAN menulis password default di kode, seeder, .env.example, atau dokumen yang di-commit. Jika ADMIN_PASSWORD atau EDITOR_PASSWORD kosong, seeder wajib melempar RuntimeException dengan pesan jelas, misalnya "Isi ADMIN_PASSWORD dan EDITOR_PASSWORD di .env". .env.example hanya berisi ADMIN_EMAIL=admin@stbcakrawala.test, EDITOR_EMAIL=editor@stbcakrawala.test, ADMIN_PASSWORD=, dan EDITOR_PASSWORD= tanpa nilai password.
- ProdiSeeder: S1 Manajemen (Sarjana Manajemen (S.M.)), S1 Akuntansi (Sarjana Akuntansi (S.Ak.)), S1 Bisnis Digital (Sarjana Bisnis Digital (S.Bns.)), akreditasi 'Baik Sekali', deskripsi masing-masing 2-3 kalimat.
- FasilitasSeeder: Laboratorium Bisnis Digital, Ruang Inkubator, Perpustakaan Bisnis, Co-working Space.
- BeritaSeeder: 6 berita published dengan published_at di masa lalu, penulis admin, ringkasan dan isi 3-4 paragraf; judul contoh: "STB Cakrawala Resmikan Ruang Inkubator Baru", "Mahasiswa Bisnis Digital Raih Juara Kompetisi Nasional", "Seminar Kewirausahaan Hadirkan 5 Pendiri Startup", "Program Mentoring Bisnis Batch 7 Resmi Dibuka", "Kerja Sama dengan 10 UMKM Bandung", "Pameran Produk Mahasiswa Semester Ganjil".
- PengumumanSeeder: 4 pengumuman published.
- StartupSeeder: 6 startup dengan 2-3 produk masing-masing, program_studi_id diisi, minimal 3 startup is_featured = true:
  - Kopi Loka (Kuliner, aktif, Raka Pratama, S1 Manajemen, 2024) produk: Kopi Arabika Gayo 200g (65000), Cold Brew Botol 250ml (25000), Paket Kopi Nusantara (120000)
  - EduPintar (Teknologi, inkubasi, Nadia Salsabila, S1 Bisnis Digital, 2025) produk: Langganan Bimbel Sekolah (99000), Modul Latihan Mandiri (45000)
  - Tenun Aria (Kreatif, lulus, Bima Arya, S1 Manajemen, 2022) produk: Selendang Tenun Aria (185000), Tas Tenun Aria (150000)
  - HijauKita (Jasa, aktif, Salsabila Putri, S1 Akuntansi, 2024) produk: Paket Konsultasi Pengelolaan Sampah (300000), Paket Kompos Rumah Tangga (75000)
  - FinTrack (Teknologi, inkubasi, Dimas Prasetyo, S1 Akuntansi, 2025) produk: Langganan Aplikasi FinTrack (39000)
  - Dapur Bunda (Kuliner, aktif, Intan Maharani, S1 Manajemen, 2023) produk: Sambal Bunda Botol 180g (32000), Bumbu Instan Bunda (18000)
  Gambar/logo boleh null (frontend menampilkan placeholder). Gunakan slug unik.
- Factory untuk Berita, Pengumuman, Startup, StartupProduct (dan UserFactory role default 'editor'). Factory Startup otomatis membuat program_studi_id jika tidak disuplai.

## 10. Tampilan Admin (Blade + Tailwind + Alpine)
Gunakan token warna yang sama dengan publik: navy #0D2A4D/#081A33, emas #C9A227, latar #F7F9FC, font Plus Jakarta Sans, kartu rounded-2xl, tombol rounded-xl. Semua teks Indonesia.

Buat file:
- resources/views/layouts/admin.blade.php
  - Sidebar kiri 260px navy-950: logo STB Cakrawala, menu Dashboard, Berita, Pengumuman, Inkubator, lalu khusus role admin: Program Studi, Fasilitas, Pengguna. Link aktif memakai routeIs: teks/ikon emas + bar kiri emas + latar navy-800. Bawah: nama user, badge role, tombol "Keluar" (form POST route('logout') + @csrf).
  - Topbar putih: tombol hamburger mobile (Alpine), judul halaman (@yield('title')), nama + role user.
  - Mobile 360px: sidebar off-canvas dengan overlay, dibuka/tutup via Alpine (x-data { sidebarOpen: false }), tombol aria-label, tutup dengan Escape.
  - Alert flash session('success') hijau lembut, session('error') merah lembut, dan ringkasan session('errors').
- resources/views/auth/login.blade.php: split screen desktop (panel navy dengan logo dan headline "Kelola Konten STB Cakrawala"; kanan form putih), mobile 1 kolom. Form POST route('login.store'), @csrf, email, password, remember, tombol emas "Masuk", tampilkan @error per field. JANGAN menampilkan kredensial demo di halaman login.
- resources/views/admin/dashboard.blade.php: sambutan "Halo, {{ auth()->user()->name }}", 4 kartu statistik (Berita, Pengumuman, Startup, Produk dari $stats), tabel Berita Terbaru ($latestBeritas), daftar Startup Terbaru ($latestStartups), tombol aksi cepat (Tambah Berita/Pengumuman/Startup).
- Setiap resource memiliki index.blade.php, create.blade.php, edit.blade.php, dan _form.blade.php (partial) di resources/views/admin/{berita,pengumuman,startups,prodi,fasilitas,pengguna}/:
  - Index: header judul + tombol emas "Tambah ...", form search/filter GET, tabel responsive (wrapper overflow-x-auto), badge status, tombol Edit dan Hapus. Hapus memakai form DELETE dengan konfirmasi (Alpine modal/confirm) + @csrf @method('DELETE').
  - Form: enctype="multipart/form-data", @csrf, @if(edit) @method('PUT'), semua field dengan old() dan @error, preview nama file/gambar lama saat edit.
  - Form startup: field lengkap + toggle is_featured + repeater produk Alpine.js. Produk dirender dengan x-for atas array products (berisi id, nama, deskripsi, harga, gambar_url). Input name dinamis: products[index][id], products[index][nama], products[index][deskripsi], products[index][harga], products[index][gambar]. Tombol "+ Tambah Produk" dan "Hapus Produk". Minimal satu produk (required). Saat validasi gagal, isi ulang dari old('products', data startup lama). Tampilkan gambar produk lama jika ada.
  - Program Studi dan Fasilitas hanya dirender untuk admin (route sudah diproteksi).
- Hapus/sembunyikan tautan admin-only untuk editor di sidebar; namun proteksi utama tetap middleware role:admin.

## 11. Feature Test (minimal 9 method, PHPUnit)
Gunakan RefreshDatabase. Jangan memakai database MySQL untuk test (biarkan konfigurasi test default). Untuk upload gunakan Storage::fake(config('filesystems.media_disk')) dan UploadedFile::fake().

Wajib ada test berikut (nama method boleh berbeda, isi harus sama):
1. test_homepage_menampilkan_konten_publik_dan_startup_unggulan: GET / → 200, melihat judul berita published dan nama startup unggulan.
2. test_detail_berita_published_tampil_dan_draft_404: published → 200; draft → 404.
3. test_admin_bisa_login_dan_logout: POST /login kredensial benar → redirect admin.dashboard, assertAuthenticated; POST /logout → assertGuest.
4. test_admin_bisa_membuat_berita_dengan_slug_unik: admin POST admin.berita.store (dengan UploadedFile gambar) → redirect + assertDatabaseHas; posting judul sama lagi menghasilkan slug kedua "judul-2" (atau akhiran angka berikutnya).
5. test_validasi_server_menolak_input_tidak_valid: POST berita kosong → session errors pada judul, isi, status; gambar dengan file txt → error gambar.
6. test_editor_ditolak_403_pada_manajemen_pengguna: editor GET route('admin.pengguna.index') → 403; admin GET → 200. (WAJIB — syarat UAS)
7. test_editor_ditolak_403_pada_prodi_dan_fasilitas_tetapi_boleh_kelola_berita: editor GET admin.prodi.index → 403; admin.fasilitas.index → 403; admin.berita.index → 200; admin.startups.index → 200.
8. test_publik_bisa_memfilter_startup_dan_melihat_detail_produk: GET inkubator.index?kategori=Kuliner → 200, melihat Kopi Loka, tidak melihat EduPintar; GET inkubator/{slug} → 200 melihat nama produk dan harga terformat.
9. test_editor_bisa_kelola_startup_dengan_produk_dan_hapus_cascade:
   - editor POST admin.startups.store dengan 2 produk → redirect; database punya startup + 2 produk.
   - editor PUT admin.startups.update mengubah 1 produk lama dan menambah 1 produk baru (produk lama kedua dihapus dari kiriman) → produk yang dihapus hilang dari DB, jumlah produk sesuai.
   - DELETE admin.startups.destroy → startup dan seluruh produknya hilang dari DB (cascade).

Setelah semua lulus, jalankan `php artisan test` dan simpan output lengkapnya ke `docs/hasil-test.txt`.

## 12. Kriteria Selesai
1. `php artisan migrate:fresh --seed` berhasil di MySQL lokal tanpa error.
2. `php artisan test` lulus semua (minimal 9 method di atas).
3. Nama route di `php artisan route:list` persis sesuai daftar.
4. Admin bisa login, CRUD berita/pengumuman/startup+produk/prodi/fasilitas/pengguna.
5. Editor bisa login dan mengelola berita/pengumuman/startup, tetapi mendapat 403 pada URL pengguna, prodi, dan fasilitas (termasuk bila mengakses langsung lewat URL).
6. Konten draft tidak dapat diakses publik.
7. Semua halaman publik menampilkan data nyata dari database dan tetap berfungsi saat data kosong.
8. Tidak ada rahasia yang ditulis ke kode atau file yang di-commit.
9. Laporkan ringkasan file yang dibuat/diubah, daftar perintah yang dijalankan, hasil test, dan hal yang perlu dicek manual.
```

---

## Setelah Prompt Backend Dijalankan

1. Pastikan `.env` lokal memakai MySQL (`DB_CONNECTION=mysql`). Isi juga `ADMIN_PASSWORD` dan `EDITOR_PASSWORD` di `.env` lokal (minimal 8 karakter, hanya untuk lokal dan tidak boleh di-commit), lalu jalankan `php artisan migrate:fresh --seed`.
2. Catat akun lokal `admin@stbcakrawala.test` dan `editor@stbcakrawala.test` beserta password yang Anda isi sendiri di `.env` lokal (hanya untuk uji manual). Jangan menulis password tersebut di kode, dokumen, atau screenshot. Gunakan kredensial kuat yang berbeda sebelum produksi.
3. Uji manual di browser: login admin, CRUD modul, login editor dan coba buka `/admin/pengguna` (harus 403).
4. Ambil screenshot hasil test dan simpan ke `docs/hasil-test.txt`.
5. Lanjutkan ke Supabase (migrasi PostgreSQL + Storage) lalu Vercel.
