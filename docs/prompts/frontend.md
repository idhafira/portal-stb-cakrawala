# Prompt Frontend — Portal Sekolah Tinggi Bisnis Cakrawala

Prompt ini dipakai di **OpenCode** atau **Antigravity IDE** untuk membangun seluruh tampilan publik (Blade + Tailwind CSS + Alpine.js) sesuai desain Stitch di folder `design/`.

**Cara pakai:** salin bagian "PROMPT" di bawah ke agen. Jika memungkinkan, lampirkan/sematkan file desain dari `design/` dan `docs/prompt-desain.md`.

**Urutan yang disarankan:** Prompt Desain → Stitch & ekspor `design/` → Prompt Frontend ini → Prompt Backend (`docs/prompts/backend.md`) → jalankan `php artisan test` → ambil screenshot desktop 1366 px dan mobile 360 px.

---

## PROMPT

```text
Kamu adalah frontend engineer yang membangun halaman publik portal institusi dengan Laravel 13, Blade, Tailwind CSS, dan Alpine.js.

## Konteks Produk
- Institusi: Sekolah Tinggi Bisnis Cakrawala (STB Cakrawala), sekolah tinggi bisnis fiktif di Indonesia.
- Modul khusus: Inkubator Bisnis Mahasiswa dan Produk (startup + produk startup).
- Bahasa seluruh UI: Indonesia.
- Gaya: modern, bersih, terpercaya. Warna utama navy #0D2A4D dan emas #C9A227. Font Plus Jakarta Sans.
- Wajib rapi di lebar 360 px (mobile) dan 1366 px (desktop).

## Baca Dulu
1. AGENTS.md
2. docs/prompt-desain.md (spesifikasi desain)
3. docs/PRD.md jika sudah ada
4. File desain di folder design/ jika tersedia

## Batasan Tugas
- Fokus pada tampilan publik: setup Tailwind/Alpine, layout publik, komponen Blade, view publik, CSS, JS, dan aset placeholder lokal.
- JANGAN membuat migration, model, controller, middleware, seeder, atau test. Itu tugas prompt backend.
- JANGAN menaruh query database di Blade. Semua data diterima dari controller.
- JANGAN memakai library komponen berat atau CDN eksternal. Gunakan Tailwind, Alpine.js, dan inline SVG Heroicons. Jangan bergantung pada hotlink gambar eksternal.
- JANGAN mengubah .env atau memasukkan rahasia apa pun.

## 1. Setup Tailwind CSS dan Alpine.js
- Pastikan Tailwind CSS terpasang dan terkonfigurasi dengan Vite. Jika proyek memakai Tailwind CSS v4, definisikan token di resources/css/app.css memakai @theme. Jika memakai v3, sesuaikan di tailwind.config.js.
- Token warna:
  - navy-950 #081A33, navy-900 #0D2A4D, navy-800 #143A66, navy-700 #1C4E86
  - gold-600 #A47E16, gold-500 #C9A227, gold-400 #E2B94B, gold-100 #FBF3DC
  - surface #F7F9FC, line #E2E8F0
  - Font: "Plus Jakarta Sans" dari Google Fonts (400, 500, 600, 700, 800).
- Daftarkan font lewat <link> di layout dengan preconnect, dan set --font-sans di tema Tailwind.
- Install alpinejs jika belum ada, lalu di resources/js/app.js:
  import Alpine from 'alpinejs'; window.Alpine = Alpine; Alpine.start();
- Pastikan `npm run build` berhasil tanpa error.

## 2. Kontrak Route dan Data
Backend akan menyediakan route dengan nama dan variabel berikut. Gunakan persis nama route ini di Blade (route('...')), dan jangan membuat nama route baru.

| Halaman | Route name | View | Variabel dari controller |
|---|---|---|---|
| Beranda | home | public.home | $beritas (3 terbaru), $pengumumans (4 terbaru), $programStudis, $fasilitas, $featuredStartups (3 startup dengan relasi programStudi), $stats (array) |
| Daftar berita | berita.index | public.berita.index | $beritas (paginator 9), $q (string/null) |
| Detail berita | berita.show | public.berita.show | $berita, $beritaLain |
| Daftar pengumuman | pengumuman.index | public.pengumuman.index | $pengumumans (paginator 8) |
| Detail pengumuman | pengumuman.show | public.pengumuman.show | $pengumuman, $pengumumanLain |
| Profil / Visi Misi | profil | public.profil | tidak ada |
| Program studi | prodi.index | public.prodi.index | $programStudis |
| Fasilitas | fasilitas.index | public.fasilitas.index | $fasilitas |
| Inkubator | inkubator.index | public.inkubator.index | $startups (paginator 9, relasi programStudi), $kategoris (array), $statuses (array), $stats (array) |
| Detail startup | inkubator.show | public.inkubator.show | $startup (relasi programStudi, products), $startupLain |

Atribut model yang boleh dipakai di Blade (sudah disiapkan backend):
- Berita: judul, slug, ringkasan, isi, gambar, image_url, status, published_at (Carbon/nullable), user->name
- Pengumuman: judul, slug, ringkasan, isi, lampiran, lampiran_url, status, published_at, user->name
- ProgramStudi: nama, jenjang, gelar, deskripsi, akreditasi, gambar, image_url
- Fasilitas: nama, deskripsi, gambar, image_url
- Startup: nama, slug, founder, kategori, status, status_label, tahun_berdiri, deskripsi, logo, logo_url, website, instagram, kontak_email, is_featured, programStudi, products
- StartupProduct: nama, deskripsi, harga (decimal/nullable), gambar, image_url
- Relasi: $startup->programStudi->nama, $startup->products, $berita->user->name
- image_url / logo_url / lampiran_url bisa null. Jika null, gambar wajib diganti placeholder lokal bergaya navy/emas (mis. huruf awal atau ikon), bukan broken image.

$stats untuk beranda memakai key: mahasiswa, prodi, startup, mitra. Beri fallback: '1.250+', '3', '48', '120+'.
$stats untuk inkubator memakai key: startups, products, mentors. Beri fallback: '48', '36', '12'.
$statuses berisi map: inkubasi => 'Inkubasi', aktif => 'Aktif', lulus => 'Lulus'.
Gunakan filter request: request('q'), request('kategori'), request('status').

## 3. Design Token Implementasi Tailwind
Gunakan kelas Tailwind yang konsisten (atau alias token di @theme):
- Container: `mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8`
- Section: `py-14 md:py-20` (56 px mobile, 80 px desktop)
- H1: `text-[34px] font-extrabold leading-tight tracking-tight md:text-5xl lg:text-[56px]`
- H2: `text-[28px] font-bold leading-tight tracking-tight md:text-4xl`
- H3/kartu: `text-lg md:text-xl font-bold`
- Body: `text-[15px] leading-relaxed md:text-base`
- Kartu: `rounded-2xl border border-slate-200 bg-white shadow-sm`
- Tombol utama: `inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-3 text-sm font-semibold text-navy-950 transition hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500 focus-visible:ring-offset-2`
- Tombol sekunder di latar navy: `rounded-xl border border-white/40 px-5 py-3 text-sm font-semibold text-white hover:bg-white/10`
- Tombol outline di latar terang: `rounded-xl border border-navy-900/20 px-5 py-3 text-sm font-semibold text-navy-900 hover:bg-navy-900/5`
- Badge: `inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold`
- Input/select: `w-full min-h-11 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-gold-500 focus:outline-none focus:ring-2 focus:ring-gold-500/30`
- Emas hanya untuk CTA utama, eyebrow, state aktif, dan highlight badge. Jangan memakai teks putih di atas emas.
- Kontras: teks navy/slate di latar putih; teks putih di latar navy.

## 4. Layout dan Komponen Blade
Buat layout publik `resources/views/layouts/public.blade.php`:
- <!DOCTYPE html>, lang="id", meta viewport, title dinamis (default "Sekolah Tinggi Bisnis Cakrawala"), meta description, preconnect + Google Fonts, @vite(['resources/css/app.css','resources/js/app.js']), @stack('scripts').
- Skip link "Lewati ke konten utama" untuk aksesibilitas.
- Include <x-navbar />, <main id="konten">@yield('content')</main>, <x-footer />.

Buat komponen anonymous di resources/views/components/:
1. navbar.blade.php
   - Sticky top, z-50, putih dengan border bawah saat scroll (Alpine: x-data { open:false, scrolled:false }, @scroll.window).
   - Kiri: logo mark kotak navy rounded-xl berisi huruf "C" emas + wordmark "STB Cakrawala" dan subtitle kecil "Sekolah Tinggi Bisnis".
   - Tengah (desktop lg): tautan Beranda, Profil, Program Studi, Berita, Pengumuman, Inkubator, Fasilitas. Tautan aktif memakai routeIs dan warna navy + garis bawah emas.
   - Kanan (desktop): tombol emas "Daftar Sekarang" → mailto:pmb@stbcakrawala.ac.id?subject=Informasi%20Pendaftaran.
   - Mobile < lg: tombol hamburger aria-label, aria-expanded, aria-controls; panel menu yang dapat dibuka/tutup berisi semua tautan + tombol CTA. Tutup dengan Escape dan saat tautan diklik.
2. footer.blade.php
   - Latar navy-950, 4 kolom di desktop dan 1 kolom di mobile: brand + deskripsi singkat + ikon sosial (inline SVG); Jelajahi (link publik); Layanan (Inkubator, Program Studi, Fasilitas, PMB via mailto); Kontak (Jl. Cakrawala No. 21, Bandung; (022) 1234-5678; info@stbcakrawala.ac.id).
   - Bar bawah: "© 2026 Sekolah Tinggi Bisnis Cakrawala. All rights reserved."
3. section-heading.blade.php — props: eyebrow (opsional), title, description (opsional), align (left/center), light (boolean untuk latar navy).
4. badge.blade.php — props: color (navy|gold|green|slate), teks lewat slot.
5. berita-card.blade.php — props: berita, featured (boolean opsional). Gambar 16:10 (image_url atau placeholder), tanggal + penulis, judul, ringkasan 2 baris, tautan "Baca selengkapnya →" ke berita.show.
6. pengumuman-item.blade.php — props: pengumuman, compact (opsional). Tile tanggal emas-lembut (hari besar + bulan), judul, ringkasan, tautan "Lihat Detail →" ke pengumuman.show.
7. prodi-card.blade.php — props: prodi, index. Kartu dengan ikon inline SVG, jenjang + nama, gelar, deskripsi, badge akreditasi, tautan "Pelajari Program →" ke prodi.index.
8. fasilitas-card.blade.php — props: fasilitas, large (opsional). Gambar dengan overlay gradien navy di bawah, nama + deskripsi.
9. startup-card.blade.php — props: startup. Kartu startup: logo kotak 64px (logo_url atau inisial dua huruf), nama, badge kategori navy dan badge status (inkubasi = gold-100/gold-600, aktif = navy-50/navy-800, lulus = emerald-50/emerald-700), founder + prodi, deskripsi 2 baris, tautan "Lihat Profil →" ke inkubator.show.
10. product-card.blade.php — props: product. Gambar 4:3, nama, deskripsi, harga format "Rp65.000" (number_format 0 desimal, koma ribuan) atau "Hubungi startup" bila null.
11. empty-state.blade.php — props: title, description (opsional), icon opsional.
12. pagination view: sesuaikan paginasi Tailwind di resources/views/vendor/pagination/tailwind.blade.php agar tombol aktif navy dan hover emas-lembut. Pastikan `$paginator->links()` menampilkan paginasi dengan query string (withQueryString di controller).
13. x-icon atau partial ikon: gunakan inline SVG Heroicons (outline 24) secukupnya tanpa menambah dependensi.

Tambahkan helper format tanggal Indonesia (mis. @php Carbon::setLocale('id') atau method/helper kecil): format "12 Desember 2026" dari published_at (fallback created_at). Boleh memakai $date->locale('id')->translatedFormat('d F Y').

## 5. Halaman Publik
Semua view memakai @extends('layouts.public') dan section konten. Halaman harus memiliki state kosong yang rapi.

### 5.1 public/home.blade.php
1. Hero latar gradien navy-900 → navy-950, pola dekoratif halus (radial/garis emas low-opacity). Dua kolom di desktop, satu kolom di mobile.
   - Kiri: eyebrow emas "Sekolah Tinggi Bisnis Cakrawala", H1 putih "Tumbuhkan Ide, Bangun Bisnis Nyata", paragraf, tombol emas "Jelajahi Program Studi" → prodi.index, tombol outline putih "Lihat Startup Mahasiswa" → inkubator.index, baris 3 poin kepercayaan dengan ikon centang emas.
   - Kanan: komposisi visual CSS/SVG buatan sendiri (kartu foto/ilustrasi kampus bergaya modern) + kartu metrik putih mengapung "48 Startup Binaan".
2. Strip statistik 4 kolom (2x2 di mobile) dengan kartu putih shadow yang menumpuk sedikit ke bawah hero. Angka besar navy + label slate.
3. Sambutan Direktur: foto/ilustrasi placeholder lokal berbingkai dekoratif emas-navy; kanan: eyebrow "Sambutan Direktur", H2 "Mencetak Pemimpin Bisnis yang Berdampak", 2 paragraf, nama "Dr. Ratna Prameswari, M.M.", jabatan "Direktur STB Cakrawala".
4. Berita & Kegiatan: section-heading + tautan "Lihat Semua Berita →" (berita.index); grid 3 kolom kartu berita dari $beritas; mobile 1 kolom.
5. Pengumuman: latar surface; section-heading + daftar item pengumuman dari $pengumumans (stack 1 kolom), tautan lihat semua ke pengumuman.index.
6. Program Studi: heading tengah + grid 3 kartu prodi dari $programStudis.
7. Inkubator Bisnis (highlight): section navy-900 teks putih dengan dekorasi emas halus. Eyebrow emas, H2 putih "Startup Mahasiswa yang Sedang Bertumbuh", deskripsi, grid 3 startup-card dari $featuredStartups, tombol emas "Jelajahi Semua Startup" → inkubator.index. Pastikan kartu startup tetap terbaca di latar navy.
8. Fasilitas Kampus: heading + grid 4 fasilitas-card (desktop 4 kolom atau 2x2, mobile 1 kolom) dari $fasilitas.
9. CTA banner: kartu lebar latar gold-100 dengan H2 "Siap Memulai Perjalanan Bisnismu?" + tombol navy "Hubungi Kami" (mailto:info@stbcakrawala.ac.id) dan outline "Lihat Program Studi".
10. Jika ada data kosong, jangan crash: gunakan @forelse/@empty.

### 5.2 public/berita/index.blade.php
- Header halaman ringkas latar surface: breadcrumb "Beranda / Berita", H1 "Berita & Kegiatan", subjudul.
- Form GET ke berita.index dengan input pencarian (name="q", value="{{ $q }}") dan tombol "Cari". Jika $q terisi, tampilkan info "Hasil pencarian untuk ...".
- Grid 3 kolom berita-card dari $beritas (paginator); mobile 1 kolom.
- empty-state "Belum ada berita yang cocok." + tombol reset ke berita.index.
- Paginasi {{ $beritas->links() }}.

### 5.3 public/berita/show.blade.php
- Breadcrumb "Beranda / Berita / {{ $berita->judul }}".
- Artikel terpusat max-w-3xl: badge/tanggal, H1 judul, meta penulis + tanggal, gambar utama (image_url atau placeholder) rounded-2xl, isi artikel ditampilkan aman sebagai paragraf (escape + pecah per baris/paragraf; JANGAN memakai {!! $berita->isi !!} tanpa sanitasi).
- Tautan "← Kembali ke Berita" ke berita.index.
- Section "Berita Lainnya" grid 3 kartu dari $beritaLain (jika ada), atau empty-state.

### 5.4 public/pengumuman/index.blade.php
- Header halaman: breadcrumb "Beranda / Pengumuman", H1 "Pengumuman", subjudul.
- Daftar pengumuman-item dari $pengumumans, paginasi, empty-state "Belum ada pengumuman."

### 5.5 public/pengumuman/show.blade.php
- Breadcrumb dan detail terpusat: tile tanggal, H1 judul, meta penulis + tanggal, isi pengumuman aman sebagai paragraf.
- Jika $pengumuman->lampiran_url ada: kartu "Lampiran" dengan ikon PDF, nama file (basename atau label "Lampiran Pengumuman"), tombol "Unduh Lampiran" target="_blank" rel="noopener".
- Tautan kembali ke pengumuman.index.
- Section "Pengumuman Lainnya" (compact list) dari $pengumumanLain jika ada.

### 5.6 public/profil.blade.php
- Header: breadcrumb "Beranda / Profil", H1 "Tentang STB Cakrawala", subjudul.
- Sambutan Direktur (foto/ilustrasi + teks lengkap + nama).
- Dua kolom: kartu Visi latar navy dengan ikon kutip emas; kartu Misi latar putih berisi 4 poin bernomor lingkaran emas:
  1) Menyelenggarakan pendidikan bisnis terapan yang relevan dengan kebutuhan industri.
  2) Mengembangkan riset dan inovasi bisnis yang berdampak bagi masyarakat.
  3) Membina startup mahasiswa melalui inkubator bisnis yang aktif.
  4) Membangun kemitraan strategis dengan industri, pemerintah, dan komunitas.
- Nilai Kami: 3 kartu ikon — Integritas, Kolaborasi, Berdampak.
- CTA banner dan tautan ke prodi.index.

### 5.7 public/prodi/index.blade.php
- Header: breadcrumb "Beranda / Program Studi", H1 "Program Studi", subjudul.
- Grid/daftar dari $programStudis (3 prodi): setiap kartu menampilkan ikon, jenjang + nama, gelar, deskripsi, badge akreditasi, fakta "Durasi 8 Semester" dan "Gelar: ...", tombol "Konsultasi Program" (mailto:pmb@stbcakrawala.ac.id?subject=Konsultasi%20Program%20Studi).
- Jika kosong: empty-state.

### 5.8 public/fasilitas/index.blade.php
- Header: breadcrumb "Beranda / Fasilitas", H1 "Fasilitas Kampus", subjudul.
- Grid 2 kolom di desktop (1 kolom mobile) fasilitas-card large (gambar, label emas, nama, deskripsi) dari $fasilitas.
- Strip statistik singkat: "4 Fasilitas Unggulan", "3 Laboratorium", "24 Jam Akses Co-working".

### 5.9 public/inkubator/index.blade.php (MODUL KHUSUS)
- Navbar dengan link Inkubator aktif.
- Hero header navy-900: eyebrow emas "Inkubator Bisnis Mahasiswa", H1 putih "Dari Ide Kampus Menjadi Bisnis Nyata", deskripsi, 3 kartu statistik transparan: $stats['startups'] "Startup Binaan", $stats['products'] "Produk Aktif", $stats['mentors'] "Mentor Industri".
- Filter bar kartu putih menumpuk ke hero: form GET ke inkubator.index berisi input search name="q" placeholder "Cari startup atau founder...", select name="kategori" (opsi "Semua Kategori" + $kategoris), select name="status" (opsi "Semua Status" + $statuses), tombol emas "Terapkan", tautan "Reset" ke inkubator.index bila ada filter aktif. Mobile: field full-width bertumpuk.
- Baris info hasil: "Menampilkan {{ $startups->total() }} startup" dan chip filter aktif (q/kategori/status) dengan tautan hapus filter.
- Grid 3 kolom startup-card di desktop, 1 kolom di mobile, dari $startups.
- Jika kosong: empty-state "Startup tidak ditemukan" + tombol "Reset Filter".
- Paginasi {{ $startups->links() }} yang mempertahankan query string.
- CTA penutup: "Punya Ide Bisnis? Ajukan Startup-mu" + tombol emas "Hubungi Inkubator" → mailto:inkubator@stbcakrawala.ac.id.

### 5.10 public/inkubator/show.blade.php (MODUL KHUSUS)
- Breadcrumb "Beranda / Inkubator / {{ $startup->nama }}".
- Kartu profil startup: logo besar (logo_url atau placeholder inisial), H1 nama, badge kategori + status, deskripsi singkat, lalu 4 fakta cepat dengan ikon (grid 2x2 di mobile): Founder, Program Studi ($startup->programStudi->nama atau '-'), Tahun Berdiri, Status.
- Bagian deskripsi lengkap startup (paragraf aman).
- Baris kontak hanya jika ada: website (link eksternal target _blank rel noopener), instagram, email (mailto).
- Section "Produk Unggulan": grid 3 kolom product-card (mobile 1 kolom) dari $startup->products; kosong → empty-state "Belum ada produk yang ditampilkan."
- Section "Startup Lainnya": grid 3 startup-card dari $startupLain jika ada.
- Tautan "← Kembali ke Inkubator".

## 6. Aset Placeholder Lokal
Karena konten awal mungkin belum memiliki gambar, buat placeholder SVG lokal di public/images/placeholders/ (mis. berita.svg, startup.svg, produk.svg, fasilitas.svg, prodi.svg, hero.svg) dengan palet navy/emas. Semua <img> wajib memakai alt deskriptif dan object-cover. Jika URL gambar null, tampilkan placeholder; jika URL tersedia, tampilkan URL tersebut. Jangan memakai hotlink eksternal.

## 7. Aksesibilitas dan Responsif
- Uji tanpa horizontal scroll di 360 px dan 1366 px.
- Semua tombol dan tautan minimal tinggi 44 px di mobile.
- aria-label untuk tombol ikon, aria-expanded pada menu mobile, alt pada semua gambar, label pada input/select (boleh sr-only).
- Fokus keyboard terlihat (focus-visible ring).
- Hierarki heading benar: satu H1 per halaman.
- Hormati prefers-reduced-motion (transisi sederhana saja).
- Teks tidak terpotong: gunakan line-clamp hanya untuk ringkasan, judul utama jangan dipotong.

## 8. Verifikasi Sebelum Selesai
1. Jalankan `npm run build` dan pastikan sukses.
2. Jalankan `php artisan view:cache` lalu `php artisan view:clear` untuk memastikan semua Blade terkompilasi.
3. Jika controller/route dari backend sudah tersedia, jalankan `php artisan serve` dan cek semua halaman publik: /, /berita, /pengumuman, /profil, /program-studi, /fasilitas, /inkubator. Jika belum tersedia, laporkan bahwa verifikasi runtime menunggu prompt backend.
4. Laporkan ringkasan file yang dibuat/diubah, daftar route name yang dipakai, dan hal yang belum terverifikasi. Jangan mengklaim sudah diuji bila belum.
```

---

## Setelah Prompt Frontend Dijalankan

- Jalankan prompt backend untuk membuat database, controller, route, admin, dan test.
- Setelah aplikasi berjalan, ambil screenshot:
  - Desktop 1366 px → `docs/screenshots/desktop-1366/`
  - Mobile 360 px → `docs/screenshots/mobile-360/`
- Simpan juga prompt yang benar-benar dipakai beserta catatan perubahan di `docs/prompts/frontend.md` ini (jangan dihapus).
