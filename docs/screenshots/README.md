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

## `github/` — bukti Tugas 7 (repositori Git)

Tautan: https://github.com/idhafira/portal-stb-cakrawala (repo **Public**, branch `main`)

| File | Isi |
|---|---|
| `01-repo-beranda.png` | Halaman utama repo: badge Public, branch `main`, struktur Laravel 13 (`app/`, `bootstrap/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `tests/`) + `docs/` + `design/` + `.env.example` |
| `02-riwayat-commit.png` | Halaman Commits branch `main`: commit `docs: tambahkan tautan repositori GitHub di README`, `chore: inisialisasi proyek Laravel 13 dan bukti opencode --version`, dan commit desain/MCP sebelumnya |

## Folder yang masih menunggu aplikasi berjalan

| Folder | Isi yang direncanakan |
|---|---|
| `desktop-1366/` | Screenshot aplikasi Laravel online (Vercel) di lebar 1366 px |
| `mobile-360/` | Screenshot aplikasi Laravel online (Vercel) di lebar 360 px |
| `supabase/` | Screenshot dashboard, Table Editor, dan Storage Supabase |
| `vercel/` | Screenshot dashboard Vercel dan aplikasi online |

> **Keamanan:** jangan pernah menaruh screenshot API key yang belum disamarkan, file `.env`, password, atau connection string di repositori ini.
