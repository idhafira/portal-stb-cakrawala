# Portal Sekolah Tinggi Bisnis Cakrawala (STB Cakrawala)

Portal institusi perguruan tinggi fiktif dengan modul **Inkubator Bisnis Mahasiswa dan Produk**, dibangun untuk UAS Pemrograman Berbasis Web (Project 5 — Sekolah Tinggi Bisnis).

| | |
|---|---|
| **Mahasiswa** | Muhammad Idhafi Ramadhan |
| **NIM** | C050425010 |
| **Kelas / absen** | SIKC 3B / 5 |
| **Mata kuliah** | Pemrograman Berbasis Web — UAS berbasis project |
| **Institusi (fiktif)** | Sekolah Tinggi Bisnis Cakrawala (STB Cakrawala) |
| **Modul khusus** | Inkubator Bisnis Mahasiswa dan Produk (`startups`, `startup_products`) |

## Tautan Penting

| Kebutuhan | Tautan | Status |
|---|---|---|
| Aplikasi online (Vercel) | https://portal-stb-cakrawala.vercel.app | Aktif |
| Repositori GitHub | https://github.com/idhafira/portal-stb-cakrawala | Aktif |
| Video demo YouTube (unlisted/public) | https://youtu.be/yUcuw7VZDbA | Aktif |
| Laporan UAS PDF | [`docs/laporan/Laporan_UAS_WEB_Muhammad_Idhafi_Ramadhan_C050425010.pdf`](docs/laporan/Laporan_UAS_WEB_Muhammad_Idhafi_Ramadhan_C050425010.pdf) | Selesai |
| Akun admin uji | dikirim terpisah ke dosen (bukan di repositori ini) | — |

> Jangan pernah menaruh `.env`, API key, password, atau connection string database di repositori ini.

## Fitur

**Publik (tanpa login)**
- Beranda: hero, strip statistik, sambutan Direktur, berita & pengumuman terbaru, program studi, section Inkubator Bisnis, fasilitas, CTA, footer.
- Berita (`/berita`, `/berita/{slug}`): pencarian, paginasi, hanya konten `published`.
- Pengumuman (`/pengumuman`, `/pengumuman/{slug}`): paginasi, unduh lampiran PDF.
- Profil (`/profil`): sambutan, visi-misi, nilai.
- Program studi (`/program-studi`) dan fasilitas (`/fasilitas`).
- **Inkubator Bisnis** (`/inkubator`, `/inkubator/{slug}`): pencarian nama/founder, filter kategori, filter status, paginasi, detail startup beserta produk dan harga Rupiah.

**Panel admin (`/admin`, wajib login)**
- Dashboard ringkas dengan statistik dan konten terbaru.
- CRUD Berita dan Pengumuman (gambar, PDF, status draft/published, slug unik otomatis).
- CRUD Startup + Produk dengan repeater Alpine.js (minimal 1 produk, transaksi database, hapus file lama, cascade delete).
- CRUD Program Studi, Fasilitas, dan Pengguna (admin saja).

**Hak akses**

| Modul | Admin | Editor | Publik |
|---|---|---|---|
| Dashboard, Berita, Pengumuman, Startup + Produk | Ya | Ya | Baca yang published |
| Program Studi, Fasilitas, Pengguna | Ya | **403** | Baca (prodi & fasilitas) |
| Halaman publik | Ya | Ya | Ya |

## Stack

Laravel 13 · Blade · Tailwind CSS v4 · Alpine.js · Vite · MySQL (lokal) → PostgreSQL Supabase (produksi) · Supabase Storage → Vercel.
Daftar lengkap pustaka: [`docs/libraries.txt`](docs/libraries.txt).

## Struktur Repositori

```text
portal-uas/
├─ README.md
├─ AGENTS.md                     # panduan agen AI di repositori ini
├─ app/ database/ resources/ routes/ tests/   # kode Laravel 13
├─ design/                       # hasil ekspor desain Stitch via MCP
└─ docs/
   ├─ PRD.md                     # Product Requirements Document
   ├─ diagram.md                 # arsitektur, ERD, sitemap, alur akses
   ├─ libraries.txt              # daftar pustaka
   ├─ prompt-desain.md           # prompt Google Stitch + revisi
   ├─ prompts/
   │  ├─ frontend.md             # prompt agen frontend
   │  ├─ backend.md              # prompt agen backend
   │  └─ perbaikan-agen.md       # log prompt perbaikan error
   ├─ screenshots/               # bukti tangkapan layar
   │  ├─ stitch/ revisi/ desktop-1366/ mobile-360/ supabase/ vercel/
   ├─ hasil-test.txt             # output `php artisan test`
   ├─ stitch-mcp-output.txt      # output perintah MCP Stitch
   └─ laporan/                   # sumber laporan praktikum
```

## Menjalankan di Lokal

Prasyarat: PHP 8.3+, Composer 2, Node.js 20+, MySQL 8 (mis. Laragon/XAMPP).

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
# sesuaikan DB_* di .env, lalu:
php artisan migrate --seed
php artisan storage:link
npm run dev
php artisan serve
```

- `MEDIA_DISK=public` untuk lokal; `MEDIA_DISK=s3` untuk Supabase Storage di produksi.
- Akun awal dibuat seeder dari variabel `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `EDITOR_EMAIL`, `EDITOR_PASSWORD` di `.env` (lihat `.env.example`). Kredensial tidak ditulis di repositori.
- Buka `http://127.0.0.1:8000` untuk portal publik dan `http://127.0.0.1:8000/login` untuk panel admin.

## Deploy (Vercel)

- **URL produksi:** https://portal-stb-cakrawala.vercel.app
- **Runtime:** Vercel Container (FrankenPHP + Caddy) melalui `Dockerfile`, `Caddyfile`, `.dockerignore`, dan `vercel.json` (`services` + `rewrites`).
- **Kenapa bukan runtime komunitas `vercel-php`?** Sejak Agustus 2026 bootstrap Node/Rust Vercel tidak lagi mengenali format handler `launcher.launcher` milik `vercel-php` (`ERR_MODULE_NOT_FOUND`), sementara repositorinya sudah diarsipkan. Container runtime resmi Vercel adalah jalur yang didukung untuk Laravel.
- **Build:** multi-stage Docker — Composer (`--no-dev`), Node 22 (`npm ci && npm run build`), `composer dump-autoload`, `php artisan event:cache`, `php artisan view:cache`; ekstensi PHP `pdo_pgsql`, `pgsql`, `intl`, `zip`, `bcmath`.
- **Produksi:** database PostgreSQL Supabase (Session Pooler) dan gambar di Supabase Storage (disk `s3`, bucket `images`); konfigurasi rahasia hanya di Environment Variables Vercel (tidak di repositori).
- **Bukti online:** screenshot di [`docs/screenshots/vercel/`](docs/screenshots/vercel/).

## Pengujian

```powershell
php artisan test
npm run build
```

Hasil `php artisan test` disimpan ke `docs/hasil-test.txt`. Minimal 9 feature test mencakup halaman publik, autentikasi, slug unik, validasi server, akses 403 editor, filter inkubator, dan CRUD startup + produk.

## Dokumentasi

- **PRD:** [`docs/PRD.md`](docs/PRD.md) — fitur, hak akses, skema data, kriteria selesai, pemetaan bukti.
- **Diagram:** [`docs/diagram.md`](docs/diagram.md) — arsitektur, ERD, sitemap, alur role dan CRUD.
- **Pustaka:** [`docs/libraries.txt`](docs/libraries.txt).
- **Panduan agen:** [`AGENTS.md`](AGENTS.md).
- **Prompt:** `docs/prompt-desain.md` dan `docs/prompts/`.

## Status Pengerjaan UAS

- [x] Tugas 1 — PRD (`docs/PRD.md`)
- [x] Tugas 2 — `AGENTS.md` dan prompt desain (`docs/prompt-desain.md`)
- [x] Tugas 3–5 — akun Stitch, desain + 2 revisi, API key (screenshot)
- [x] Tugas 6 — MCP Stitch → `design/`
- [x] Tugas 7 — OpenCode + proyek Laravel 13 + repo GitHub
- [x] Tugas 8 — frontend publik (Blade + Tailwind + Alpine)
- [x] Tugas 9 — backend, role, CRUD, modul khusus, 12 feature test lulus
- [x] Tugas 10–11 — Supabase, migrasi PostgreSQL, Supabase Storage, Data API nonaktif
- [x] Tugas 12 — deploy Vercel + uji fitur online (https://portal-stb-cakrawala.vercel.app)
- [x] Laporan PDF (`docs/laporan/Laporan_UAS_WEB_Muhammad_Idhafi_Ramadhan_C050425010.pdf`)
- [x] Video demo YouTube (https://youtu.be/yUcuw7VZDbA)
