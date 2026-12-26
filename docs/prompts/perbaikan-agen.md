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
| 1 | | | | | | lihat di bawah | `php artisan test` lulus / screenshot |
| 2 | | | | | | | |
| 3 | | | | | | | |

### Detail Prompt #1

```text
<tempel prompt lengkap yang dikirim ke agen di sini>
```

**Ringkasan jawaban agen:**

-

**Hasil setelah diperbaiki:**

-
