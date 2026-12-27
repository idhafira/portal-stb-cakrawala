---
name: "STB Cakrawala — Academic Prestige"
description: "Modern, clean, and trustworthy design system for Sekolah Tinggi Bisnis Cakrawala combining deep academic navy with restrained warm gold accents."
---

## Overview

**Sekolah Tinggi Bisnis Cakrawala (STB Cakrawala)** adalah institusi pendidikan tinggi bisnis di Indonesia yang memadukan kurikulum bisnis terapan, mentor industri, dan inkubator startup aktif. Sistem desain ini dirancang untuk memancarkan kredibilitas akademik, kejelasan informasi, dan semangat kewirausahaan modern bagi calon mahasiswa, orang tua, mitra industri, serta pelaku startup binaan.

Gaya visualnya mengusung pendekatan **Corporate / Modern** dengan ruang putih yang lega, bayangan halus (*soft shadows*), hierarki tipografi yang tegas, serta penggunaan warna emas secara hemat hanya untuk titik fokus utama.

### Do's and Don'ts
- **Do:** Gunakan teks putih murni hanya di atas latar navy (`#081A33`, `#0D2A4D`, `#143A66`) dan teks gelap (`#081A33` atau `#0F172A`) di atas latar putih, abu-abu lembut, atau emas.
- **Do:** Gunakan warna emas (`#C9A227`, `#E2B94B`, `#FBF3DC`) secara hemat — hanya untuk CTA utama, label *eyebrow*, status aktif navigasi, *badge* unggulan, dan aksen sorotan.
- **Don't:** Jangan pernah meletakkan teks putih di atas warna emas.
- **Don't:** Jangan gunakan `backdrop-blur` berlebihan selain pada *sticky navbar* putih transparan, dan hindari kolase foto stok atau dekorasi berlebihan yang mengganggu keterbacaan.

## Colors

Palet warna berpusat pada **Navy Utama** (`#0D2A4D`) dan **Navy Gelap** (`#081A33`) sebagai fondasi otoritas akademik, dipadukan dengan **Emas Utama** (`#C9A227`) sebagai aksen kehormatan dan aksi utama di atas latar halaman abu-abu kebiruan yang bersih (`#F7F9FC`).

```yaml
colors:
  navy-dark: "#081A33"
  on-navy-dark: "#FFFFFF"
  navy-primary: "#0D2A4D"
  on-navy-primary: "#FFFFFF"
  navy-medium: "#143A66"
  on-navy-medium: "#FFFFFF"
  gold-primary: "#C9A227"
  on-gold-primary: "#081A33"
  gold-light: "#E2B94B"
  gold-soft: "#FBF3DC"
  on-gold-soft: "#081A33"
  surface-page: "#F7F9FC"
  on-surface-page: "#0F172A"
  surface-card: "#FFFFFF"
  on-surface-card: "#0F172A"
  text-primary: "#0F172A"
  text-secondary: "#334155"
  border-subtle: "#E2E8F0"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-soft: "#DCFCE7"
  on-success-soft: "#15803D"
  error: "#B91C1C"
  on-error: "#FFFFFF"
```

## Typography

Seluruh antarmuka menggunakan keluarga huruf **Plus Jakarta Sans** dengan bobot tebal (`700`–`800`) untuk judul dan bobot reguler hingga medium (`400`–`500`) untuk teks isi. Ikon menggunakan **Material Symbols Outlined** dengan gaya garis seragam.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 56px
    fontWeight: 800
    lineHeight: 64px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 34px
    fontWeight: 800
    lineHeight: 42px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.015em
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.015em
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: -0.01em
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
  body-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 15px
    fontWeight: 600
    lineHeight: 20px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.04em
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** hingga `1280px` pada desktop dengan padding samping `24px`, dan **Fluid Grid** pada mobile (`360px`) dengan padding samping `16px`. Ritme spasi berpegang pada kelipatan `8px`. Jarak antar-section adalah `80px` di desktop dan `56px` di mobile.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-desktop: 80px
  section-mobile: 56px
  page-margin-desktop: 24px
  page-margin-mobile: 16px
```

## Elevation & Depth

Hierarki permukaan mengandalkan kontras antara latar halaman (`#F7F9FC`) dan kartu putih bersih (`#FFFFFF`) yang diperkuat dengan border halus `1px` (`#E2E8F0`) serta satu *ambient shadow* lembut yang seragam (`shadow-sm shadow-navy-primary/5`) untuk menciptakan kedalaman tanpa kesan berat.

## Shapes

Sudut membulat diterapkan secara konsisten untuk memberi kesan ramah namun terstruktur: kartu menggunakan radius `16px`, tombol dan kolom input menggunakan radius `12px`, dan *badge* atau *pill* menggunakan radius penuh (`9999px`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  button: 12px
  card: 16px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat cepat, fungsional, dan tidak berlebihan. Perubahan status tombol dan kartu (*hover* atau *focus*) merespons dalam `150ms`, sementara pembukaan menu navigasi mobile bergerak mulus dalam `220ms` menggunakan kurva deselerasi.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada suara:** Profesional, inspiratif, lugas, dan terpercaya dalam Bahasa Indonesia baku yang modern (hindari jargon berlebihan atau terjemahan kaku).
- **Kapitalisasi:** *Title Case* untuk nama program studi, tombol aksi, dan judul kartu; *Sentence case* untuk deskripsi dan paragraf.
- **Label aksi:** Gunakan kata kerja yang jelas dan berorientasi tindakan, seperti *"Daftar Sekarang"*, *"Jelajahi Program Studi"*, *"Baca selengkapnya →"*, dan *"Lihat Profil →"*.
- **Angka & Tanggal:** Gunakan titik sebagai pemisah ribuan pada angka Indonesia (misalnya `1.250+`) dan format tanggal singkat yang konsisten (`14 Okt 2026`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
