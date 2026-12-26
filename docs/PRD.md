# Product Requirements Document (PRD)

## Portal Sekolah Tinggi Bisnis Cakrawala

| Item | Keterangan |
|---|---|
| Nama produk | Portal Sekolah Tinggi Bisnis Cakrawala (STB Cakrawala) |
| Jenis produk | Portal institusi perguruan tinggi (publik + panel admin) |
| Project UAS | Project 5 — Sekolah Tinggi Bisnis |
| Modul khusus | Inkubator Bisnis Mahasiswa dan Produk (`startups`, `startup_products`) |
| Mahasiswa | Muhammad Idhafi Ramadhan — C050425010 |
| Kelas / absen | WEB 3B / 5 |
| Mata kuliah | Pemrograman Berbasis Web (UAS berbasis project) |
| Versi dokumen | 1.0 |
| Tanggal | 27 Desember 2026 |
| Batas pengumpulan | 29 Desember 2026 (Edlink) |
| Status | Final untuk pengembangan |

---

## 1. Ringkasan Eksekutif

STB Cakrawala adalah sekolah tinggi bisnis fiktif di Bandung yang membutuhkan portal resmi untuk memperkenalkan institusi, program studi, fasilitas, berita, dan pengumuman kepada publik. Selain portal profil, STB Cakrawala memiliki program **Inkubator Bisnis Mahasiswa** yang membina startup mahasiswa beserta produk-produknya.

Dokumen ini menjadi acuan tunggal untuk desain (Google Stitch), frontend (Blade, Tailwind CSS, Alpine.js), backend (Laravel 13), database (MySQL lokal lalu PostgreSQL Supabase), penyimpanan gambar (Supabase Storage), deployment (Vercel), dan pengujian.

## 2. Latar Belakang dan Tujuan

### 2.1 Latar Belakang
Calon mahasiswa, orang tua, mitra industri, dan masyarakat membutuhkan satu kanal informasi resmi yang mudah diakses dari ponsel maupun desktop. Saat ini informasi STB Cakrawala tersebar dan belum ada wadah terpusat untuk menampilkan berita, pengumuman, program studi, fasilitas, serta hasil karya startup mahasiswa.

### 2.2 Tujuan Produk
1. Menyediakan portal publik yang dapat dibuka tanpa login dan rapi di lebar 360 px maupun 1366 px.
2. Menyediakan panel admin untuk mengelola konten portal dan modul Inkubator Bisnis.
3. Membedakan hak akses **admin** dan **editor** secara tegas, termasuk penolakan akses langsung (403).
4. Menampilkan modul khusus Inkubator Bisnis dan Produk secara menonjol di halaman publik dan dapat dikelola penuh lewat CRUD admin.
5. Menghasilkan aplikasi yang lolos pengujian otomatis, berjalan di PostgreSQL Supabase, menyimpan gambar di Supabase Storage, dan online di Vercel.

### 2.3 Indikator Keberhasilan
- Seluruh halaman publik dan admin berfungsi di aplikasi online (Vercel) tanpa error.
- Minimal 9 feature test lulus, termasuk test editor ditolak 403 pada manajemen pengguna.
- Minimal 6 tabel baru di luar `users` tersedia di PostgreSQL Supabase; Data API Supabase nonaktif.
- Semua unggahan gambar tersimpan di Supabase Storage dan tampil di halaman publik.
- Tidak ada `.env`, API key, atau password di repositori GitHub.

## 3. Pengguna dan Peran

| Peran | Siapa | Kebutuhan utama |
|---|---|---|
| Publik (tamu) | Calon mahasiswa, orang tua, mitra, masyarakat | Melihat profil, berita, pengumuman, prodi, fasilitas, dan startup mahasiswa tanpa login |
| Editor | Staf konten STB Cakrawala | Mengelola berita, pengumuman, dan modul Inkubator (startup + produk) |
| Admin | Pengelola portal | Semua yang dapat dilakukan editor, ditambah mengelola pengguna, program studi, dan fasilitas |

Catatan: tidak ada registrasi publik. Akun hanya dibuat oleh admin atau seeder.

## 4. Ruang Lingkup

### 4.1 Termasuk dalam Lingkup
- Portal publik: beranda, berita, pengumuman, profil (sambutan, visi-misi, nilai), program studi, fasilitas, Inkubator Bisnis (daftar + detail startup dan produk), login.
- Panel admin: dashboard, CRUD berita, CRUD pengumuman, CRUD startup beserta produk (repeater Alpine.js), CRUD program studi, CRUD fasilitas, CRUD pengguna dengan role.
- Autentikasi session login/logout, middleware role, validasi server, paginasi, slug unik, unggah gambar/PDF, pencarian dan filter.
- Seeder data contoh, feature test, migrasi MySQL → PostgreSQL, penyimpanan Supabase Storage, deployment Vercel.

### 4.2 Di Luar Lingkup (versi ini)
- Pendaftaran mahasiswa baru online atau form kontak (tombol CTA memakai `mailto:`).
- Form pengajuan startup oleh publik (CTA "Hubungi Inkubator" memakai `mailto:`).
- Pembayaran, e-learning, sistem akademik, atau KRS.
- Multi-bahasa, mode gelap, newsletter, dan pencarian lintas seluruh konten.
- Pengelolaan konten statis beranda (hero, sambutan direktur, visi-misi, nilai, footer) melalui admin; konten ini tetap di Blade.
- Soft delete, audit log, dan API publik.

## 5. Sitemap dan Navigasi

### 5.1 Halaman Publik

| Halaman | URI | Route name | View (resources/views/) |
|---|---|---|---|
| Beranda | `/` | `home` | `public.home` |
| Daftar berita | `/berita` | `berita.index` | `public.berita.index` |
| Detail berita | `/berita/{slug}` | `berita.show` | `public.berita.show` |
| Daftar pengumuman | `/pengumuman` | `pengumuman.index` | `public.pengumuman.index` |
| Detail pengumuman | `/pengumuman/{slug}` | `pengumuman.show` | `public.pengumuman.show` |
| Profil / Visi-Misi | `/profil` | `profil` | `public.profil` |
| Program studi | `/program-studi` | `prodi.index` | `public.prodi.index` |
| Fasilitas | `/fasilitas` | `fasilitas.index` | `public.fasilitas.index` |
| Inkubator (modul) | `/inkubator` | `inkubator.index` | `public.inkubator.index` |
| Detail startup (modul) | `/inkubator/{slug}` | `inkubator.show` | `public.inkubator.show` |
| Login | `/login` (GET, POST) | `login`, `login.store` | `auth.login` |

Navbar publik: logo STB Cakrawala, beranda, profil, program studi, berita, pengumuman, inkubator, fasilitas, dan tombol emas "Daftar Sekarang" (`mailto:pmb@stbcakrawala.ac.id`).

### 5.2 Halaman Admin (prefix `/admin`, middleware `auth`)

| Halaman | URI | Route name | Akses |
|---|---|---|---|
| Dashboard | `/admin` | `admin.dashboard` | admin, editor |
| CRUD berita | `/admin/berita` | `admin.berita.index/create/store/edit/update/destroy` | admin, editor |
| CRUD pengumuman | `/admin/pengumuman` | `admin.pengumuman.index/create/store/edit/update/destroy` | admin, editor |
| CRUD startup + produk | `/admin/startups` | `admin.startups.index/create/store/edit/update/destroy` | admin, editor |
| CRUD program studi | `/admin/program-studi` | `admin.prodi.index/create/store/edit/update/destroy` | admin saja |
| CRUD fasilitas | `/admin/fasilitas` | `admin.fasilitas.index/create/store/edit/update/destroy` | admin saja |
| CRUD pengguna | `/admin/pengguna` | `admin.pengguna.index/create/store/edit/update/destroy` | admin saja |

Logout: `POST /logout` (route `logout`, middleware `auth`).

## 6. Fitur Publik

### 6.1 Beranda (`/`)
1. **Navbar sticky** dengan menu lengkap dan menu mobile (Alpine.js).
2. **Hero** navy dengan eyebrow emas, headline "Tumbuhkan Ide, Bangun Bisnis Nyata", deskripsi, tombol "Jelajahi Program Studi" dan "Lihat Startup Mahasiswa", serta visual/placeholder lokal.
3. **Strip statistik** 4 item: mahasiswa (`1.250+`), program studi (dari database), startup binaan (dari database), mitra industri (`120+`).
4. **Sambutan Direktur**: foto/placeholder, teks sambutan, nama "Dr. Ratna Prameswari, M.M.", jabatan "Direktur STB Cakrawala".
5. **Berita & Kegiatan**: 3 berita `published` terbaru + tautan "Lihat Semua Berita".
6. **Pengumuman**: 4 pengumuman `published` terbaru + tautan lihat semua.
7. **Program Studi**: kartu seluruh program studi dari database.
8. **Inkubator Bisnis (modul khusus)**: section navy berisi 3 startup unggulan (`is_featured` diprioritaskan, dilengkapi startup terbaru bila kurang dari 3) + tombol "Jelajahi Semua Startup".
9. **Fasilitas Kampus**: kartu seluruh fasilitas dari database.
10. **CTA banner** "Siap Memulai Perjalanan Bisnismu?" dengan tombol hubungi kami (`mailto:info@stbcakrawala.ac.id`).
11. **Footer** 4 kolom: brand dan sosial, tautan jelajahi, layanan, kontak (Jl. Cakrawala No. 21, Bandung; (022) 1234-5678; info@stbcakrawala.ac.id), hak cipta.

### 6.2 Berita
- **Daftar (`/berita`)**: pencarian `q` pada judul atau ringkasan, urut `published_at` terbaru, 9 item per halaman, paginasi mempertahankan query string, empty state dan tombol reset.
- **Detail (`/berita/{slug}`)**: breadcrumb, tanggal, penulis, judul, gambar utama atau placeholder, isi aman sebagai paragraf, tautan kembali, dan 3 berita lain.
- Hanya berita `status = published` dan `published_at` kosong atau ≤ waktu sekarang yang boleh tampil publik. Draft dan jadwal masa depan harus 404.

### 6.3 Pengumuman
- **Daftar (`/pengumuman`)**: 8 item per halaman, kartu dengan tile tanggal emas, judul, ringkasan, paginasi, empty state.
- **Detail (`/pengumuman/{slug}`)**: tanggal, penulis, judul, isi, tombol unduh lampiran PDF bila ada, tautan kembali, dan pengumuman lain.
- Aturan publikasi sama dengan berita (draft dan jadwal masa depan 404).

### 6.4 Profil / Visi-Misi (`/profil`)
- Sambutan Direktur lengkap.
- **Visi**: "Menjadi sekolah tinggi bisnis unggulan yang melahirkan wirausahawan berintegritas dan berdaya saing global."
- **Misi**:
  1. Menyelenggarakan pendidikan bisnis terapan yang relevan dengan kebutuhan industri.
  2. Mengembangkan riset dan inovasi bisnis yang berdampak bagi masyarakat.
  3. Membina startup mahasiswa melalui inkubator bisnis yang aktif.
  4. Membangun kemitraan strategis dengan industri, pemerintah, dan komunitas.
- **Nilai**: Integritas, Kolaborasi, Berdampak.
- Konten halaman ini statis di Blade.

### 6.5 Program Studi (`/program-studi`)
- Menampilkan seluruh data program studi: jenjang, nama, gelar, deskripsi, akreditasi, gambar (opsional).
- Data awal: S1 Manajemen (Sarjana Manajemen, S.M.), S1 Akuntansi (Sarjana Akuntansi, S.Ak.), S1 Bisnis Digital (Sarjana Bisnis Digital, S.Bns.), akreditasi "Baik Sekali".
- Tombol "Konsultasi Program" memakai `mailto:pmb@stbcakrawala.ac.id`.

### 6.6 Fasilitas (`/fasilitas`)
- Menampilkan seluruh fasilitas: gambar, nama, deskripsi.
- Data awal: Laboratorium Bisnis Digital, Ruang Inkubator, Perpustakaan Bisnis, Co-working Space.
- Strip statistik singkat: "4 Fasilitas Unggulan", "3 Laboratorium", "24 Jam Akses Co-working".

### 6.7 Modul Khusus — Inkubator Bisnis Mahasiswa dan Produk

#### 6.7.1 Daftar Startup (`/inkubator`)
- Hero navy berisi judul "Dari Ide Kampus Menjadi Bisnis Nyata", deskripsi, dan 3 statistik: jumlah startup (database), jumlah produk (database), 12 mentor industri.
- **Filter dan pencarian** (form GET ke `inkubator.index`):
  - `q`: mencari pada nama startup atau nama founder.
  - `kategori`: salah satu dari `Teknologi`, `Kuliner`, `Fesyen`, `Jasa`, `Kreatif`, `Pendidikan`.
  - `status`: salah satu dari `inkubasi`, `aktif`, `lulus`.
- 9 startup per halaman, urut terbaru, paginasi mempertahankan query string.
- Kartu startup menampilkan logo (atau placeholder inisial), nama, badge kategori, badge status (Inkubasi, Aktif, Lulus), founder, program studi, ringkasan, dan tautan "Lihat Profil".
- Info jumlah hasil, chip filter aktif yang dapat dihapus, empty state "Startup tidak ditemukan" dengan tombol reset filter.
- CTA "Punya Ide Bisnis? Ajukan Startup-mu" dengan tombol `mailto:inkubator@stbcakrawala.ac.id`.

#### 6.7.2 Detail Startup (`/inkubator/{slug}`)
- Breadcrumb "Beranda / Inkubator / {nama}".
- Profil startup: logo, nama, badge kategori dan status, deskripsi, fakta founder, program studi, tahun berdiri, status.
- Kontak hanya ditampilkan bila tersedia: website, Instagram, email.
- **Produk Unggulan**: seluruh produk milik startup dalam grid kartu berisi gambar (atau placeholder), nama produk, deskripsi, dan harga format Rupiah (contoh `Rp65.000`). Jika harga kosong tampil "Hubungi startup". Jika belum ada produk tampil empty state.
- **Startup Lainnya**: maksimal 3 startup lain.
- Tautan kembali ke daftar inkubator.

### 6.8 Autentikasi
- Login dengan email dan password, opsi "Ingat saya", redirect ke dashboard admin atau halaman yang dituju.
- Tidak ada registrasi publik.
- Logout menghapus sesi dan mengarahkan kembali.

## 7. Fitur Admin

### 7.1 Dashboard
- Sapaan kepada pengguna yang login, 4 kartu statistik (jumlah berita, pengumuman, startup, produk), tabel 5 berita terbaru, daftar 5 startup terbaru, dan tombol aksi cepat.

### 7.2 CRUD Berita
- Daftar dengan pencarian, 10 item per halaman, badge status, tombol ubah dan hapus dengan konfirmasi.
- Form: judul, slug (opsional), ringkasan, isi, gambar (jpg/jpeg/png/webp, maks. 2 MB), status draft/published, tanggal terbit.
- Jika slug kosong, dibuat otomatis dari judul dan dijamin unik; jika diisi manual, divalidasi unik.
- Saat status `published` dan `published_at` kosong, tanggal terbit diisi waktu sekarang.
- Mengganti gambar akan menghapus file lama; menghapus berita menghapus gambarnya.

### 7.3 CRUD Pengumuman
- Sama seperti berita, ditambah unggahan lampiran PDF (maks. 5 MB) yang dapat diunduh dari halaman publik.

### 7.4 CRUD Startup dan Produk (Modul Khusus)
- Daftar dengan pencarian dan filter opsional, 10 item per halaman, jumlah produk per startup.
- Form startup: nama, slug (opsional), founder, program studi, kategori, status, tahun berdiri, deskripsi, logo, website, Instagram, email kontak, dan toggle "Tampilkan sebagai unggulan".
- **Repeater produk** dengan Alpine.js di dalam form startup:
  - Setiap produk: gambar (opsional), nama (wajib), deskripsi (opsional), harga (opsional, angka ≥ 0).
  - Minimal satu produk wajib diisi.
  - Tombol "Tambah Produk" dan "Hapus Produk".
  - Saat validasi gagal, isian lama dikembalikan melalui `old()`.
- Saat update: produk dengan ID diubah, produk tanpa ID dibuat, produk lama yang tidak lagi dikirim dihapus beserta gambarnya. Semua dalam transaksi database.
- Saat startup dihapus: logo, seluruh gambar produk, startup, dan seluruh produknya dihapus (cascade).
- Kategori dan status startup hanya boleh salah satu nilai yang ditetapkan.

### 7.5 CRUD Program Studi (Admin saja)
- Form: nama, jenjang, gelar, deskripsi, akreditasi, gambar (opsional).

### 7.6 CRUD Fasilitas (Admin saja)
- Form: nama, deskripsi, gambar (opsional).

### 7.7 CRUD Pengguna (Admin saja)
- Daftar pengguna dengan pencarian, 10 item per halaman, badge role.
- Form: nama, email unik, role (`admin` atau `editor`), password (minimal 8 karakter) dan konfirmasi; password boleh dikosongkan saat edit.
- Admin tidak boleh menghapus atau menurunkan role akun dirinya sendiri.

### 7.8 Perilaku Umum Panel Admin
- Sidebar navy dengan menu sesuai role; menu admin-only disembunyikan untuk editor.
- Topbar menampilkan nama dan role pengguna, tombol keluar.
- Responsif: sidebar menjadi drawer off-canvas di lebar 360 px, tabel dapat digulir horizontal di dalam pembungkus.
- Pesan sukses/gagal tampil di atas konten; error validasi tampil di bawah setiap field.
- Konfirmasi hapus sebelum mengirim request `DELETE`.

## 8. Hak Akses

| Fitur | Admin | Editor | Publik |
|---|---|---|---|
| Halaman publik | Ya | Ya | Ya |
| Login / logout | Ya | Ya | Login saja |
| Dashboard admin | Ya | Ya | Tidak |
| CRUD Berita | Ya | Ya | Baca yang published |
| CRUD Pengumuman | Ya | Ya | Baca yang published |
| CRUD Startup + Produk | Ya | Ya | Baca |
| CRUD Program Studi | Ya | **Tidak (403)** | Baca |
| CRUD Fasilitas | Ya | **Tidak (403)** | Baca |
| Manajemen Pengguna | Ya | **Tidak (403)** | Tidak |

**Aturan penegakan:**
- Role disimpan di `users.role` dengan nilai `admin` atau `editor` (default `editor`).
- Route admin umum memakai middleware `auth` dan `role:admin,editor`.
- Route program studi, fasilitas, dan pengguna memakai middleware tambahan `role:admin`.
- Menyembunyikan menu di sidebar bukan pengaman; akses URL langsung oleh editor wajib menghasilkan HTTP **403**.
- Guest yang membuka route admin diarahkan ke halaman login.

## 9. Alur Pengguna Utama

1. **Publik mencari startup:** buka `/inkubator` → isi pencarian `Kopi` → pilih kategori `Kuliner` → klik Terapkan → buka kartu `Kopi Loka` → lihat produk dan harga → kembali ke daftar.
2. **Admin menulis berita:** login → dashboard → "Tambah Berita" → isi form dan unggah gambar → simpan → berita tampil di `/berita` dan beranda (jika published).
3. **Editor mengelola startup:** login sebagai editor → `/admin/startups` → tambah startup dengan dua produk → ubah produk pertama → hapus produk kedua → simpan → produk yang dihapus hilang dari database dan Storage.
4. **Editor ditolak:** login sebagai editor → buka `/admin/pengguna` lewat URL langsung → menerima halaman **403**.
5. **Konten draft:** admin menyimpan berita berstatus draft → publik membuka `/berita/{slug-draft}` → **404**.

## 10. Kebutuhan Data

### 10.1 Diagram Relasi

```mermaid
erDiagram
    USERS ||--o{ BERITAS : "menulis"
    USERS ||--o{ PENGUMUMANS : "menulis"
    PROGRAM_STUDIS ||--o{ STARTUPS : "menaungi"
    STARTUPS ||--|{ STARTUP_PRODUCTS : "memiliki"
```

### 10.2 Daftar Tabel

Total ada **7 tabel**: `users` ditambah **6 tabel baru** (melebihi syarat minimal 4 tabel di luar `users`).

#### `users`
| Kolom | Tipe | Aturan |
|---|---|---|
| id | BIGINT | Primary key, auto increment |
| name | VARCHAR(255) | Wajib |
| email | VARCHAR(255) | Wajib, unik |
| email_verified_at | TIMESTAMP | Nullable |
| password | VARCHAR(255) | Wajib, di-hash |
| role | VARCHAR(20) | Default `editor`, index; nilai `admin` atau `editor` |
| remember_token | VARCHAR(100) | Nullable |
| timestamps | TIMESTAMP | created_at, updated_at |

#### `beritas`
| Kolom | Tipe | Aturan |
|---|---|---|
| id | BIGINT | Primary key |
| user_id | BIGINT | Nullable, FK → `users.id`, `nullOnDelete` |
| judul | VARCHAR(255) | Wajib |
| slug | VARCHAR(255) | Unik, index |
| ringkasan | VARCHAR(500) | Nullable |
| isi | LONGTEXT | Wajib |
| gambar | VARCHAR(255) | Nullable, path di media disk |
| status | VARCHAR(20) | Default `draft`, index; `draft` atau `published` |
| published_at | TIMESTAMP | Nullable, index |
| timestamps | TIMESTAMP | created_at, updated_at |

Index gabungan: `(status, published_at)`.

#### `pengumumans`
| Kolom | Tipe | Aturan |
|---|---|---|
| id | BIGINT | Primary key |
| user_id | BIGINT | Nullable, FK → `users.id`, `nullOnDelete` |
| judul | VARCHAR(255) | Wajib |
| slug | VARCHAR(255) | Unik, index |
| ringkasan | VARCHAR(500) | Nullable |
| isi | LONGTEXT | Wajib |
| lampiran | VARCHAR(255) | Nullable, path PDF di media disk |
| status | VARCHAR(20) | Default `draft`, index; `draft` atau `published` |
| published_at | TIMESTAMP | Nullable, index |
| timestamps | TIMESTAMP | created_at, updated_at |

Index gabungan: `(status, published_at)`.

#### `program_studis`
| Kolom | Tipe | Aturan |
|---|---|---|
| id | BIGINT | Primary key |
| nama | VARCHAR(150) | Wajib |
| jenjang | VARCHAR(10) | Wajib, mis. `S1` |
| gelar | VARCHAR(100) | Wajib |
| deskripsi | TEXT | Wajib |
| akreditasi | VARCHAR(50) | Nullable |
| gambar | VARCHAR(255) | Nullable |
| timestamps | TIMESTAMP | created_at, updated_at |

#### `fasilitas`
| Kolom | Tipe | Aturan |
|---|---|---|
| id | BIGINT | Primary key |
| nama | VARCHAR(150) | Wajib |
| deskripsi | TEXT | Wajib |
| gambar | VARCHAR(255) | Nullable |
| timestamps | TIMESTAMP | created_at, updated_at |

#### `startups` (modul khusus)
| Kolom | Tipe | Aturan |
|---|---|---|
| id | BIGINT | Primary key |
| program_studi_id | BIGINT | Nullable, FK → `program_studis.id`, `nullOnDelete` |
| nama | VARCHAR(150) | Wajib |
| slug | VARCHAR(255) | Unik, index |
| founder | VARCHAR(150) | Wajib |
| kategori | VARCHAR(30) | Wajib, index; salah satu dari 6 kategori |
| status | VARCHAR(20) | Default `inkubasi`, index; `inkubasi`, `aktif`, `lulus` |
| tahun_berdiri | SMALLINT UNSIGNED | Wajib, 2000–2100 |
| deskripsi | TEXT | Wajib |
| logo | VARCHAR(255) | Nullable |
| website | VARCHAR(255) | Nullable, URL |
| instagram | VARCHAR(255) | Nullable, URL |
| kontak_email | VARCHAR(255) | Nullable, email |
| is_featured | BOOLEAN | Default false |
| timestamps | TIMESTAMP | created_at, updated_at |

Index gabungan: `(status, kategori)`.

#### `startup_products` (modul khusus)
| Kolom | Tipe | Aturan |
|---|---|---|
| id | BIGINT | Primary key |
| startup_id | BIGINT | Wajib, FK → `startups.id`, `cascadeOnDelete` |
| nama | VARCHAR(150) | Wajib |
| deskripsi | TEXT | Nullable |
| harga | DECIMAL(12,2) | Nullable, ≥ 0 |
| gambar | VARCHAR(255) | Nullable |
| timestamps | TIMESTAMP | created_at, updated_at |

### 10.3 Nilai Enumerasi
- **Role pengguna:** `admin`, `editor`.
- **Status konten (berita, pengumuman):** `draft`, `published`.
- **Kategori startup:** `Teknologi`, `Kuliner`, `Fesyen`, `Jasa`, `Kreatif`, `Pendidikan`.
- **Status startup:** `inkubasi` (label "Inkubasi"), `aktif` (label "Aktif"), `lulus` (label "Lulus").

Nilai disimpan sebagai `string` dan divalidasi `Rule::in(...)` (bukan tipe enum database) agar kompatibel dengan MySQL, PostgreSQL, dan SQLite untuk test.

### 10.4 Aturan Validasi Server
| Form | Aturan utama |
|---|---|
| Berita | `judul` required string max 255; `slug` nullable alpha_dash max 255 unik (abaikan ID sendiri); `ringkasan` nullable max 500; `isi` required string; `gambar` nullable image jpg/jpeg/png/webp max 2048 KB; `status` required in draft,published; `published_at` nullable date |
| Pengumuman | Sama seperti berita dengan `lampiran` nullable file PDF max 5120 KB |
| Startup | `nama` required max 150; `slug` nullable alpha_dash unik; `founder` required max 150; `program_studi_id` nullable exists; `kategori` required in kategori; `status` required in status startup; `tahun_berdiri` required integer 2000–2100; `deskripsi` required; `logo` nullable image max 2048 KB; `website` nullable url max 255; `instagram` nullable url max 255; `kontak_email` nullable email max 255; `is_featured` nullable boolean |
| Produk pada form startup | `products` required array min 1; `products.*.id` nullable exists di `startup_products` milik startup tersebut; `products.*.nama` required max 150; `products.*.deskripsi` nullable max 2000; `products.*.harga` nullable numeric min 0 max 9999999999; `products.*.gambar` nullable image jpg/jpeg/png/webp max 2048 KB |
| Program studi | `nama` required max 150; `jenjang` required max 10; `gelar` required max 100; `deskripsi` required; `akreditasi` nullable max 50; `gambar` nullable image max 2048 KB |
| Fasilitas | `nama` required max 150; `deskripsi` required; `gambar` nullable image max 2048 KB |
| Pengguna | `name` required max 150; `email` required email max 255 unik (abaikan ID sendiri); `role` required in admin,editor; `password` required min 8 confirmed saat create, nullable min 8 confirmed saat update |

Semua validasi dilakukan di **FormRequest** (server-side). Validasi HTML5 di browser hanya pelengkap.

### 10.5 Aturan Slug Unik
- Slug dibuat dari judul/nama dengan `Str::slug`.
- Jika slug sudah dipakai, tambahkan akhiran angka: `judul-2`, `judul-3`, dan seterusnya sampai unik.
- Saat update, slug milik record sendiri tidak dianggap duplikat.
- Slug yang diisi manual harus lolos validasi unik.

### 10.6 Media dan Penyimpanan File
- Semua unggahan disimpan ke disk yang dikonfigurasi `config('filesystems.media_disk')` (env `MEDIA_DISK`): `public` saat lokal, `s3` (Supabase Storage) saat produksi.
- Path file yang disarankan: `berita/`, `pengumuman/`, `prodi/`, `fasilitas/`, `startups/logo/`, `startups/produk/`.
- URL file dihasilkan accessor model (`image_url`, `logo_url`, `lampiran_url`) memakai `Storage::disk(...)->url(...)`, bukan `asset('storage/...')` yang di-hardcode.
- File lama dihapus saat diganti atau saat record dihapus.
- Bucket Supabase Storage: `images` (public).

## 11. Kebutuhan Non-Fungsional

### 11.1 Desain Visual
- Warna: navy `#0D2A4D` (gelap `#081A33`, medium `#143A66`) dan emas `#C9A227` (terang `#E2B94B`, lembut `#FBF3DC`); netral latar `#F7F9FC`, teks `#0F172A`/`#334155`, border `#E2E8F0`.
- Font Plus Jakarta Sans (400–800).
- Kartu radius 16 px, tombol/input radius 12 px, badge pill.
- Gaya modern bersih, banyak ruang kosong, shadow halus.
- Emas hanya untuk CTA utama, eyebrow, link aktif, dan badge highlight; tidak ada teks putih di atas emas.
- Beranda memakai susunan hero + strip statistik + kartu.

### 11.2 Responsif
- Wajib rapi tanpa horizontal scroll pada lebar **360 px** dan **1366 px**.
- Mobile: menu hamburger, grid menjadi satu kolom, filter bertumpuk, sidebar admin menjadi drawer, tombol minimal 44 px.
- Gambar yang belum tersedia memakai placeholder lokal bernuansa navy/emas.

### 11.3 Aksesibilitas
- Bahasa dokumen `id`; satu H1 per halaman; hierarki heading benar.
- `alt` pada gambar, `aria-label` pada tombol ikon, `aria-expanded` pada menu mobile.
- Fokus keyboard terlihat; kontras teks memadai.
- Menghormati `prefers-reduced-motion`.

### 11.4 Keamanan dan Privasi
- Password di-hash (cast `hashed`).
- CSRF pada semua form; validasi server; escaping output Blade (`{{ }}`), tanpa `{!! !!}` untuk input pengguna.
- Login dibatasi throttle 10 percobaan per menit.
- `.env`, API key, password, dan connection string tidak pernah di-commit atau dimasukkan laporan.
- Screenshot API key Stitch wajib disamarkan.

### 11.5 Kompatibilitas Database
- Migration harus berjalan di MySQL (lokal), PostgreSQL (Supabase), dan SQLite (test) tanpa SQL spesifik vendor.
- Semua query memakai Eloquent/Query Builder.

## 12. Arsitektur dan Teknologi

| Lapisan | Teknologi |
|---|---|
| Framework | Laravel 13, PHP 8.3+ |
| Tampilan | Blade (layout + komponen), Tailwind CSS, Alpine.js, Vite |
| Database lokal | MySQL |
| Database produksi | PostgreSQL (Supabase) |
| Penyimpanan file | Disk `public` (lokal) → Supabase Storage (S3-compatible) |
| Autentikasi | Session guard Laravel + middleware role kustom |
| Deployment | Vercel (PHP runtime serverless) |
| Desain | Google Stitch + MCP ke Antigravity IDE, hasil di `design/` |
| Agen | OpenCode / Antigravity IDE dengan `AGENTS.md` dan prompt di `docs/prompts/` |

Struktur folder bukti:

```text
portal-uas/
├─ AGENTS.md
├─ docs/
│  ├─ PRD.md
│  ├─ prompt-desain.md
│  ├─ prompts/
│  ├─ screenshots/
│  ├─ laporan/
│  └─ hasil-test.txt
├─ design/
├─ app/ database/ resources/ routes/ tests/
└─ .env.example
```

## 13. Kriteria Selesai (Acceptance Criteria)

### 13.1 Publik
- [ ] Semua route publik terbuka tanpa login dan mengembalikan HTTP 200, termasuk saat data kosong (empty state ramah).
- [ ] Beranda menampilkan hero, strip statistik, sambutan direktur, 3 berita published terbaru, 4 pengumuman published terbaru, daftar prodi, fasilitas, 3 startup unggulan, CTA, dan footer.
- [ ] `/berita` mendukung pencarian `q`, 9 item per halaman, dan paginasi mempertahankan query string.
- [ ] `/berita/{slug}` hanya menampilkan berita published; draft dan tanggal terbit masa depan mengembalikan 404.
- [ ] `/pengumuman` 8 item per halaman; detail menampilkan tombol unduh hanya bila lampiran ada.
- [ ] `/profil` menampilkan sambutan, visi, 4 misi, dan 3 nilai.
- [ ] `/program-studi` dan `/fasilitas` memuat data terbaru dari database.
- [ ] `/inkubator` mendukung pencarian nama/founder, filter kategori, filter status, 9 item per halaman, chip filter aktif, empty state dan reset filter.
- [ ] `/inkubator/{slug}` menampilkan profil, 4 fakta cepat, kontak bila ada, produk dengan harga Rupiah (atau "Hubungi startup"), dan maksimal 3 startup lain.
- [ ] Tampilan rapi di 360 px dan 1366 px tanpa horizontal scroll.

### 13.2 Admin dan Role
- [ ] Login berhasil untuk akun valid dan gagal dengan pesan error untuk kredensial salah; logout menghapus sesi.
- [ ] Admin dapat membuat, membaca, mengubah, dan menghapus berita, pengumuman, startup + produk, program studi, fasilitas, dan pengguna.
- [ ] Editor dapat mengelola berita, pengumuman, dan startup + produk.
- [ ] Editor mendapat **403** saat membuka `/admin/pengguna`, `/admin/program-studi`, dan `/admin/fasilitas`, baik lewat menu maupun URL langsung.
- [ ] Menu admin-only tidak tampil di sidebar editor.
- [ ] Form startup mewajibkan minimal satu produk; repeater Alpine.js dapat menambah dan menghapus baris produk.
- [ ] Menghapus produk dari form update menghapus produk tersebut dari database dan media disk.
- [ ] Menghapus startup menghapus logo, gambar produk, seluruh produk (cascade), dan record startup.
- [ ] Admin tidak dapat menghapus atau menurunkan role akun dirinya sendiri.
- [ ] Semua input tervalidasi di server dan error tampil di field yang sesuai.

### 13.3 Data, Penyimpanan, dan Deployment
- [ ] `php artisan migrate:fresh --seed` sukses di MySQL lokal dan PostgreSQL Supabase.
- [ ] Terdapat 6 tabel baru di luar `users`; slug unik otomatis untuk berita, pengumuman, dan startup.
- [ ] Data API Supabase nonaktif dan screenshot tersimpan.
- [ ] Gambar yang diunggah melalui admin tersimpan di Supabase Storage (bucket `images`) dan tampil di halaman publik.
- [ ] Aplikasi online di Vercel dapat dibuka tanpa login; halaman publik, login, CRUD admin, dan modul Inkubator berfungsi.
- [ ] Tidak ada `.env`, API key, atau password di repositori GitHub.

### 13.4 Pengujian Otomatis
Minimal **9 feature test** lulus (`php artisan test`):
- [ ] Beranda menampilkan konten publik dan startup unggulan.
- [ ] Detail berita published tampil 200 dan draft 404.
- [ ] Admin dapat login dan logout.
- [ ] Admin dapat membuat berita dengan slug unik dan unggahan gambar.
- [ ] Validasi server menolak input tidak valid dan tipe file salah.
- [ ] Editor ditolak 403 pada manajemen pengguna; admin mendapat 200.
- [ ] Editor ditolak 403 pada program studi dan fasilitas, tetapi boleh mengelola berita dan startup.
- [ ] Filter kategori dan halaman detail startup menampilkan produk dengan harga benar.
- [ ] Editor dapat membuat, mengubah, dan menghapus startup beserta produk (termasuk cascade dan penghapusan produk).

## 14. Rencana Pengujian

| Jenis | Cakupan |
|---|---|
| Feature test otomatis (PHPUnit) | 9 skenario pada bagian 13.4, memakai `RefreshDatabase`, factory, dan `Storage::fake` untuk unggahan |
| Uji manual lokal | Login admin/editor, CRUD semua modul, akses 403 editor, draft 404, unggah gambar, filter inkubator |
| Uji responsif | Browser DevTools pada 360 px dan 1366 px untuk semua halaman publik dan admin |
| Uji online | Skenario yang sama diulang pada URL Vercel dengan database dan Storage Supabase |

Perintah verifikasi utama:

```bash
php artisan test
npm run build
```

## 15. Asumsi, Batasan, dan Risiko

| Kategori | Keterangan |
|---|---|
| Asumsi | Nama institusi, alamat, nomor telepon, dan pejabat adalah fiktif untuk keperluan UAS |
| Asumsi | Akun admin dan editor awal dibuat oleh seeder; kredensial produksi diatur melalui env dan dikirim terpisah ke dosen |
| Batasan | Waktu pengerjaan efektif tiga hari dan deployment memakai Vercel serverless |
| Risiko | Kegagalan deploy serverless (cache view/sesi) → mitigasi: `SESSION_DRIVER=cookie`, `CACHE_STORE=array`, `LOG_CHANNEL=stderr`, `VIEW_COMPILED_PATH=/tmp` bila perlu |
| Risiko | Koneksi PostgreSQL Supabase dari serverless → gunakan connection pooler dan `DB_SSLMODE=require` |
| Risiko | Kebocoran rahasia → `.env` di-`.gitignore`, secret hanya di dashboard Vercel, screenshot key disamarkan |
| Risiko | Error agen → setiap perbaikan dicatat di `docs/prompts/perbaikan-agen.md` |

## 16. Kepatuhan terhadap Ketentuan UAS

| Ketentuan UAS | Pemenuhan |
|---|---|
| Minimal 4 tabel utama selain `users`, termasuk modul khusus | 6 tabel baru: `beritas`, `pengumumans`, `program_studis`, `fasilitas`, `startups`, `startup_products` |
| Dua role: admin (semua modul) dan editor (hanya konten yang ditentukan PRD) | Bagian 8: editor hanya berita, pengumuman, startup + produk |
| Validasi server, paginasi, slug unik pada konten publik | Bagian 10.4, 10.5, 6.2, 6.3, 6.7 |
| Minimal 5 feature test, termasuk editor ditolak 403 pada manajemen pengguna | 9 feature test pada bagian 13.4 |
| Tampilan rapi pada 360 px dan 1366 px | Bagian 11.2 |
| Fitur dasar portal: hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, footer | Bagian 6.1–6.6 |
| Modul khusus wajib ada di halaman publik dan CRUD admin | Bagian 6.7 dan 7.4 (`/inkubator`, `/inkubator/{slug}`, `/admin/startups`) |

## 17. Pemetaan Bukti UAS

| Tugas | Bukti |
|---|---|
| 1 | `docs/PRD.md` (dokumen ini) |
| 2 | `AGENTS.md`, `docs/prompt-desain.md` |
| 3–5 | Screenshot proyek Stitch, seluruh layar, revisi, dan API key tersamar di `docs/screenshots/stitch/` dan `docs/screenshots/revisi/` |
| 6 | `docs/stitch-mcp-output.txt` dan isi folder `design/` |
| 7 | Output `opencode --version`, repositori GitHub |
| 8 | `docs/prompts/frontend.md`, screenshot desktop 1366 px dan mobile 360 px |
| 9 | `docs/prompts/backend.md`, `docs/hasil-test.txt` |
| 10–11 | Screenshot dashboard Supabase, Data API nonaktif, Table Editor, dan Storage |
| 12 | URL Vercel, screenshot aplikasi online, akun admin uji dikirim terpisah |
| Laporan & video | `Laporan_UAS_WEB_Muhammad_Idhafi_Ramadhan_C050425010.pdf`, video YouTube 5–8 menit |

## 18. Glosarium

| Istilah | Arti |
|---|---|
| Publik | Pengunjung tanpa login |
| Editor | Pengguna dengan role `editor`, mengelola konten tertentu saja |
| Admin | Pengguna dengan role `admin`, akses semua modul |
| Startup | Usaha/bisnis rintisan mahasiswa yang dibina inkubator |
| Produk | Barang atau jasa yang dijual oleh sebuah startup |
| Slug | Bagian URL yang unik dan mudah dibaca, dibuat dari judul/nama |
| Draft | Konten berstatus belum diterbitkan dan tidak tampil di publik |
| Media disk | Disk penyimpanan file yang dapat berganti dari `public` ke `s3` melalui env `MEDIA_DISK` |
| Data API | API otomatis Supabase yang wajib dinonaktifkan pada UAS ini |
