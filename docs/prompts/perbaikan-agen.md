# Template Prompt Perbaikan Agen

File ini dipakai untuk mencatat error yang muncul saat pengerjaan dan prompt yang dipakai untuk memperbaikinya. Ini bukti penting untuk nilai **Demo dan tanya jawab (10%)**: Anda harus bisa menjelaskan kesalahan agen dan cara memperbaikinya.

## Cara Pakai

1. Saat muncul error, **jangan langsung menyuruh agen “perbaiki semuanya”**.
2. Salin template di bawah, isi bagian yang belum ada, lalu kirim ke agen.
3. Simpan prompt dan ringkasan hasilnya di tabel log.
4. Setelah agen selesai, verifikasi sendiri dengan `php artisan test` dan buka halamannya di browser.

---

## Template Prompt Debugging

```text
Konteks proyek:
- Portal STB Cakrawala, Laravel 13, Blade, Tailwind, Alpine.js.
- File terkait: <daftar file, mis. app/Http/Controllers/Admin/StartupController.php>
- Fitur yang sedang dikerjakan: <mis. CRUD startup + produk>

Gejala / error:
<tempel pesan error lengkap atau jelaskan perilaku yang salah>

Langkah reproduksi:
1. <mis. login sebagai editor>
2. <mis. buka /admin/startups/create>
3. <mis. isi form lalu klik Simpan>

Yang sudah saya coba:
- <perintah/eksperimen sebelumnya dan hasilnya>

Tolong:
1. Temukan akar masalahnya, bukan hanya gejalanya.
2. Jelaskan singkat penyebabnya dalam bahasa Indonesia.
3. Perbaiki dengan perubahan sekecil mungkin; jangan mengubah file yang tidak terkait.
4. Jangan menghapus atau melemahkan test yang gagal.
5. Jalankan `php artisan test` lalu laporkan hasilnya.
```

---

## Template Prompt Review Sebelum Demo

```text
Tinjau implementasi fitur <nama fitur> di repositori ini terhadap AGENTS.md dan docs/prompts/backend.md.
Periksa:
- validasi server dan otorisasi role,
- slug unik,
- paginasi dan filter,
- penghapusan file di media disk,
- ketahanan di PostgreSQL/Supabase (tanpa fitur khusus MySQL),
- kelengkapan feature test.
Jangan mengubah kode dulu. Laporkan temuan diurutkan dari yang paling berisiko, beserta file dan nomor barisnya.
```

---

## Log Perbaikan

Salin baris tabel untuk setiap perbaikan. Jangan mengisi dengan kejadian fiktif; isi hanya yang benar-benar terjadi.

| No | Tanggal | Tugas | Gejala / pesan error | Akar masalah | Perbaikan yang dilakukan | Prompt yang dipakai | Verifikasi |
|---:|---|---|---|---|---|---|---|
| 1 | 2026-12-27 | Tugas 9 | `php artisan migrate:fresh --seed` gagal: `Base table or view not found: 1146 Table 'stb-cakrawala.pengumumen' doesn't exist` | Eloquent mempluralisasi nama model `Pengumuman` menjadi `pengumumen`, bukan nama tabel migrasi `pengumumans` | Menambahkan `protected $table` eksplisit (`pengumumans`, `beritas`, `program_studis`, `startups`, `startup_products`) pada model terkait | Lihat Detail #1 | `migrate:fresh --seed` berhasil (6 startup, 12 produk) dan `php artisan test` lulus 12 test |
| 2 | 2026-12-27 | Tugas 9 | Test homepage gagal: `Call to undefined method Database\Factories\PengumumanFactory::published()` | Factory `Pengumuman` hanya punya state `draft()`, belum punya state `published()` | Menambahkan state `published()` pada `PengumumanFactory` | Lihat Detail #2 | `php artisan test` lulus 12 test (98 assertion) |
| 3 | 2026-12-27 | Tugas 9 | Label Instagram di detail startup berisiko tampil `@https://www.instagram.com/...` karena data URL dari form admin | View lama menempelkan `@` langsung ke nilai URL | Menurunkan handle dari path URL Instagram (`parse_url`) di `public/inkubator/show.blade.php`, tautan tetap URL lengkap; validasi tetap `url` di server | Lihat Detail #3 | Test `PortalPublikTest` memverifikasi teks `@kopiloka` tampil dan `@https://...` tidak tampil |

### Detail Prompt #1

```text
Seeder gagal saat dijalankan: SQLSTATE[42S02]: Base table or view not found: 1146 Table 'stb-cakrawala.pengumumen' doesn't exist (SQL: select * from `pengumumen` where `slug` = ... limit 1).
Temukan akar masalahnya, perbaiki dengan perubahan sekecil mungkin, lalu jalankan ulang `php artisan migrate:fresh --seed` (kredensial lewat environment variable) dan `php artisan test`.
```

**Ringkasan jawaban agen:**

- Nama model `Pengumuman` dipluralisasi Eloquent menjadi `pengumumen`, sedangkan tabel migrasi bernama `pengumumans`.
- Menambahkan `protected $table` eksplisit pada model `Pengumuman`, `Berita`, `ProgramStudi`, `Startup`, dan `StartupProduct` agar tidak bergantung pada pluralisasi otomatis.

**Hasil setelah diperbaiki:**

- `php artisan migrate:fresh --seed` selesai tanpa error; database berisi 2 users, 6 berita, 4 pengumuman, 3 prodi, 4 fasilitas, 6 startup, 12 produk.

### Detail Prompt #2

```text
Test `test_homepage_menampilkan_konten_publik_dan_startup_unggulan` gagal: Call to undefined method Database\Factories\PengumumanFactory::published().
Tambahkan state yang memang diperlukan pada factory tanpa melemahkan test, lalu jalankan `php artisan test` dan simpan output ke docs/hasil-test.txt.
```

**Ringkasan jawaban agen:**

- `PengumumanFactory` hanya memiliki state `draft()`; ditambahkan state `published(?string $publishedAt = null)` yang konsisten dengan `BeritaFactory`.

**Hasil setelah diperbaiki:**

- `php artisan test` lulus: 12 test, 98 assertion; output tersimpan di `docs/hasil-test.txt`.

### Detail Prompt #3

```text
Backend kini memvalidasi field instagram sebagai URL lengkap (https://...), sedangkan halaman detail startup menampilkan `@https://...`.
Lakukan perbaikan kecil agar kompatibel: tampilkan handle @username dari URL Instagram dan pertahankan tautan ke URL lengkap. Jangan mengubah UI publik lainnya.
```

**Ringkasan jawaban agen:**

- `resources/views/public/inkubator/show.blade.php` kini mengambil username dari path URL Instagram dan menampilkan `@username`, dengan tautan tetap ke URL asli.
- Data seeder juga memakai URL Instagram lengkap, dan `StartupRequest` tetap mewajibkan `instagram` berupa URL.

**Hasil setelah diperbaiki:**

- `PortalPublikTest` lulus dan memverifikasi `@kopiloka` tampil serta `@https://www.instagram.com/kopiloka` tidak tampil; 62 pemeriksaan browser (1366 px dan 360 px) tanpa overflow horizontal.
