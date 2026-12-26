# Prompt Desain — Portal Sekolah Tinggi Bisnis Cakrawala

Dokumen ini berisi prompt siap pakai untuk **Google Stitch**. Jalankan prompt secara berurutan, lalu revisi minimal dua kali sesuai bagian akhir dokumen ini.

- **Institusi:** Sekolah Tinggi Bisnis Cakrawala (STB Cakrawala) — fiktif
- **Modul khusus:** Inkubator Bisnis Mahasiswa dan Produk
- **Warna:** navy + emas
- **Gaya:** modern bersih
- **Susunan beranda:** hero + statistik + kartu

---

## 1. Design System (acuan untuk semua layar)

| Token | Nilai |
|---|---|
| Navy gelap | `#081A33` |
| Navy utama | `#0D2A4D` |
| Navy medium | `#143A66` |
| Emas utama | `#C9A227` |
| Emas terang | `#E2B94B` |
| Emas lembut | `#FBF3DC` |
| Latar halaman | `#F7F9FC` |
| Permukaan/kartu | `#FFFFFF` |
| Teks utama | `#0F172A` |
| Teks sekunder | `#334155` |
| Border | `#E2E8F0` |
| Sukses | `#15803D` (hanya badge/feedback) |
| Error | `#B91C1C` (hanya feedback) |

- **Font:** Plus Jakarta Sans untuk judul dan isi.
- **Judul:** H1 56 px desktop / 34 px mobile; H2 36 px / 28 px; H3 20 px; body 16 px / 15 px; label 14 px. Bobot judul 700–800, body 400–500.
- **Sudut:** kartu 16 px, tombol dan input 12 px, badge pill.
- **Tombol utama:** latar emas `#C9A227`, teks navy gelap, hover emas terang.
- **Tombol sekunder di atas navy:** transparan dengan border putih/40, teks putih.
- **Container:** maksimal 1280 px, padding samping 24 px desktop dan 16 px mobile.
- **Jarak antar-section:** 80 px desktop, 56 px mobile.
- **Shadow:** halus dan lembut, hindari bayangan gelap pekat.
- **Emas dipakai hemat:** hanya CTA utama, aksen garis/eyebrow, badge unggulan, dan item aktif.

---

## 2. Prompt Utama — Halaman Beranda

Salin blok berikut ke Google Stitch sebagai prompt pertama.

```text
Design a modern, clean, responsive website UI for "Sekolah Tinggi Bisnis Cakrawala" (STB Cakrawala), a fictional business school in Indonesia. Use Indonesian copy. Create a desktop version at 1366px wide and a mobile version at 360px wide. Style: modern, clean, trustworthy, with generous whitespace and soft shadows.

BRAND & COLORS
Primary navy #0D2A4D (dark #081A33, medium #143A66), gold accent #C9A227 (light #E2B94B, soft #FBF3DC), page background #F7F9FC, cards #FFFFFF, primary text #0F172A, secondary text #334155, border #E2E8F0. Typography: Plus Jakarta Sans, headings bold 700-800, body regular 400-500. Rounded corners: cards 16px, buttons 12px, badges pill. Use gold sparingly: main CTA, eyebrow labels, active states, and highlight badges.

HOMEPAGE STRUCTURE (top to bottom)

1. STICKY NAVBAR
White background with subtle blur and bottom border. Left: logo mark (navy square with gold "C" monogram) + wordmark "STB Cakrawala" with small subtitle "Sekolah Tinggi Bisnis". Center links: Beranda, Profil, Program Studi, Berita, Pengumuman, Inkubator, Fasilitas. Right: gold primary button "Daftar Sekarang". On mobile 360px: logo + hamburger icon that opens a clean slide-down menu with all links and the CTA button.

2. HERO (full-width, navy #0D2A4D to #081A33 gradient)
Left column: small gold eyebrow "Sekolah Tinggi Bisnis Cakrawala", big white headline "Tumbuhkan Ide, Bangun Bisnis Nyata", supporting paragraph "STB Cakrawala memadukan kurikulum bisnis terapan, mentor industri, dan inkubator startup untuk melahirkan wirausahawan yang berintegritas dan berdaya saing global." Two buttons: gold "Jelajahi Program Studi" and white outline "Lihat Startup Mahasiswa". Small trust row below with three tiny gold check items: "Kurikulum berbasis praktik", "Mentor industri", "Inkubator bisnis aktif".
Right column: a clean illustration or photo card of business students in a modern campus discussion space, with a floating white metric card overlapping it that reads "48 Startup Binaan". Decorative subtle gold lines or soft gradient circles in the background. Mobile: stack text above image, two buttons full-width.

3. STATISTICS STRIP
White card with soft shadow overlapping the bottom of the hero, 4 equal columns: "1.250+ Mahasiswa", "3 Program Studi", "48 Startup Binaan", "120+ Mitra Industri". Each item has a large navy number (gold accent optional) and a small gray label. Mobile: 2x2 grid.

4. SAMBUTAN DIREKTUR
Two-column section. Left: rounded photo of a female director in formal business attire, with a navy/gold decorative frame. Right: gold eyebrow "Sambutan Direktur", H2 "Mencetak Pemimpin Bisnis yang Berdampak", two short paragraphs of welcome text, name "Dr. Ratna Prameswari, M.M." and title "Direktur STB Cakrawala", plus a small quotation accent. Mobile: photo above text.

5. BERITA & KEGIATAN
Header row: H2 "Berita & Kegiatan" with short description on the left, text link "Lihat Semua Berita →" on the right. Grid of 3 article cards on white background: 16:10 rounded image, category/date small gray text with gold dot, bold navy title (2 lines max), short excerpt, "Baca selengkapnya →" in navy. Sample titles: "STB Cakrawala Resmikan Ruang Inkubator Baru", "Mahasiswa Bisnis Digital Raih Juara Kompetisi Nasional", "Seminar Kewirausahaan Hadirkan 5 Pendiri Startup". Mobile: single column.

6. PENGUMUMAN
Soft background section #F7F9FC. Left: H2 "Pengumuman" and short description. Right or below: 4 stacked announcement rows in white cards, each with a gold date tile (day + month), title, short excerpt, and chevron. Sample: "Jadwal Ujian Tengah Semester Ganjil", "Pembukaan Pendaftaran Startup Batch 7", "Libur Hari Raya", "Beasiswa Prestasi Semester Genap". Mobile: single column.

7. PROGRAM STUDI
H2 "Program Studi" centered with short description. Three equal cards: "S1 Manajemen", "S1 Akuntansi", "S1 Bisnis Digital". Each card has a navy icon in a soft gold/navy rounded square, degree name, short 2-line description, small accreditation badge "Baik Sekali", and "Pelajari Program →" link. Cards: white, 16px radius, subtle border, hover accent gold line on top. Mobile: single column or horizontal scroll with clear cards.

8. INKUBATOR BISNIS & PRODUK MAHASISWA (highlight section)
Navy background #0D2A4D with white text and subtle gold decoration. Eyebrow gold "Inkubator Bisnis", H2 white "Startup Mahasiswa yang Sedang Bertumbuh", short description. Grid of 3 startup cards in white: logo square placeholder, startup name, founder + study program, category badge, status badge, short description, "Lihat Profil →". Samples: "Kopi Loka" (Kuliner, founder Raka Pratama, S1 Manajemen), "EduPintar" (Teknologi, founder Nadia Salsabila, S1 Bisnis Digital), "Tenun Aria" (Kreatif, founder Bima Arya, S1 Manajemen). Center below: gold button "Jelajahi Semua Startup". Mobile: single column.

9. FASILITAS KAMPUS
H2 "Fasilitas Kampus" centered or left aligned. Four rounded image cards with overlay caption at the bottom: "Laboratorium Bisnis Digital", "Ruang Inkubator", "Perpustakaan Bisnis", "Co-working Space". Each card has a small navy label and short caption. Desktop: 2x2 large cards or 4-column grid; mobile: single column.

10. CTA BANNER
Wide gold/cream card (#FBF3DC) with navy heading "Siap Memulai Perjalanan Bisnismu?" and short text, plus navy primary button "Daftar Sekarang" and outline button "Hubungi Kami". Mobile: stacked buttons.

11. FOOTER
Navy #081A33 background, white/70 text. 4 columns: brand + short description + social icons; "Jelajahi" links; "Layanan" links (Inkubator, Beasiswa, Alumni); "Kontak" with address "Jl. Cakrawala No. 21, Bandung", phone, email, and small map placeholder. Bottom bar: copyright "© 2026 Sekolah Tinggi Bisnis Cakrawala. All rights reserved."

DESIGN RULES
- Clean visual hierarchy, consistent 8px spacing rhythm, no clutter, no stock-photo collages.
- All cards consistent radius, border, and shadow.
- Gold used only for accents and primary actions.
- Mobile 360px must have readable text (minimum 14px body unless captions) and no horizontal scrolling.
- Accessible color contrast: white text only on navy, dark text on white/gold.
```

---

## 3. Prompt Halaman Publik Lainnya

Jalankan setelah beranda selesai. Semua prompt meminta Stitch **mempertahankan design system yang sama** dengan beranda.

### 3.1 Berita — Daftar dan Detail

```text
Using the same STB Cakrawala design system (navy #0D2A4D, gold #C9A227, Plus Jakarta Sans, modern clean, rounded 16px cards), design two pages for desktop 1366px and mobile 360px.

PAGE 1: BERITA INDEX (/berita)
- Sticky navbar and footer identical to homepage.
- Compact page header on soft background #F7F9FC: breadcrumb "Beranda / Berita", H1 "Berita & Kegiatan", short subtitle.
- A clean search input with search icon and button "Cari" (max width 420px).
- 3-column grid of 9 article cards on desktop, 1 column on mobile: 16:10 image, date + author meta, bold navy title, 2-line excerpt, "Baca selengkapnya →".
- Pagination row at the bottom: "Sebelumnya", page numbers with navy active pill and gold accent, "Berikutnya".
- Empty state card with icon and text "Belum ada berita yang cocok."

PAGE 2: BERITA DETAIL (/berita/{slug})
- Same navbar and footer. Breadcrumb "Beranda / Berita / {judul}".
- Centered article layout max-width 760px: category/date badge, large navy title, author name and publish date, rounded featured image, readable body paragraphs with subheadings and a blockquote, then a soft "Bagikan" row.
- Below the article: section "Berita Lainnya" with 3 small cards (image left or top) on desktop, stacked on mobile.
- Include a link "← Kembali ke Berita".
```

### 3.2 Pengumuman — Daftar dan Detail

```text
Using the same STB Cakrawala design system, design two pages for desktop 1366px and mobile 360px.

PAGE 1: PENGUMUMAN INDEX (/pengumuman)
- Same sticky navbar and footer.
- Header breadcrumb "Beranda / Pengumuman", H1 "Pengumuman", short subtitle.
- List of 6 announcement cards in a single column on white: left gold date tile with large day number and month, middle title + 2-line excerpt, right chevron or "Lihat Detail →". Cards have 16px radius and subtle border. Mobile: date tile stays left, compact.
- Pagination at the bottom.

PAGE 2: PENGUMUMAN DETAIL (/pengumuman/{slug})
- Breadcrumb "Beranda / Pengumuman / {judul}".
- Centered column max-width 760px: gold date tile and title row, H1 title, publish date and author, body paragraphs and numbered list, and an attachment card "Lampiran" with PDF icon + "Unduh Lampiran" button when an attachment exists.
- Link "← Kembali ke Pengumuman".
- Optional sidebar on desktop: "Pengumuman Lainnya" with 3 small links; mobile stacks below.
```

### 3.3 Profil, Program Studi, dan Fasilitas

```text
Using the same STB Cakrawala design system, design three public pages for desktop 1366px and mobile 360px.

PAGE 1: PROFIL / VISI MISI (/profil)
- Compact header: breadcrumb "Beranda / Profil", H1 "Tentang STB Cakrawala", subtitle.
- Sambutan Direktur section (photo + welcome text + name) similar to homepage but fuller.
- Two-column section: left card "Visi" with navy background and white text + gold quote icon; right card "Misi" with 4 numbered items in white cards with gold number circles.
- Small "Nilai Kami" row with 3 icon cards: Integritas, Kolaborasi, Berdampak.
- CTA banner + footer.

PAGE 2: PROGRAM STUDI (/program-studi)
- Breadcrumb "Beranda / Program Studi", H1 "Program Studi", subtitle.
- Three detailed program cards stacked vertically or a 3-column grid: S1 Manajemen (Sarjana Manajemen, S.M.), S1 Akuntansi (Sarjana Akuntansi, S.Ak.), S1 Bisnis Digital (Sarjana Bisnis, S.Bns.). Each card has a navy icon tile, degree title, short description, "Akreditasi: Baik Sekali" badge, "Gelar" and "Durasi 8 Semester" facts, and a gold CTA "Konsultasi Program".
- Bottom CTA banner and footer.

PAGE 3: FASILITAS (/fasilitas)
- Breadcrumb "Beranda / Fasilitas", H1 "Fasilitas Kampus", subtitle.
- 2-column grid on desktop and 1 column on mobile of 4 large photo cards: Laboratorium Bisnis Digital, Ruang Inkubator, Perpustakaan Bisnis, Co-working Space. Each card has image, gold label, title, and 2-3 line description.
- Small statistic strip (4 fasilitas unggulan, 3 laboratorium, 24 jam akses co-working) and footer.
```

### 3.4 Inkubator Bisnis (Modul Khusus) — Daftar dan Detail

```text
Using the same STB Cakrawala design system, design the flagship module pages for the Business Incubator. Desktop 1366px and mobile 360px.

PAGE 1: INKUBATOR LIST (/inkubator)
- Same navbar and footer, with "Inkubator" highlighted as active link in gold/navy.
- Hero header on navy #0D2A4D: gold eyebrow "Inkubator Bisnis Mahasiswa", white H1 "Dari Ide Kampus Menjadi Bisnis Nyata", short description, and a compact row of 3 stats in translucent cards: "48 Startup Binaan", "36 Produk Aktif", "12 Mentor Industri".
- Filter bar overlapping the hero on a white card: search input "Cari startup atau founder...", category select (Semua Kategori, Teknologi, Kuliner, Fesyen, Jasa, Kreatif, Pendidikan), status select (Semua Status, Inkubasi, Aktif, Lulus), and gold button "Terapkan". Mobile: stacked fields full-width.
- Result info line: "Menampilkan 9 startup" with active filter chips.
- 3-column grid of 9 startup cards on desktop, 1 column on mobile. Each card: white, rounded 16px, logo square 64px with soft background and initials, startup name bold navy, category badge (soft navy), status badge (Inkubasi = soft gold, Aktif = soft navy, Lulus = soft green), founder name + study program with small person icon, 2-line description, footer row with "Lihat Profil →" link. Sample cards: Kopi Loka (Kuliner, Aktif), EduPintar (Teknologi, Inkubasi), Tenun Aria (Kreatif, Lulus), HijauKita (Jasa, Aktif), FinTrack (Teknologi, Inkubasi), Dapur Bunda (Kuliner, Aktif).
- Empty state card with illustration/icon and text "Startup tidak ditemukan" + button "Reset Filter".
- Pagination at the bottom.
- Closing CTA: "Punya Ide Bisnis? Ajukan Startup-mu" with gold button "Hubungi Inkubator" (mailto link placeholder).

PAGE 2: STARTUP DETAIL (/inkubator/{slug})
- Breadcrumb "Beranda / Inkubator / {nama startup}".
- White profile card: large logo tile, startup name H1, category and status badges, one-line tagline, then 4 quick facts in a row with icons: Founder, Program Studi, Tahun Berdiri, Status. Below: short description section, and contact row with website, Instagram, and email chips (only if available).
- Section "Produk Unggulan": 3-column grid (mobile 1 column) of product cards: product image 4:3, product name bold navy, 2-line description, price formatted in Rupiah e.g. "Rp45.000", and small category label.
- Sample startup: Kopi Loka with products "Kopi Arabika Gayo 200g — Rp65.000", "Cold Brew Botol 250ml — Rp25.000", "Paket Kopi Nusantara — Rp120.000".
- Section "Startup Lainnya": 3 small cards.
- CTA strip + footer.
```

### 3.5 Admin — Login, Dashboard, dan Pola CRUD

```text
Using the same STB Cakrawala navy #0D2A4D and gold #C9A227 design system, design an admin panel for desktop 1366px with a light mobile 360px layout.

1. LOGIN PAGE (/login)
Split screen. Left 45% navy panel with logo, gold decorative arcs, headline "Kelola Konten STB Cakrawala" and short supporting text. Right 55% white: centered form card max-width 420px with title "Masuk ke Panel Admin", email input, password input with show/hide icon, "Ingat saya" checkbox, full-width gold button "Masuk", and small help text "Khusus admin dan editor." Mobile: navy brand block collapses to a compact top banner, form below.

2. ADMIN LAYOUT
Left sidebar 260px navy #081A33 with logo at the top, navigation with icons: Dashboard, Berita, Pengumuman, Inkubator, Program Studi, Fasilitas, Pengguna. Active item has gold left bar and gold icon/text with a lighter navy background. Bottom has user mini-profile and "Keluar" link. Top bar white with page title/breadcrumb on the left and user avatar + role badge on the right. Mobile 360px: sidebar becomes an off-canvas drawer toggled by a hamburger in the top bar.

3. DASHBOARD (/admin)
Welcome heading "Halo, Admin" + date. Four stat cards with icons: Total Berita, Pengumuman, Startup Binaan, Produk (white cards, navy numbers, one gold accent). Below: two-column row with "Berita Terbaru" table (title, status badge, date) and "Aksi Cepat" card with gold-outline buttons "Tulis Berita", "Tambah Pengumuman", "Tambah Startup". Bottom: "Startup Terbaru" simple list with category and status badges.

4. CRUD INDEX PATTERN (Berita, Pengumuman, Startup, Program Studi, Fasilitas, Pengguna)
White content card with header row: title + count on left, gold button "+ Tambah ..." on right. A search/filter row below. Clean table with rounded header row on #F7F9FC, columns for image thumbnail, title/name, badges, date, and action icon buttons (edit in navy, delete in red outline). Pagination at bottom. Delete opens a centered confirmation modal with gold/navy styling: "Hapus data ini?" with "Batal" outline button and red "Hapus" button.

5. FORM CREATE/EDIT PATTERN
Two-column layout on desktop: main column (judul, slug read-only hint, ringkasan, isi textarea) and side column (status select, tanggal terbit, image upload dropzone with preview, save gold button + cancel link). Validation error states in red under fields. Mobile: single column stacked.

6. STARTUP FORM SPECIAL (with product repeater)
Fields: nama startup, founder, program studi select, kategori select, status select, tahun berdiri, deskripsi textarea, logo upload, website, instagram, email, "Tampilkan sebagai unggulan" toggle. Below: "Produk Startup" section with repeatable product cards (Alpine.js repeater): each card has image upload, nama produk, deskripsi, harga (Rp), and a red "Hapus Produk" icon button; plus a gold-outline button "+ Tambah Produk". Include one collapsed/empty state example.

7. PENGGUNA PAGE (/admin/pengguna) — admin only
Table with name, email, role badge (Admin = navy, Editor = soft gold), created date, and actions. Button "+ Tambah Pengguna". Badge note near the title: "Hanya admin yang dapat mengelola pengguna." Add a small info card explaining editor cannot access this page.

Include consistent focus states, rounded 12px inputs, and a flash success alert component (soft green) and error alert (soft red) at the top of content.
```

---

## 4. Prompt Revisi (Wajib Minimal 2 Kali)

Setelah semua layar awal dibuat, lakukan revisi berikut dan simpan screenshot **sebelum** dan **sesudah** ke `docs/screenshots/revisi/`.

### Revisi 1 — Konsistensi Visual dan Hierarki

```text
Review the current STB Cakrawala designs and revise them for visual consistency without changing the overall structure.
1. Make sure gold #C9A227 is used only for primary CTAs, eyebrow labels, active nav states, and highlight badges. Remove any gold from large backgrounds or decorative elements that compete with the main CTA.
2. Standardize all cards to 16px radius, 1px #E2E8F0 border, and a single soft shadow. Standardize all buttons and inputs to 12px radius.
3. Fix typography hierarchy: only one H1 per page, H2 section titles consistent at 36px desktop / 28px mobile, body text at 16px desktop / 15px mobile, and line height 1.6 for paragraphs.
4. Ensure spacing follows an 8px rhythm and every section has consistent top and bottom padding (80px desktop / 56px mobile).
5. Check contrast: on navy backgrounds use white or gold-light text only; on white backgrounds use navy #0D2A4D or slate #334155 for text; never put white text on gold.
6. Align the navbar CTA, footer columns, and stat strip consistently across all pages.
Return the updated screens and summarize the changes.
```

### Revisi 2 — Responsif 360 px dan Halaman Inkubator

```text
Review and revise the mobile 360px versions and the Inkubator module pages.
1. Verify every page at 360px width has no horizontal scroll. Navbar collapses to a hamburger menu; grids become one column; buttons become full-width or clearly separated; filter fields in /inkubator stack vertically.
2. Improve the Inkubator list: ensure each startup card shows logo, name, category badge, status badge, founder + study program, short description, and "Lihat Profil" link with clear hierarchy. Make active filters visible as removable chips and ensure the empty state and pagination look clean.
3. Improve the Inkubator detail: make the startup profile summary scannable, the quick facts readable on mobile in a 2x2 grid, and product cards show image, name, description, Rupiah price, and consistent equal heights.
4. Refine the admin experience at 360px: sidebar becomes an off-canvas drawer, tables scroll horizontally inside a wrapper or switch to stacked cards, and the product repeater in the startup form remains usable.
5. Increase touch target sizes to at least 44px for all buttons, links, and icons on mobile.
Return the updated screens and summarize the changes.
```

---

## 5. Daftar Revisi dan Bukti

Isi tabel ini setelah revisi dijalankan di Stitch.

| Revisi | Tanggal | Layar yang diubah | Ringkasan perubahan | Bukti |
|---|---|---|---|---|
| 1 | | | | `docs/screenshots/revisi/revisi-1-sebelum.png`, `revisi-1-sesudah.png` |
| 2 | | | | `docs/screenshots/revisi/revisi-2-sebelum.png`, `revisi-2-sesudah.png` |

Checklist bukti:

- [ ] Screenshot halaman proyek Stitch di `docs/screenshots/stitch/`
- [ ] Screenshot seluruh layar: beranda, berita, detail berita, pengumuman, detail pengumuman, profil, program studi, fasilitas, inkubator, detail startup, login, dashboard, CRUD admin
- [ ] Screenshot API key Stitch dengan key disamarkan
- [ ] Minimal 2 revisi dengan bukti sebelum/sesudah
- [ ] Ekspor desain ke folder `design/` melalui MCP
