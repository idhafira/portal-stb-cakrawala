# Prompt Desain — Portal STB Cakrawala

**Panduan copas untuk Google Stitch — total hanya 7 prompt (5 desain + 2 revisi wajib).**

Dokumen ini adalah bukti Tugas 2 (prompt desain dari PRD) dan dipakai untuk Tugas 3–6.
Setiap langkah berisi **satu blok prompt** yang tinggal di-copy, lalu catatan screenshot yang harus diambil.

| Item | Keterangan |
|---|---|
| Institusi (fiktif) | Sekolah Tinggi Bisnis Cakrawala (STB Cakrawala), Bandung |
| Modul khusus | Inkubator Bisnis Mahasiswa dan Produk (`/inkubator`, `/inkubator/{slug}`, `/admin/startups`) |
| Warna | Navy `#0D2A4D` / `#081A33` + emas `#C9A227` |
| Font | Plus Jakarta Sans |
| Gaya | Modern bersih, banyak ruang kosong, kartu `rounded-2xl` (16 px), tombol/input `rounded-xl` (12 px) |
| Ukuran acuan | Desktop 1366 px dan mobile 360 px |

---

## Cara Pakai (baca sekali saja)

1. **Satu proyek Stitch untuk semua langkah.** Buat proyek baru di Langkah 1. Daftar **“Examples”** di beranda Stitch adalah contoh bawaan Google, bukan proyek Anda — abaikan.
2. Untuk setiap langkah: klik **Copy** di blok prompt → tempel di kotak prompt proyek yang sama → kirim → **tunggu sampai selesai**.
3. Jangan mengirim prompt langkah berikutnya sebelum desain langkah sekarang selesai.
4. Jika Stitch bertanya/menawarkan pilihan, pilih yang paling dekat dengan isi prompt lalu lanjut.
5. Setiap selesai satu langkah, ambil screenshot semua layar yang dihasilkan dengan nama file sesuai baris **Bukti** (huruf kecil semua).
6. Bahasa prompt sengaja **Inggris** agar hasil desain konsisten; teks yang tampil di layar tetap **Bahasa Indonesia**.
7. Jika Stitch hanya menampilkan versi desktop, kirim satu pesan tambahan: `Also create the 360px mobile version of every screen above using the same design system.`

---

## Daftar Langkah

| Langkah | Prompt | Yang dikerjakan | Bukti screenshot (di `docs/screenshots/`) |
|---:|---|---|---|
| 1 | — | Buat proyek Stitch | `stitch/01-proyek-baru.png` |
| 2 | **Prompt 1** | Beranda | `stitch/02-beranda-desktop.png`, `stitch/03-beranda-mobile-360.png` |
| 3 | **Prompt 2** | Berita (daftar + detail) & Pengumuman (daftar + detail) | `stitch/04-berita-index.png`, `05-berita-detail.png`, `06-pengumuman-index.png`, `07-pengumuman-detail.png` |
| 4 | **Prompt 3** | Profil, Program Studi, Fasilitas | `stitch/08-profil.png`, `09-program-studi.png`, `10-fasilitas.png` |
| 5 | **Prompt 4** | Inkubator Bisnis (daftar + detail startup) — modul khusus | `stitch/11-inkubator-list.png`, `12-startup-detail.png` |
| 6 | **Prompt 5** | Panel admin: login, dashboard, CRUD, form startup + repeater produk, pengguna | `stitch/13-login-admin.png`, `14-dashboard-admin.png`, `15-crud-berita-list.png`, `16-crud-berita-form.png`, `17-form-startup-produk.png`, `18-admin-pengguna.png` |
| 7 | **Prompt 6** | **Revisi wajib 1** — konsistensi visual (desktop 1366) | `revisi/revisi-1-sebelum-beranda.png`, `revisi-1-sesudah-beranda.png`, `revisi-1-sebelum-inkubator.png`, `revisi-1-sesudah-inkubator.png` |
| 8 | **Prompt 7** | **Revisi wajib 2** — mobile 360 px & Inkubator | `revisi/revisi-2-sebelum-beranda-mobile.png`, `revisi-2-sesudah-beranda-mobile.png`, `revisi-2-sebelum-inkubator-mobile.png`, `revisi-2-sesudah-inkubator-mobile.png`, `revisi-2-sebelum-startup-detail-mobile.png`, `revisi-2-sesudah-startup-detail-mobile.png` |
| 9 | — | Panen bukti: daftar proyek, API key tersamar, ekspor MCP | `stitch/19-daftar-proyek.png`, `stitch/20-api-key-tersamar.png` |

---

## Design System (acuan untuk semua prompt)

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

- **Font:** Plus Jakarta Sans. H1 56 px desktop / 34 px mobile; H2 36 px / 28 px; H3 20 px; body 16 px / 15 px.
- **Sudut:** kartu 16 px, tombol dan input 12 px, badge pill.
- **Tombol utama:** emas `#C9A227`, teks navy gelap. **Tombol di atas navy:** transparan, border putih/40, teks putih.
- **Container:** maks. 1280 px; padding samping 24 px desktop, 16 px mobile; jarak antar-section 80 px desktop, 56 px mobile.
- **Emas dipakai hemat:** hanya CTA utama, eyebrow, link aktif, badge unggulan, dan highlight. Jangan pernah teks putih di atas emas.

---

## Langkah 1 — Buat Akun dan Proyek Stitch

1. Buka `https://stitch.withgoogle.com` lalu login dengan akun Google Anda.
2. Klik **Create new project / New project** (tombol **+**).
3. Beri nama proyek: `STB Cakrawala - Portal Inkubator Bisnis`.
4. Pilih tipe **Web** (jika diminta), lalu buka proyek tersebut.

**Prompt:** belum ada.

**Bukti (Tugas 3):** screenshot halaman proyek yang masih kosong dengan nama proyek terlihat → `docs/screenshots/stitch/01-proyek-baru.png`.

---

## Langkah 2 — Prompt 1: Beranda

Tempel:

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
H2 "Program Studi" centered with short description. Three equal cards: "S1 Manajemen", "S1 Akuntansi", "S1 Bisnis Digital". Each card has a navy icon in a soft gold/navy rounded square, degree name, short 2-line description, small accreditation badge "Baik Sekali", and "Pelajari Program →" link. Cards: white, 16px radius, subtle border, hover accent gold line on top. Mobile: single column.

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

**Bukti:** `stitch/02-beranda-desktop.png` dan `stitch/03-beranda-mobile-360.png`.

---

## Langkah 3 — Prompt 2: Berita & Pengumuman (4 layar)

Tempel:

```text
Using the same STB Cakrawala design system as the homepage (navy #0D2A4D, gold #C9A227, Plus Jakarta Sans, white cards with 16px radius, 12px buttons, soft shadows, modern and clean), design FOUR pages at desktop 1366px and mobile 360px: Berita index, Berita detail, Pengumuman index, and Pengumuman detail. Use Indonesian UI copy and reuse the same sticky navbar and navy footer on every page.

PAGE 1: BERITA INDEX (/berita) — "Berita" active in the navbar
- Compact header on #F7F9FC: breadcrumb "Beranda / Berita", H1 "Berita & Kegiatan", short one-line subtitle.
- Search row: white search input with search icon and placeholder "Cari berita...", plus navy button "Cari" (max width 480px; stack full-width on mobile).
- Info line: "Menampilkan 9 berita terbaru".
- 3-column grid of 9 article cards on desktop, 1 column on mobile. Each card: 16:10 rounded image, meta row with gold dot + category + date, bold navy title (max 2 lines), 2-line excerpt, "Baca selengkapnya →" link.
- Sample titles: "STB Cakrawala Resmikan Ruang Inkubator Baru", "Mahasiswa Bisnis Digital Raih Juara Kompetisi Nasional", "Seminar Kewirausahaan Hadirkan 5 Pendiri Startup", "Program Mentoring Bisnis Batch 7 Resmi Dibuka", "Kerja Sama dengan 10 UMKM Bandung", "Pameran Produk Mahasiswa Semester Ganjil". Repeat similar titles until there are 9 cards.
- Empty state component note: soft dashed card with icon, text "Belum ada berita yang cocok." and outline button "Reset Pencarian".
- Pagination: "Sebelumnya", numbered pages with the active page as a navy pill with gold accent, "Berikutnya".

PAGE 2: BERITA DETAIL (/berita/{slug})
- Breadcrumb "Beranda / Berita / STB Cakrawala Resmikan Ruang Inkubator Baru".
- Centered article column max-width 760px: category/date badge row, large navy H1, author + publish date with small icon, rounded 16:9 featured image, body paragraphs with one H2 subheading and one blockquote with a gold left border.
- Soft "Bagikan" row with 3 outline icon buttons, and link "← Kembali ke Berita".
- Section "Berita Lainnya": 3 small article cards (image top, title, date) in a 3-column row on desktop, stacked on mobile.

PAGE 3: PENGUMUMAN INDEX (/pengumuman) — "Pengumuman" active in the navbar
- Header on #F7F9FC: breadcrumb "Beranda / Pengumuman", H1 "Pengumuman", subtitle "Informasi resmi terbaru untuk mahasiswa dan civitas akademika."
- Single-column list (max width 900px, centered) of 8 announcement cards: left gold date tile (large day number + month, e.g. "12 / Nov"), bold navy title, 2-line gray excerpt, right-side chevron or "Lihat Detail →" link. Cards white, 16px radius, 1px #E2E8F0 border, soft shadow, hover gold accent.
- Sample titles: "Jadwal Ujian Tengah Semester Ganjil", "Pembukaan Pendaftaran Startup Batch 7", "Libur Hari Raya", "Beasiswa Prestasi Semester Genap", "Kegiatan Mentor Inkubator Minggu Ini". Repeat similar titles until there are 8 cards.
- Empty state note: "Belum ada pengumuman." and pagination at the bottom.

PAGE 4: PENGUMUMAN DETAIL (/pengumuman/{slug})
- Breadcrumb "Beranda / Pengumuman / Pembukaan Pendaftaran Startup Batch 7".
- Desktop two-column layout: main column (max-width 760px) with gold date tile + title row, H1 title, publish date and author line, body paragraphs and a short numbered list, then an "Lampiran" card with PDF icon, file name "Panduan-Startup-Batch-7.pdf" and a gold-outline button "Unduh Lampiran" (only shown when an attachment exists). Side column: card "Pengumuman Lainnya" with 4 small links (title + date).
- Link "← Kembali ke Pengumuman".

MOBILE 360px: single column for all four pages, no horizontal scroll, readable 15-16px body text, pagination wraps cleanly, search controls full-width.
```

**Bukti:** `stitch/04-berita-index.png`, `stitch/05-berita-detail.png`, `stitch/06-pengumuman-index.png`, `stitch/07-pengumuman-detail.png`.

---

## Langkah 4 — Prompt 3: Profil, Program Studi, Fasilitas (3 layar)

Tempel:

```text
Using the same STB Cakrawala design system (navy #0D2A4D, gold #C9A227, Plus Jakarta Sans, 16px cards, 12px buttons, modern and clean), design THREE public pages at desktop 1366px and mobile 360px: Profil, Program Studi, and Fasilitas. Use Indonesian UI copy, the same sticky navbar, and the same navy footer on every page.

PAGE 1: PROFIL / VISI-MISI (/profil) — "Profil" active in the navbar
- Compact header on #F7F9FC: breadcrumb "Beranda / Profil", H1 "Tentang STB Cakrawala", short subtitle.
- Sambutan Direktur section: two columns. Left: rounded photo of a female director in formal business attire with a navy/gold frame. Right: gold eyebrow "Sambutan Direktur", H2 "Mencetak Pemimpin Bisnis yang Berdampak", 3 welcome paragraphs, name "Dr. Ratna Prameswari, M.M." and title "Direktur STB Cakrawala".
- Visi & Misi section: two columns. Left card "Visi" with navy background, white text, gold quote icon, and text "Menjadi sekolah tinggi bisnis unggulan yang melahirkan wirausahawan berintegritas dan berdaya saing global." Right card "Misi" with 4 items, each with a gold number circle: "Menyelenggarakan pendidikan bisnis terapan yang relevan dengan kebutuhan industri.", "Mengembangkan riset dan inovasi bisnis yang berdampak bagi masyarakat.", "Membina startup mahasiswa melalui inkubator bisnis yang aktif.", "Membangun kemitraan strategis dengan industri, pemerintah, dan komunitas."
- "Nilai Kami" row: 3 equal icon cards "Integritas", "Kolaborasi", "Berdampak" with one-line descriptions.
- CTA banner "Siap Memulai Perjalanan Bisnismu?" and footer.

PAGE 2: PROGRAM STUDI (/program-studi) — "Program Studi" active in the navbar
- Header on #F7F9FC: breadcrumb "Beranda / Program Studi", H1 "Program Studi", short subtitle.
- 3-column grid on desktop (1 column on mobile) of 3 detailed program cards: "S1 Manajemen", "S1 Akuntansi", "S1 Bisnis Digital". Each card: navy icon tile, degree title, short 2-3 line description, "Akreditasi: Baik Sekali" badge, quick facts "Jenjang S1" and "Durasi 8 Semester", graduate degree line ("Gelar: Sarjana Manajemen (S.M.)", "Gelar: Sarjana Akuntansi (S.Ak.)", "Gelar: Sarjana Bisnis Digital (S.Bns.)"), and a gold CTA "Konsultasi Program".
- Bottom CTA banner and footer.

PAGE 3: FASILITAS (/fasilitas) — "Fasilitas" active in the navbar
- Header on #F7F9FC: breadcrumb "Beranda / Fasilitas", H1 "Fasilitas Kampus", short subtitle.
- 2-column grid on desktop, 1 column on mobile, of 4 large photo cards with rounded 16px corners and a navy gradient caption overlay at the bottom: "Laboratorium Bisnis Digital", "Ruang Inkubator", "Perpustakaan Bisnis", "Co-working Space". Each card has a small gold label "Fasilitas", a white title and a 2-3 line description.
- Statistic strip: "4 Fasilitas Unggulan", "3 Laboratorium", "24 Jam Akses Co-working".
- Bottom CTA banner and footer.

MOBILE 360px: all pages single column, photo above text on Profil, full-width CTA buttons, no horizontal scroll.
```

**Bukti:** `stitch/08-profil.png`, `stitch/09-program-studi.png`, `stitch/10-fasilitas.png`.

---

## Langkah 5 — Prompt 4: Inkubator Bisnis (2 layar) — modul khusus

Tempel:

```text
Using the same STB Cakrawala design system (navy #0D2A4D, gold #C9A227, Plus Jakarta Sans, 16px cards, 12px buttons, modern and clean), design the flagship INKUBATOR BISNIS module: the startup list page and the startup detail page, at desktop 1366px and mobile 360px. Use Indonesian UI copy and the same sticky navbar and navy footer.

PAGE 1: INKUBATOR LIST (/inkubator) — "Inkubator" active in the navbar (gold/navy)
- Navy hero header (#0D2A4D to #081A33): gold eyebrow "Inkubator Bisnis Mahasiswa", white H1 "Dari Ide Kampus Menjadi Bisnis Nyata", short description, and a row of 3 translucent stat cards: "48 Startup Binaan", "36 Produk Aktif", "12 Mentor Industri".
- White filter card (16px radius, soft shadow) overlapping the bottom of the hero: search input placeholder "Cari startup atau founder...", Kategori select (Semua Kategori, Teknologi, Kuliner, Fesyen, Jasa, Kreatif, Pendidikan), Status select (Semua Status, Inkubasi, Aktif, Lulus), and gold button "Terapkan". Also show an example of active filter chips with an "x" (removable) and a "Reset" link.
- Info line: "Menampilkan 9 startup".
- 3-column grid on desktop (1 column on mobile) of 9 startup cards. Each card: white, 16px radius, 64px logo tile with soft background and initials or logo, bold navy startup name, category badge (soft navy), status badge (Inkubasi = soft gold, Aktif = soft blue-navy, Lulus = soft green), founder name + study program with a small person icon, 2-line description, footer row with "Lihat Profil →".
- Sample cards: "Kopi Loka" (Kuliner, Aktif, Raka Pratama, S1 Manajemen), "EduPintar" (Teknologi, Inkubasi, Nadia Salsabila, S1 Bisnis Digital), "Tenun Aria" (Kreatif, Lulus, Bima Arya, S1 Manajemen), "HijauKita" (Jasa, Aktif, Salsabila Putri, S1 Akuntansi), "FinTrack" (Teknologi, Inkubasi, Dimas Prasetyo, S1 Akuntansi), "Dapur Bunda" (Kuliner, Aktif, Intan Maharani, S1 Manajemen). Repeat similar cards until there are 9.
- Empty state component: soft dashed card with icon, text "Startup tidak ditemukan" and outline button "Reset Filter".
- Pagination at the bottom ("Sebelumnya", page numbers with navy active pill, "Berikutnya").
- Closing CTA strip: "Punya Ide Bisnis? Ajukan Startup-mu" with gold button "Hubungi Inkubator".

PAGE 2: STARTUP DETAIL (/inkubator/{slug}) — "Inkubator" active in the navbar
- Breadcrumb "Beranda / Inkubator / Kopi Loka".
- White profile card: large 80px logo tile, H1 "Kopi Loka", category badge "Kuliner" and status badge "Aktif", one-line tagline, then 4 quick facts in a row with icons: "Founder: Raka Pratama", "Program Studi: S1 Manajemen", "Tahun Berdiri: 2024", "Status: Aktif". On mobile the 4 facts become a 2x2 grid.
- Description section "Tentang Kopi Loka" with 2 short paragraphs, and a contact row with chips: "koploka.id", "@kopiloka", "halo@kopiloka.id" (only shown when available).
- Section "Produk Unggulan" with a 3-column grid on desktop (1 column on mobile) of product cards: 4:3 product image or placeholder, bold navy product name, 2-line description, price in Rupiah "Rp65.000" in navy/gold, and a small category label "Kuliner". Sample products for Kopi Loka: "Kopi Arabika Gayo 200g — Rp65.000", "Cold Brew Botol 250ml — Rp25.000", "Paket Kopi Nusantara — Rp120.000". Include an empty state note "Belum ada produk" for startups without products.
- Section "Startup Lainnya": 3 small startup cards in a row on desktop, stacked on mobile.
- Closing CTA strip and footer.

MOBILE 360px: filter fields stacked full-width, single column cards, stats as 3 compact cards, product cards equal height, no horizontal scroll.
```

**Bukti:** `stitch/11-inkubator-list.png` dan `stitch/12-startup-detail.png`.

---

## Langkah 6 — Prompt 5: Panel Admin (login, dashboard, CRUD, form startup, pengguna)

Tempel:

```text
Using the same STB Cakrawala design system (navy #0D2A4D, gold #C9A227, Plus Jakarta Sans, 16px cards, 12px buttons, modern and clean), design the ADMIN PANEL at desktop 1366px with clean responsive mobile 360px layouts. Use Indonesian UI copy. Include these six screens/components:

1. LOGIN PAGE (/login)
Split screen desktop. Left 45% navy panel (#0D2A4D to #081A33) with logo mark, subtle gold decorative arcs, white headline "Kelola Konten STB Cakrawala" and short supporting text. Right 55% white area with a centered form card (max-width 420px, 16px radius, soft shadow): title "Masuk ke Panel Admin", subtitle "Gunakan akun yang diberikan admin.", email input with icon and label "Email", password input with show/hide icon and label "Password", "Ingat saya" checkbox, full-width gold button "Masuk", small help text "Khusus admin dan editor.", plus a validation error example "Email atau password salah." under an input. Mobile 360px: compact navy top banner, form below.

2. ADMIN SHELL + DASHBOARD (/admin)
Admin shell: left sidebar 260px navy #081A33 with logo at the top, navigation items with icons: Dashboard (active with gold left bar and lighter navy background), Berita, Pengumuman, Inkubator, Program Studi, Fasilitas, Pengguna; bottom mini profile "Admin STB Cakrawala" with role badge "Admin" and "Keluar" link. Top bar white with page title/breadcrumb on the left, user avatar + role badge on the right. Mobile 360px: sidebar becomes an off-canvas drawer toggled by a hamburger in the top bar.
Dashboard content: welcome heading "Halo, Admin" with today's date; 4 stat cards with icons "Total Berita", "Pengumuman", "Startup Binaan", "Produk" (white cards, navy numbers, one gold accent); two-column row with "Berita Terbaru" table (title, status badge Draft/Published, date) and "Aksi Cepat" card with gold-outline buttons "Tulis Berita", "Tambah Pengumuman", "Tambah Startup"; bottom "Startup Terbaru" list with category and status badges.

3. CRUD LIST PATTERN (/admin/berita)
Content card header: title "Berita" and count "12 berita" on the left, gold button "+ Tambah Berita" on the right. Search row with input "Cari judul berita..." and a gray "Cari" button. Clean table with rounded header row on #F7F9FC: columns "Gambar" (thumbnail 64x40), "Judul", "Status" badge (Published = soft green, Draft = soft gray-gold), "Tanggal Terbit", "Aksi" (edit icon button navy, delete icon button red outline). Pagination at the bottom. Include a delete confirmation modal component: centered card "Hapus berita ini?" with outline button "Batal" and red button "Hapus".

4. CRUD FORM PATTERN (/admin/berita/create)
Two-column layout on desktop: main column with fields "Judul", "Slug" (helper "Kosongkan untuk dibuat otomatis"), "Ringkasan" textarea, "Isi" long textarea; side column with "Status" select (Draft, Published), "Tanggal Terbit" date input, image upload dropzone with preview ("Unggah Gambar", helper "JPG, PNG, atau WebP, maks. 2 MB"), gold button "Simpan Berita" and outline "Batal". Show a red validation error under one field ("Judul wajib diisi."). Include soft green success alert and soft red error alert components at the top of content, and rounded 12px inputs with visible focus rings.

5. STARTUP FORM WITH PRODUCT REPEATER (/admin/startups/create) — admin shell with "Inkubator" active
Header: title "Tambah Startup", subtitle "Lengkapi profil startup dan daftarkan minimal satu produk.", breadcrumb "Admin / Startup / Tambah".
Section "Profil Startup": two-column layout. Left: "Nama Startup", "Founder", "Program Studi" select (S1 Manajemen, S1 Akuntansi, S1 Bisnis Digital), "Kategori" select (Teknologi, Kuliner, Fesyen, Jasa, Kreatif, Pendidikan), "Status" select (Inkubasi, Aktif, Lulus), "Tahun Berdiri" number input. Right: "Deskripsi" textarea, logo upload dropzone with preview, "Website", "Instagram", "Email Kontak", and a toggle "Tampilkan sebagai unggulan" with helper "Startup unggulan tampil di beranda."
Section "Produk Startup": helper text "Minimal satu produk wajib diisi." A repeatable product card list (Alpine.js repeater style): each card is a white bordered 16px card with a product image upload thumbnail, fields "Nama Produk", "Deskripsi" (optional), "Harga (Rp)" number input with "Rp" prefix, and a red icon button "Hapus Produk" in the top-right corner. Show two filled product cards (example: "Kopi Arabika Gayo 200g", harga 65000; "Cold Brew Botol 250ml", harga 25000) and one empty/collapsed state example. Below the list: gold-outline button "+ Tambah Produk". Validation error example: "Minimal satu produk harus diisi." in red below the product section. Sticky bottom action bar: gold button "Simpan Startup" and outline button "Batal".

6. USER MANAGEMENT PAGE (/admin/pengguna) — admin shell with "Pengguna" active
Header: title "Pengguna" and count "4 pengguna" on the left, gold button "+ Tambah Pengguna" on the right. Info banner (soft gold background #FBF3DC, navy text) with info icon: "Hanya admin yang dapat mengelola pengguna. Editor tidak dapat mengakses halaman ini." Search input "Cari nama atau email...". Table columns "Nama", "Email", "Role" badge (Admin = navy, Editor = soft gold), "Dibuat", "Aksi" (edit, delete). Sample rows: "Admin STB Cakrawala — admin@stbcakrawala.test — Admin", "Editor STB Cakrawala — editor@stbcakrawala.test — Editor", "Rina Kartika — rina@stbcakrawala.test — Editor". Pagination at the bottom. Optional small form panel "Tambah Pengguna" with Nama, Email, Role select, Password, Konfirmasi Password and buttons "Simpan" / "Batal".

MOBILE 360px: single column forms, tables scroll horizontally inside a wrapper, buttons full-width where appropriate, no page-level horizontal scroll.
```

**Bukti:** `stitch/13-login-admin.png`, `stitch/14-dashboard-admin.png`, `stitch/15-crud-berita-list.png`, `stitch/16-crud-berita-form.png`, `stitch/17-form-startup-produk.png`, `stitch/18-admin-pengguna.png`.

---

## Langkah 7 — Prompt 6: Revisi Wajib 1 — Konsistensi Visual

**Sebelum mengirim Prompt 6**, ambil screenshot kondisi saat ini (desktop 1366 px) untuk layar berikut:

| Layar (desktop 1366 px) | Sebelum | Sesudah |
|---|---|---|
| Beranda — wajib | `revisi/revisi-1-sebelum-beranda.png` | `revisi/revisi-1-sesudah-beranda.png` |
| Inkubator daftar — wajib | `revisi/revisi-1-sebelum-inkubator.png` | `revisi/revisi-1-sesudah-inkubator.png` |
| Dashboard admin — disarankan | `revisi/revisi-1-sebelum-admin.png` | `revisi/revisi-1-sesudah-admin.png` |

Ambil kolom **Sebelum** dulu → kirim Prompt 6 → tunggu selesai → ambil kolom **Sesudah** untuk layar yang sama. Jika terlanjur mengirim revisi tanpa screenshot "sebelum", salin screenshot lama di `stitch/` yang diambil sebelum revisi (mis. `stitch/02-beranda-desktop.png` → `revisi/revisi-1-sebelum-beranda.png`); jangan mengarang hasil.

Tempel:

```text
Review the current STB Cakrawala designs and revise them for visual consistency without changing the overall structure. Apply the changes across all screens in this project.
1. Make sure gold #C9A227 is used only for primary CTAs, eyebrow labels, active nav states, and highlight badges. Remove any gold from large backgrounds or decorative elements that compete with the main CTA.
2. Standardize all cards to 16px radius, 1px #E2E8F0 border, and a single soft shadow. Standardize all buttons and inputs to 12px radius.
3. Fix typography hierarchy: only one H1 per page, H2 section titles consistent at 36px desktop / 28px mobile, body text at 16px desktop / 15px mobile, and line height 1.6 for paragraphs.
4. Ensure spacing follows an 8px rhythm and every section has consistent top and bottom padding (80px desktop / 56px mobile).
5. Check contrast: on navy backgrounds use white or gold-light text only; on white backgrounds use navy #0D2A4D or slate #334155 for text; never put white text on gold.
6. Align the navbar CTA, footer columns, and stat strip consistently across all pages.
Return the updated screens and summarize the changes.
```

**Bukti (Tugas 4):** screenshot sesudah revisi → `revisi/revisi-1-sesudah-beranda.png` dan `revisi/revisi-1-sesudah-inkubator.png` (tambah `-sesudah-admin.png` bila diambil). Catat perubahan di Langkah 9.

---

## Langkah 8 — Prompt 7: Revisi Wajib 2 — Mobile 360 px dan Inkubator

**Sebelum mengirim Prompt 7**, ambil screenshot versi mobile 360 px dari kondisi setelah revisi 1:

| Layar (mobile 360 px) | Sebelum | Sesudah |
|---|---|---|
| Beranda — wajib | `revisi/revisi-2-sebelum-beranda-mobile.png` | `revisi/revisi-2-sesudah-beranda-mobile.png` |
| Inkubator daftar — wajib | `revisi/revisi-2-sebelum-inkubator-mobile.png` | `revisi/revisi-2-sesudah-inkubator-mobile.png` |
| Detail startup Kopi Loka — wajib | `revisi/revisi-2-sebelum-startup-detail-mobile.png` | `revisi/revisi-2-sesudah-startup-detail-mobile.png` |
| Admin (drawer + form startup) — disarankan | `revisi/revisi-2-sebelum-admin-mobile.png` | `revisi/revisi-2-sesudah-admin-mobile.png` |

Ambil kolom **Sebelum** dulu → kirim Prompt 7 → tunggu selesai → ambil kolom **Sesudah** untuk layar yang sama.

Tempel:

```text
Review and revise the mobile 360px versions and the Inkubator module pages.
1. Verify every page at 360px width has no horizontal scroll. Navbar collapses to a hamburger menu; grids become one column; buttons become full-width or clearly separated; filter fields in /inkubator stack vertically.
2. Improve the Inkubator list: ensure each startup card shows logo, name, category badge, status badge, founder + study program, short description, and "Lihat Profil" link with clear hierarchy. Make active filters visible as removable chips and ensure the empty state and pagination look clean.
3. Improve the Inkubator detail: make the startup profile summary scannable, the quick facts readable on mobile in a 2x2 grid, and product cards show image, name, description, Rupiah price, and consistent equal heights.
4. Refine the admin experience at 360px: sidebar becomes an off-canvas drawer, tables scroll horizontally inside a wrapper or switch to stacked cards, and the product repeater in the startup form remains usable.
5. Increase touch target sizes to at least 44px for all buttons, links, and icons on mobile.
Return the updated screens and summarize the changes.
```

**Bukti (Tugas 4):** screenshot sesudah revisi → `revisi/revisi-2-sesudah-beranda-mobile.png`, `revisi/revisi-2-sesudah-inkubator-mobile.png`, `revisi/revisi-2-sesudah-startup-detail-mobile.png` (tambah `-sesudah-admin-mobile.png` bila diambil). Catat perubahan di Langkah 9.

---

## Langkah 9 — Panen Bukti: Daftar Proyek, API Key, dan Ekspor MCP

Tidak ada prompt Stitch di langkah ini. Kerjakan berurutan:

1. **Daftar proyek (Tugas 4):** kembali ke halaman utama Stitch, ambil screenshot proyek `STB Cakrawala - Portal Inkubator Bisnis` beserta daftar layarnya → `docs/screenshots/stitch/19-daftar-proyek.png`.
2. **API key (Tugas 5):** buat API key Stitch di pengaturan akun, ambil screenshot, lalu **samarkan seluruh key** (kotak hitam/blur) sebelum disimpan → `docs/screenshots/stitch/20-api-key-tersamar.png`. Jangan pernah menaruh key asli di screenshot, dokumen, atau repositori.
3. **Ekspor MCP (Tugas 6):** hubungkan MCP Stitch ke Antigravity IDE sesuai panduan Word, ekspor semua layar ke folder `design/`, lalu simpan output perintah daftar proyek MCP ke `docs/stitch-mcp-output.txt`.
4. **Rapikan nama file:** pastikan semua bukti di `docs/screenshots/stitch/` dan `docs/screenshots/revisi/` sudah memakai nama sesuai tabel di atas.

### Daftar Revisi dan Bukti

Isi tabel ini setelah revisi dijalankan di Stitch (jangan dikarang; isi sesuai yang benar-benar terjadi):

| Revisi | Tanggal | Layar yang diubah | Ringkasan perubahan | Bukti |
|---|---|---|---|---|
| 1 | 26 Des 2026 | 31 layar dari 32 (15 desktop + 16 mobile); dashboard admin desktop tidak berubah | Konsistensi visual: emas hanya untuk CTA/eyebrow/nav aktif/badge penting; kartu 16 px + border 1 px `#E2E8F0` + satu shadow; tombol/input radius 12 px; satu H1 per halaman, hierarki H2 36/28, body 16/15 line-height 1,6; ritme 8 px, padding section 80/56; kontras; navbar/footer/stat strip selaras; banner CTA beranda jadi navy; H1 form tambah berita mobile dilengkapi | `revisi/revisi-1-sebelum-beranda.png`, `revisi-1-sesudah-beranda.png`, `revisi-1-sebelum-inkubator.png`, `revisi-1-sesudah-inkubator.png`, `revisi-1-sebelum-admin.png`, `revisi-1-sesudah-admin.png` |
| 2 | 26 Des 2026 | 16 layar mobile (beranda, berita index/detail, pengumuman index/detail, profil, program studi, fasilitas, inkubator list, startup detail, login admin, dashboard admin, berita list/create, startup create, pengguna); 16 layar desktop tidak diubah | Target sentuh 44 px (tombol menu, tautan menu mobile, pagination, chip filter, tombol/field admin, kontrol login); chip filter aktif berlabel `Kategori: ...` / `Status: ...` dan dapat dihapus; empty state Inkubator; quick facts 2×2 dan kartu produk sama tinggi; drawer off-canvas admin + tabel scroll dalam wrapper; repeater produk nyaman di 360 px. Catatan: sebagian tautan teks sekunder publik masih di bawah 44 px (dirapikan saat implementasi Laravel) | `revisi/revisi-2-sebelum-beranda-mobile.png`, `revisi-2-sesudah-beranda-mobile.png`, `revisi-2-sebelum-inkubator-mobile.png`, `revisi-2-sesudah-inkubator-mobile.png`, `revisi-2-sebelum-startup-detail-mobile.png`, `revisi-2-sesudah-startup-detail-mobile.png`, `revisi-2-sebelum-admin-mobile.png`, `revisi-2-sesudah-admin-mobile.png` |

### Checklist Bukti Desain

- [x] `stitch/01-proyek-baru.png` — halaman proyek Stitch (Tugas 3)
- [x] `stitch/02`–`18` — semua layar publik, modul Inkubator, dan admin (Tugas 4)
- [x] Revisi 1, beranda: `revisi/revisi-1-sebelum-beranda.png` dan `revisi-1-sesudah-beranda.png` (Tugas 4)
- [x] Revisi 1, Inkubator daftar: `revisi/revisi-1-sebelum-inkubator.png` dan `revisi-1-sesudah-inkubator.png` (Tugas 4)
- [x] Revisi 2, beranda mobile: `revisi/revisi-2-sebelum-beranda-mobile.png` dan `revisi-2-sesudah-beranda-mobile.png` (Tugas 4)
- [x] Revisi 2, Inkubator mobile: `revisi/revisi-2-sebelum-inkubator-mobile.png` dan `revisi-2-sesudah-inkubator-mobile.png` (Tugas 4)
- [x] Revisi 2, detail startup mobile: `revisi/revisi-2-sebelum-startup-detail-mobile.png` dan `revisi-2-sesudah-startup-detail-mobile.png` (Tugas 4)
- [x] `stitch/20-api-key-tersamar.png` — API key Stitch disamarkan (Tugas 5)
- [x] `stitch/21-mcp-setup-tersamar.png` — screenshot Setup MCP Stitch (nilai API key disamarkan)
- [ ] `stitch/19-daftar-proyek.png` — halaman daftar proyek Stitch (Tugas 4; pelengkap)
- [x] `docs/stitch-mcp-output.txt` — output tool MCP `list_projects` (Tugas 6)
- [x] Isi folder `design/` — ekspor MCP: 16 HTML desktop, 16 HTML mobile, `design-system.json`, `components/`, `DESIGN.md`, `project.json`, `README.md` (Tugas 6)
- [x] Tabel Daftar Revisi di atas sudah diisi
- [x] Bukti tambahan: `stitch/mobile/` (16 layar mobile final), `stitch/proses/` (7 screenshot proses dari `SS.docx`), `revisi/revisi-1-*-admin.png` (form startup desktop), dan `revisi/revisi-2-*-admin-mobile.png` (form startup + drawer mobile)
