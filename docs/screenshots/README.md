# Daftar Screenshot Bukti UAS

Semua file di folder ini adalah salinan yang sudah dinamai ulang dari folder arsip `SS/` (di luar repositori). Folder `SS/` tidak diubah.

## `stitch/` — layar final Google Stitch (ekspor Revisi 2) + bukti proses

| File | Isi | Sumber |
|---|---|---|
| `01-proyek-baru.png` | Halaman proyek Stitch yang baru dibuat (kanvas kosong) | `SS/halaman stictch/SS.docx` (gambar 1) |
| `02-beranda-desktop.png` | Beranda — desktop | ekspor `revisi2`, `beranda_desktop_1366px` |
| `03-beranda-mobile-360.png` | Beranda — mobile | ekspor `revisi2`, `beranda_mobile_360px` |
| `04-berita-index.png` | Daftar berita | `berita_index_desktop_1366px` |
| `05-berita-detail.png` | Detail berita | `berita_detail_desktop_1366px` |
| `06-pengumuman-index.png` | Daftar pengumuman | `pengumuman_index_desktop_1366px` |
| `07-pengumuman-detail.png` | Detail pengumuman | `pengumuman_detail_desktop_1366px` |
| `08-profil.png` | Profil / sambutan / visi-misi | `profil_desktop_1366px` |
| `09-program-studi.png` | Program studi | `program_studi_desktop_1366px` |
| `10-fasilitas.png` | Fasilitas | `fasilitas_desktop_1366px` |
| `11-inkubator-list.png` | Inkubator Bisnis — daftar startup (modul) | `inkubator_list_desktop_1366px` |
| `12-startup-detail.png` | Detail startup + produk (modul) | `startup_detail_desktop_1366px` |
| `13-login-admin.png` | Login admin | `login_admin_desktop_1366px` |
| `14-dashboard-admin.png` | Dashboard admin | `admin_dashboard_desktop_1366px` |
| `15-crud-berita-list.png` | Admin — daftar berita | `admin_berita_list_desktop_1366px` |
| `16-crud-berita-form.png` | Admin — form tambah berita | `admin_berita_create_desktop_1366px` |
| `17-form-startup-produk.png` | Admin — form startup + repeater produk | `admin_startup_create_desktop_1366px` |
| `18-admin-pengguna.png` | Admin — manajemen pengguna | `admin_pengguna_desktop_1366px` |
| `19-daftar-proyek.png` | **Belum ada** — screenshot halaman daftar proyek Stitch (Tugas 4) | perlu diambil dari halaman utama Stitch |
| `20-api-key-tersamar.png` | Dialog API key Stitch; seluruh nilai key sudah ditutup kotak hitam "API key disamarkan" (Tugas 5) | `SS/API KEY.png` (versi tersamar) |
| `21-mcp-setup-tersamar.png` | Halaman **Setup MCP** Stitch (Client: VS Code, URL `https://stitch.googleapis.com/mcp`, header `X-Goog-Api-Key`); nilai key di dropdown dan di contoh konfigurasi sudah ditutup kotak hitam. Catatan: ini screenshot panduan setup, bukan bukti koneksi aktif | `SS/MCP.png` (versi tersamar) |

### `stitch/mobile/` — 16 layar mobile final (ekspor Revisi 2)

`beranda-mobile.png`, `berita-index-mobile.png`, `berita-detail-mobile.png`, `pengumuman-index-mobile.png`, `pengumuman-detail-mobile.png`, `profil-mobile.png`, `program-studi-mobile.png`, `fasilitas-mobile.png`, `inkubator-list-mobile.png`, `startup-detail-mobile.png`, `login-admin-mobile.png`, `admin-dashboard-mobile.png`, `admin-berita-list-mobile.png`, `admin-berita-create-mobile.png`, `admin-startup-create-mobile.png`, `admin-pengguna-mobile.png`.

### `stitch/proses/` — screenshot proses dari `SS.docx` (gambar 2–8)

| File | Isi |
|---|---|
| `01-desain-sistem-dan-beranda.png` | Desain sistem + beranda (Prompt 1) |
| `02-berita.png` | Berita (Prompt 2) |
| `03-berita-detail-dan-pengumuman.png` | Detail berita + pengumuman (Prompt 2) |
| `04-profil.png` | Profil (Prompt 3) |
| `05-program-studi-dan-fasilitas.png` | Program studi + fasilitas (Prompt 3) |
| `06-inkubator.png` | Inkubator + detail startup (Prompt 4) |
| `07-panel-admin-proses-generate.png` | Panel admin saat proses generate (Prompt 5) |

## `revisi/` — bukti sebelum & sesudah revisi

| Revisi | Sebelum | Sesudah | Sumber |
|---|---|---|---|
| 1 — beranda desktop | `revisi-1-sebelum-beranda.png` | `revisi-1-sesudah-beranda.png` | `original` → `revisi1` |
| 1 — Inkubator daftar desktop | `revisi-1-sebelum-inkubator.png` | `revisi-1-sesudah-inkubator.png` | `original` → `revisi1` |
| 1 — form startup admin desktop (tambahan) | `revisi-1-sebelum-admin.png` | `revisi-1-sesudah-admin.png` | `original` → `revisi1`, `admin_startup_create_desktop_1366px` |
| 2 — beranda mobile | `revisi-2-sebelum-beranda-mobile.png` | `revisi-2-sesudah-beranda-mobile.png` | `revisi1` → `revisi2` |
| 2 — Inkubator daftar mobile | `revisi-2-sebelum-inkubator-mobile.png` | `revisi-2-sesudah-inkubator-mobile.png` | `revisi1` → `revisi2` |
| 2 — detail startup mobile | `revisi-2-sebelum-startup-detail-mobile.png` | `revisi-2-sesudah-startup-detail-mobile.png` | `revisi1` → `revisi2` |
| 2 — form startup + drawer admin mobile (tambahan) | `revisi-2-sebelum-admin-mobile.png` | `revisi-2-sesudah-admin-mobile.png` | `revisi1` → `revisi2`, `admin_startup_create_mobile_360px` |

Daftar perubahan tiap revisi ada di tabel **Daftar Revisi dan Bukti** pada `docs/prompt-desain.md`.

## `tools/` — bukti versi alat bantu agen (Tugas 7)

| File | Isi |
|---|---|
| `opencode-version.png` | Output terminal `opencode --version` (`opencode v2.4.2`) |
| `agy-version.png` | Output terminal `agy --version` (`1.6.4`) |

## `github/` — bukti Tugas 7 (repositori Git)

Tautan: https://github.com/idhafira/portal-stb-cakrawala (repo **Public**, branch `main`)

| File | Isi |
|---|---|
| `01-repo-beranda.png` | Halaman utama repo `idhafira/portal-stb-cakrawala`: badge **Public**, branch `main` (27 commits, terbaru `449ee49`), struktur Laravel 13 (`app/`, `bootstrap/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `tests/`) + `design/` + `docs/` + `.dockerignore` + `.env.example` + `AGENTS.md` + `Caddyfile`, serta deskripsi & tautan `portal-stb-cakrawala.vercel.app` di panel About — dari `SS/SS DOKUMENTASI.docx` (gambar 19) |
| `02-riwayat-commit.png` | Halaman Commits branch `main` (28 Des 2026): menampilkan riwayat commit dari `449ee49` (bukti online Tugas 12) hingga `3eeed99` (bukti Supabase Tugas 10 & hasil test), termasuk migrasi Vercel Container (`5e17bd7`) dan bukti Storage (`672cd2a`) — dari `SS/SS DOKUMENTASI.docx` (gambar 20) |

## Folder `desktop-1366/` dan `mobile-360/` — screenshot aplikasi Laravel (data nyata)

Diambil dari aplikasi Laravel lokal yang berjalan dengan database MySQL `stb-cakrawala` hasil `php artisan migrate:fresh --seed` pada 27 Desember 2026. Semua halaman diuji tanpa overflow horizontal di lebar 1366 px dan 360 px. Screenshot ini akan dilengkapi/diganti dengan screenshot aplikasi online Vercel pada Tugas 12.

| File (sama di kedua folder) | Isi |
|---|---|
| `home.png`, `berita-index.png`, `berita-show.png`, `pengumuman-index.png`, `pengumuman-show.png`, `profil.png`, `prodi.png`, `fasilitas.png` | Halaman publik dengan data nyata (6 berita, 4 pengumuman, 3 prodi, 4 fasilitas) |
| `inkubator-index.png`, `inkubator-filter.png`, `inkubator-show.png` | Modul Inkubator Bisnis: daftar + filter kategori, detail startup Kopi Loka beserta produk dan harga |
| `login.png` | Halaman login panel admin |
| `admin-dashboard.png` | Dashboard admin: statistik, berita terbaru, startup terbaru |
| `admin-berita.png`, `admin-berita-create.png`, `admin-berita-edit.png` | CRUD berita |
| `admin-pengumuman.png`, `admin-pengumuman-edit.png` | CRUD pengumuman |
| `admin-startups.png`, `admin-startups-create.png`, `admin-startups-edit.png` | CRUD startup + repeater produk (Alpine.js) |
| `admin-prodi.png`, `admin-fasilitas.png`, `admin-pengguna.png` | Modul khusus admin |
| `admin-sidebar-open.png` (mobile) | Sidebar off-canvas terbuka di 360 px, ditutup dengan Escape |
| `editor-403-pengguna.png` (kedua folder), `editor-403-prodi.png`, `editor-403-fasilitas.png` | Bukti editor mendapat HTTP 403 pada URL modul admin-only |

## Folder `supabase/` — bukti Tugas 10–11

| File | Isi |
|---|---|
| `dashboard.png` | Dashboard proyek Supabase `portal-stb-cakrawala` (status Healthy, region Southeast Asia/Singapore) — dari `SS/SS DOKUMENTASI.docx` (gambar 5) |
| `data-api-nonaktif.png` | Halaman Integrations → Data API dengan toggle **Enable Data API nonaktif** — dari `SS/SS DOKUMENTASI.docx` (gambar 6) |
| `storage-bucket.png` | Bucket Storage `images` berstatus **PUBLIC** **berisi file** `startups/logo/bv50hLVokyDpWEjuDMtmwW3PCNFi2gTXqbeFbJ0N.jpg` (21,08 KB) dari unggahan logo startup Komiku, dengan panel File Preview — dari `SS/SS DOKUMENTASI.docx` (gambar 16, menggantikan screenshot bucket kosong) |
| `storage-upload-startup.png` | Panel admin Inkubator Bisnis (login sebagai **Editor**) setelah menambahkan startup "Komiku" beserta 1 produk; logo hasil unggahan tampil di daftar startup dan pesan sukses muncul — bukti unggahan masuk ke Supabase Storage dan tampil di aplikasi — dari `SS/SS DOKUMENTASI.docx` (gambar 17) |
| `s3-access-key-tersamar.png` | Modal "Save your new access key" dengan **Access key ID** dan **Secret access key** ditutup kotak hitam bertuliskan "Access key disamarkan" dan "Secret key disamarkan" — dari `SS/SS DOKUMENTASI.docx` (gambar 8, versi tersamar) |
| `table-editor.png` | Table Editor Supabase pada tabel `startups` (6 baris: Kopi Loka, EduPintar, Tenun Aria, HijauKita, FinTrack, Dapur Bunda) — sidebar memperlihatkan seluruh tabel aplikasi |
| `table-editor-beritas.png` | Table Editor tabel `beritas` (6 baris) |
| `table-editor-pengumumans.png` | Table Editor tabel `pengumumans` (4 baris) |
| `table-editor-program-studi.png` | Table Editor tabel `program_studis` (3 baris) |
| `table-editor-fasilitas.png` | Table Editor tabel `fasilitas` (4 baris) |
| `seeder-berhasil.png` | Output terminal `php artisan db:seed --force`: UserSeeder, ProdiSeeder, FasilitasSeeder, BeritaSeeder, PengumumanSeeder, StartupSeeder semuanya DONE |

> Screenshot Table Editor dan seeder diambil dari aplikasi Supabase pada 28 Desember 2026 (sumber: `Pictures/Screenshots/Screenshot 2026-12-28 161241–161520.png`). Screenshot tabel `users` sengaja tidak dimasukkan karena memperlihatkan hash password.
>
> **Uji Storage (Tugas 11):** setelah screenshot Table Editor, akun editor menambahkan startup baru **Komiku** (`slug: komiku`, logo `startups/logo/bv50hLVokyDpWEjuDMtmwW3PCNFi2gTXqbeFbJ0N.jpg`, 1 produk `Test1` dengan gambar `startups/produk/UqAjkVUvJvSqUiw6nFggdeJqFgPM3ZRKofeH3F74.jpg`). Data Supabase menjadi 7 startup dan 13 produk. Kedua URL publik gambar sudah diverifikasi dapat dibuka (HTTP 200 OK).

## Folder `test/` — bukti hasil pengujian

| File | Isi |
|---|---|
| `php-artisan-test.png` | Screenshot terminal VS Code yang menjalankan `php artisan test`: 12 passed (98 assertions) — dari `SS/SS DOKUMENTASI.docx` (gambar 4) |

## Folder `vercel/` — bukti Tugas 12

Semua screenshot online diambil dari **https://portal-stb-cakrawala.vercel.app** pada 28 Desember 2026.

| File | Isi |
|---|---|
| `dashboard.png` | Halaman Overview Vercel proyek `portal-stb-cakrawala`: Production Deployment berstatus **Ready**, domain `portal-stb-cakrawala.vercel.app`, sumber branch `main` commit `5e17bd7` (`fix(deploy): migrasi ke Vercel Container (FrankenPHP + Dockerfile)`), dan preview halaman beranda tampil — dari `SS/SS DOKUMENTASI.docx` (gambar 18, versi terbaru) |
| `home-desktop.png` | Beranda online tampilan desktop 1440×900: hero “Tumbuhkan Ide, Bangun Bisnis Nyata”, strip statistik, navigasi lengkap, CSS & font termuat |
| `home-mobile.png` | Beranda online tampilan mobile 390×844: layout responsif, tombol menu hamburger, CTA bertumpuk rapi |
| `inkubator.png` | Halaman publik `/inkubator` online (tangkapan penuh): 7 startup, 13 produk aktif; kartu **Komiku** tampil dengan logo yang tersimpan di **Supabase Storage** |

> **Catatan:** angka *Error Rate* 38,8% pada grafik Observability 6 jam di `dashboard.png` masih memuat kegagalan deployment lama sebelum migrasi ke container; deployment terbaru berstatus **Ready** dan seluruh halaman publik serta login admin/editor sudah diverifikasi berjalan di domain baru. Login admin → 200 di semua modul; editor → 200 di Berita/Pengumuman/Startup dan **403** di Pengguna, Program Studi, Fasilitas.

> **Keamanan:** jangan pernah menaruh screenshot API key, S3 access key, file `.env`, password, atau connection string yang belum disamarkan di repositori ini. Screenshot modal S3 access key dari `SS/SS DOKUMENTASI.docx` (gambar 8) hanya disimpan dalam versi tersamar (`supabase/s3-access-key-tersamar.png`); nilai asli access key ID dan secret key ditutup kotak hitam. Tetap disarankan merotasi/revoke access key yang sempat tertangkap layar tanpa sensor.
