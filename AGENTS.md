# AGENTS.md — Portal Sekolah Tinggi Bisnis Cakrawala

Dokumen ini adalah panduan wajib untuk semua agen AI (OpenCode, Antigravity, atau agen lain) yang bekerja di repositori ini.

## 1. Identitas Proyek

- **Nama mahasiswa:** Muhammad Idhafi Ramadhan
- **NIM:** C050425010
- **Kelas:** SIKC 3B — Sistem Informasi Kota Cerdas
- **Nomor absen:** 5
- **Nomor project UAS:** 5
- **Institusi:** Sekolah Tinggi Bisnis Cakrawala (STB Cakrawala) — institusi fiktif
- **Modul khusus:** Inkubator Bisnis Mahasiswa dan Produk (`startups`, `startup_products`)
- **Jenis aplikasi:** Portal institusi perguruan tinggi (publik + panel admin)

## 2. Stack Wajib

| Lapisan | Teknologi |
|---|---|
| Framework | Laravel 13 |
| Templating | Blade (komponen + layout) |
| Styling | Tailwind CSS |
| Interaksi | Alpine.js |
| Database lokal | MySQL |
| Database online | PostgreSQL (Supabase) |
| Penyimpanan gambar online | Supabase Storage (disk S3-compatible) |
| Hosting | Vercel |
| Alat bantu | Google Stitch (desain), OpenCode / Antigravity IDE (agen) |

Jangan mengganti stack tanpa instruksi eksplisit pemilik proyek.

## 3. Perintah Penting

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run dev
php artisan serve
php artisan test
npm run build
```

- Semua test wajib lulus sebelum task dianggap selesai: `php artisan test`.
- Jangan pernah menjalankan `migrate:fresh` pada database produksi.

## 4. Struktur Folder

```text
portal-uas/
├─ README.md
├─ AGENTS.md
├─ app/
├─ database/
├─ resources/
├─ routes/
├─ tests/
├─ design/                      # hasil ekspor MCP Stitch
└─ docs/
   ├─ PRD.md                    # Product Requirements Document
   ├─ diagram.md                # arsitektur, ERD, sitemap, alur akses
   ├─ libraries.txt             # daftar pustaka
   ├─ prompt-desain.md
   ├─ hasil-test.txt            # output `php artisan test`
   ├─ stitch-mcp-output.txt     # output perintah MCP Stitch
   ├─ prompts/
   │  ├─ frontend.md
   │  ├─ backend.md
   │  └─ perbaikan-agen.md
   ├─ screenshots/
   │  ├─ stitch/
   │  ├─ revisi/
   │  ├─ desktop-1366/
   │  ├─ mobile-360/
   │  ├─ supabase/
   │  └─ vercel/
   └─ laporan/
```

## 5. Peran dan Hak Akses

| Fitur | Admin | Editor | Publik |
|---|---|---|---|
| Dashboard admin | Ya | Ya | Tidak |
| CRUD Berita | Ya | Ya | Baca |
| CRUD Pengumuman | Ya | Ya | Baca |
| CRUD Startup & Produk (modul) | Ya | Ya | Baca |
| CRUD Program Studi | Ya | Tidak (403) | Baca |
| CRUD Fasilitas | Ya | Tidak (403) | Baca |
| Manajemen Pengguna | Ya | Tidak (403) | Tidak |
| Halaman publik | Ya | Ya | Ya |

- Role disimpan di kolom `users.role` dengan nilai `admin` atau `editor`.
- Proteksi route memakai middleware `role` (alias untuk `App\Http\Middleware\EnsureUserRole`).
- Menyembunyikan menu di sidebar **bukan** pengaman; route dan controller tetap wajib memeriksa role di server.
- Editor yang mengakses manajemen pengguna atau modul admin-only harus mendapat HTTP **403**.

## 6. Modul Khusus: Inkubator Bisnis & Produk

- Tabel `startups`: data startup mahasiswa (nama, slug unik, founder, program studi, kategori, status, tahun berdiri, deskripsi, logo, kontak, `is_featured`).
- Tabel `startup_products`: produk milik startup (relasi one-to-many, hapus cascade).
- Halaman publik: `/inkubator` (pencarian, filter kategori, filter status, paginasi) dan `/inkubator/{slug}` (profil startup + produk).
- Panel admin: CRUD startup beserta produknya (produk dikelola inline pada form startup).
- Kategori yang dipakai: `Teknologi`, `Kuliner`, `Fesyen`, `Jasa`, `Kreatif`, `Pendidikan`.
- Status startup: `inkubasi`, `aktif`, `lulus`.

## 7. Ringkasan Design System

- **Warna utama:** navy `#0D2A4D` (gelap `#081A33`, medium `#143A66`) dan emas `#C9A227` (terang `#E2B94B`, lembut `#FBF3DC`).
- **Netral:** latar `#F7F9FC`, permukaan `#FFFFFF`, teks `#0F172A`, teks sekunder `#334155`, border `#E2E8F0`.
- **Font:** Plus Jakarta Sans (400, 500, 600, 700, 800).
- **Bentuk:** kartu `rounded-2xl` (16px), tombol `rounded-xl` (12px), badge `rounded-full`.
- **Gaya:** modern bersih, banyak ruang kosong, shadow halus, aksen emas hanya untuk hal penting (CTA utama, status aktif, highlight).
- **Responsif:** wajib rapi di lebar 360 px dan 1366 px. Mobile-first.

Token warna didefinisikan di `resources/css/app.css` menggunakan `@theme` Tailwind CSS v4.

## 8. Konvensi Backend

- Nama tabel: `users`, `beritas`, `pengumumans`, `program_studis`, `fasilitas`, `startups`, `startup_products`.
- Kolom konten memakai bahasa Indonesia yang konsisten (`judul`, `slug`, `ringkasan`, `isi`, `gambar`, `status`, `published_at`).
- Kolom `role`, `status`, dan `kategori` memakai `string` + validasi `Rule::in(...)`, bukan tipe enum database, agar kompatibel dengan MySQL dan PostgreSQL.
- Semua validasi di server memakai FormRequest.
- Semua konten publik memakai slug unik yang dibuat otomatis dari judul/nama.
- Semua query publik memakai scope `published()` dan paginasi (`paginate(...)->withQueryString()`).
- Upload file memakai disk yang dapat dikonfigurasi: `config('filesystems.media_disk')` (env `MEDIA_DISK`, default `public`; produksi `s3`).
- URL file diakses lewat accessor model (`image_url`, `logo_url`, `lampiran_url`), bukan `asset('storage/...')` yang di-hardcode.
- Operasi multi-tabel (startup + produk) dibungkus `DB::transaction`.
- Jangan menaruh logika query di Blade.

## 9. Konvensi Frontend

- Layout publik: `resources/views/layouts/public.blade.php`.
- Layout admin: `resources/views/layouts/admin.blade.php`.
- Komponen Blade di `resources/views/components/`.
- Semua teks UI berbahasa Indonesia.
- Gunakan nama route sesuai daftar di `docs/prompts/frontend.md` dan `docs/prompts/backend.md`.
- Gunakan Alpine.js untuk menu mobile, dropdown, konfirmasi hapus, dan repeater produk. Jangan menambah library JS berat tanpa persetujuan.
- Semua gambar wajib punya `alt`; tombol ikon wajib punya `aria-label`.
- Fokus keyboard harus terlihat (`focus-visible:ring`).

## 10. Keamanan dan Rahasia

- **JANGAN PERNAH** meng-commit `.env`, API key, password, token MCP, atau connection string database.
- `.env.example` hanya berisi nama variabel tanpa nilai rahasia.
- Screenshot API key wajib disamarkan.
- Semua input pengguna divalidasi di server dan di-escape oleh Blade (`{{ }}`).
- Jangan memakai `{!! !!}` untuk konten pengguna tanpa sanitasi.
- Jangan mengirim kredensial admin produksi melalui GitHub, kode, atau laporan PDF.

## 11. Pengujian dan Definisi Selesai

Minimal 5 feature test wajib ada dan lulus, mencakup:

1. Halaman publik utama dan halaman modul inkubator menampilkan data.
2. Login admin berhasil dan logout berfungsi.
3. Admin dapat membuat berita dan slug unik dibuat otomatis.
4. Validasi server menolak input tidak valid.
5. Editor mendapat **403** saat membuka manajemen pengguna.
6. Editor ditolak (403) pada modul admin-only lain (prodi/fasilitas).
7. Editor dapat mengelola berita/pengumuman/startup.
8. Filter kategori dan pencarian pada modul startup berfungsi.

Sebuah task selesai bila: kode berjalan, `php artisan test` lulus, tampilan rapi di 360 px dan 1366 px, dan bukti screenshot/prompt tersimpan di folder `docs/` yang sesuai.

## 12. Cara Kerja Agen

1. Sebelum mengubah kode, baca `AGENTS.md`, `docs/PRD.md`, dan prompt terkait di `docs/prompts/`.
2. Buat perubahan bertahap dan fokus; jangan menulis ulang file yang tidak terkait.
3. Setelah perubahan backend, jalankan `php artisan test`.
4. Jika menemukan error, catat prompt perbaikan dan hasilnya di `docs/prompts/perbaikan-agen.md`.
5. Jangan mengklaim sesuatu selesai tanpa menjalankannya.
6. Jangan menghapus test yang gagal — perbaiki penyebabnya.
7. Semua prompt yang dipakai saat pengerjaan disimpan sebagai bukti UAS.

## 13. Pemetaan Bukti UAS

| Tugas | Bukti |
|---|---|
| 1 | `docs/PRD.md` |
| 2 | `AGENTS.md`, `docs/prompt-desain.md` |
| 3 | Screenshot halaman proyek Stitch di `docs/screenshots/stitch/` |
| 4 | Screenshot semua halaman + daftar revisi di `docs/screenshots/revisi/` |
| 5 | Screenshot API key Stitch tersamarkan di `docs/screenshots/stitch/` |
| 6 | `docs/stitch-mcp-output.txt` + isi folder `design/` |
| 7 | Output `opencode --version` + repo Git |
| 8 | `docs/prompts/frontend.md`, screenshot 1366 dan 360 |
| 9 | `docs/prompts/backend.md`, `docs/hasil-test.txt` |
| 10–11 | Screenshot dashboard/Table Editor/Storage Supabase di `docs/screenshots/supabase/`, hasil `migrate --seed` |
| 12 | URL Vercel, screenshot aplikasi online di `docs/screenshots/vercel/` |
| Laporan & video | `Laporan_UAS_WEB_Muhammad_Idhafi_Ramadhan_C050425010.pdf`, video YouTube 5–8 menit |
| Bukti tambahan Bagian D | `docs/diagram.md` (rangkaian), `docs/libraries.txt` (pustaka), `README.md` |
