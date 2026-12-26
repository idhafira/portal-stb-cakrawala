# Diagram Sistem — Portal STB Cakrawala

Dokumen ini memuat rangkaian/diagram proyek sebagai pelengkap `docs/PRD.md` dan `docs/libraries.txt`.
Diagram ditulis dengan [Mermaid](https://mermaid.js.org/) sehingga dapat dirender di GitHub, VS Code, atau Antigravity IDE.

## 1. Arsitektur Aplikasi

```mermaid
flowchart LR
    P["Pengunjung publik"] -->|HTTP| V["Vercel — Laravel 13 (serverless)"]
    A["Admin / Editor"] -->|"login + CRUD"| V
    V -->|Eloquent| DB[("PostgreSQL — Supabase")]
    V -->|"Storage::disk('s3')"| ST[("Supabase Storage — bucket images")]
    V -.->|"MEDIA_DISK=public (lokal)"| L[("storage/app/public")]
    V -->|Blade + Tailwind + Alpine| P
```

- **Pengembangan lokal:** MySQL + disk `public` (`MEDIA_DISK=public`).
- **Produksi:** PostgreSQL Supabase + Supabase Storage (`MEDIA_DISK=s3`).
- Kode yang sama dipakai di kedua lingkungan; perbedaan hanya pada `.env`.

## 2. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ BERITAS : "menulis"
    USERS ||--o{ PENGUMUMANS : "menulis"
    PROGRAM_STUDIS ||--o{ STARTUPS : "menaungi"
    STARTUPS ||--|{ STARTUP_PRODUCTS : "memiliki"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin | editor"
    }

    BERITAS {
        bigint id PK
        bigint user_id FK "nullable, nullOnDelete"
        string judul
        string slug UK
        string ringkasan "nullable"
        longtext isi
        string gambar "nullable"
        string status "draft | published"
        timestamp published_at "nullable"
    }

    PENGUMUMANS {
        bigint id PK
        bigint user_id FK "nullable, nullOnDelete"
        string judul
        string slug UK
        string ringkasan "nullable"
        longtext isi
        string lampiran "nullable, PDF"
        string status "draft | published"
        timestamp published_at "nullable"
    }

    PROGRAM_STUDIS {
        bigint id PK
        string nama
        string jenjang
        string gelar
        text deskripsi
        string akreditasi "nullable"
        string gambar "nullable"
    }

    FASILITAS {
        bigint id PK
        string nama
        text deskripsi
        string gambar "nullable"
    }

    STARTUPS {
        bigint id PK
        bigint program_studi_id FK "nullable, nullOnDelete"
        string nama
        string slug UK
        string founder
        string kategori "Teknologi | Kuliner | Fesyen | Jasa | Kreatif | Pendidikan"
        string status "inkubasi | aktif | lulus"
        smallint tahun_berdiri
        text deskripsi
        string logo "nullable"
        string website "nullable"
        string instagram "nullable"
        string kontak_email "nullable"
        boolean is_featured
    }

    STARTUP_PRODUCTS {
        bigint id PK
        bigint startup_id FK "cascadeOnDelete"
        string nama
        text deskripsi "nullable"
        decimal harga "nullable, >= 0"
        string gambar "nullable"
    }
```

Total **7 tabel**: `users` + 6 tabel baru (`beritas`, `pengumumans`, `program_studis`, `fasilitas`, `startups`, `startup_products`).

## 3. Sitemap dan Alur Navigasi

```mermaid
flowchart TD
    Home["/ — Beranda (home)"]
    Home --> Berita["/berita — Daftar berita (q, paginasi 9)"]
    Berita --> BeritaDetail["/berita/{slug} — Detail berita"]
    Home --> Pengumuman["/pengumuman — Daftar pengumuman (paginasi 8)"]
    Pengumuman --> PengumumanDetail["/pengumuman/{slug} — Detail + unduh lampiran"]
    Home --> Profil["/profil — Sambutan, visi-misi, nilai"]
    Home --> Prodi["/program-studi — Program studi"]
    Home --> Fasilitas["/fasilitas — Fasilitas kampus"]
    Home --> Inkubator["/inkubator — Inkubator Bisnis (q, kategori, status)"]
    Inkubator --> StartupDetail["/inkubator/{slug} — Profil startup + produk"]
    Home --> Login["/login — Masuk admin/editor"]
    Login --> Admin["/admin — Dashboard admin"]
```

## 4. Alur Hak Akses (Role)

```mermaid
flowchart TD
    G["Tamu (belum login)"] -->|"buka /admin/..."| LG["Redirect ke /login"]
    LG --> L["Login (email + password)"]
    L --> R{"users.role?"}
    R -->|admin| ADM["Semua menu admin:<br/>Dashboard, Berita, Pengumuman,<br/>Startup + Produk, Program Studi,<br/>Fasilitas, Pengguna"]
    R -->|editor| EDT["Menu editor:<br/>Dashboard, Berita, Pengumuman,<br/>Startup + Produk"]
    EDT -->|"URL langsung /admin/pengguna<br/>/admin/program-studi<br/>/admin/fasilitas"| F403["HTTP 403 Forbidden"]
    ADM --> OK["HTTP 200"]
    EDT --> OK2["HTTP 200 (modul diizinkan)"]
```

Aturan ditegakkan di server dengan middleware `role`:

| Route admin | Middleware | admin | editor |
|---|---|---|---|
| `admin.dashboard` | `auth` + `role:admin,editor` | 200 | 200 |
| `admin.berita.*` | `auth` + `role:admin,editor` | 200 | 200 |
| `admin.pengumuman.*` | `auth` + `role:admin,editor` | 200 | 200 |
| `admin.startups.*` | `auth` + `role:admin,editor` | 200 | 200 |
| `admin.prodi.*` | `auth` + `role:admin` | 200 | **403** |
| `admin.fasilitas.*` | `auth` + `role:admin` | 200 | **403** |
| `admin.pengguna.*` | `auth` + `role:admin` | 200 | **403** |

## 5. Alur Publikasi Konten (Berita / Pengumuman)

```mermaid
flowchart LR
    A["Admin / Editor membuat konten"] --> B{"status = published<br/>dan published_at <= sekarang?"}
    B -->|Ya| C["Tampil di halaman publik<br/>(/berita, /pengumuman, beranda)"]
    B -->|"Tidak (draft / terjadwal)"| D["Tidak tampil di publik"]
    D -->|"akses langsung /berita/{slug}"| E["HTTP 404"]
```

## 6. Alur CRUD Startup + Produk (Modul Khusus)

```mermaid
sequenceDiagram
    actor E as Editor / Admin
    participant C as StartupController
    participant V as StartupRequest / ProductRequest
    participant D as Database (transaction)
    participant S as Media Disk (public / s3)

    E->>C: POST /admin/startups (data startup + products[])
    C->>V: Validasi server-side
    alt Validasi gagal
        V-->>E: Redirect + error per field + old()
    else Validasi lolos
        C->>D: BEGIN transaction
        C->>S: Simpan logo (bila ada)
        C->>D: insert/update startups (slug unik)
        loop Setiap produk pada repeater Alpine
            C->>S: Simpan gambar produk (bila ada)
            C->>D: insert / update startup_products
        end
        C->>S: Hapus file produk lama yang dihapus dari form
        C->>D: delete startup_products yang tidak dikirim
        C->>D: COMMIT
        C-->>E: Redirect + pesan sukses
    end

    Note over E,S: Hapus startup: logo + gambar produk + produk (cascade) + startup dihapus.
```

## 7. Alur Filter Modul Inkubator (Publik)

```mermaid
flowchart LR
    A["GET /inkubator?q=&kategori=&status=&page="] --> B["StartupController@index"]
    B --> C["Query startups:<br/>cari nama/founder, filter kategori, filter status"]
    C --> D["withCount('products') + paginate(9)->withQueryString()"]
    D --> E["View public.inkubator.index<br/>(kartu startup, chip filter aktif, empty state)"]
    E -->|klik kartu| F["GET /inkubator/{slug}"]
    F --> G["Profil startup + daftar produk (harga Rupiah) + 3 startup lain"]
```

---

Semua diagram di atas konsisten dengan `docs/PRD.md` dan menjadi acuan implementasi di `app/`, `routes/`, dan `database/`.
