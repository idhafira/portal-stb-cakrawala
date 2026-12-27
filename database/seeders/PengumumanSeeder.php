<?php

namespace Database\Seeders;

use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengumumanSeeder extends Seeder
{
    /**
     * Seed empat pengumuman kampus berstatus published.
     */
    public function run(): void
    {
        $adminId = User::where('email', env('ADMIN_EMAIL', 'admin@stbcakrawala.test'))->value('id');

        $pengumumans = [
            [
                'judul' => 'Jadwal Ujian Akhir Semester Ganjil 2026/2027',
                'slug' => 'jadwal-ujian-akhir-semester-ganjil-2026-2027',
                'ringkasan' => 'Ujian akhir semester ganjil dilaksanakan pada 5–16 Januari 2027. Mahasiswa wajib memeriksa jadwal di portal akademik.',
                'published_at' => '2026-12-22 08:00:00',
                'isi' => "Diberitahukan bahwa Ujian Akhir Semester (UAS) ganjil tahun akademik 2026/2027 akan dilaksanakan pada 5–16 Januari 2027. Jadwal lengkap setiap mata kuliah dapat dilihat pada papan pengumuman akademik dan koordinator kelas.\n\nMahasiswa wajib membawa kartu ujian serta hadir paling lambat sepuluh menit sebelum ujian dimulai. Pelaksanaan ujian mengikuti ketentuan tata tertib akademik yang berlaku.\n\nSegala perubahan jadwal akan diinformasikan melalui kanal resmi kampus. Mahasiswa diimbau memeriksa informasi secara berkala.",
            ],
            [
                'judul' => 'Pendaftaran Mahasiswa Baru Tahun Akademik 2027/2028',
                'slug' => 'pendaftaran-mahasiswa-baru-2027-2028',
                'ringkasan' => 'Pendaftaran gelombang pertama mahasiswa baru STB Cakrawala dibuka mulai 2 Januari 2027.',
                'published_at' => '2026-12-10 09:00:00',
                'isi' => "STB Cakrawala membuka pendaftaran mahasiswa baru tahun akademik 2027/2028 gelombang pertama mulai 2 Januari 2027. Tersedia pilihan program studi S1 Manajemen, S1 Akuntansi, dan S1 Bisnis Digital.\n\nCalon mahasiswa dapat melakukan pendaftaran secara daring melalui laman penerimaan kampus dan melengkapi berkas sesuai ketentuan. Biaya pendaftaran dan rincian beasiswa dapat dibaca pada panduan penerimaan.\n\nPanitia penerimaan mahasiswa baru membuka layanan konsultasi bagi calon mahasiswa yang ingin mengetahui kurikulum dan prospek karier setiap program studi.",
            ],
            [
                'judul' => 'Pembukaan Pendaftaran Inkubator Bisnis Batch 8',
                'slug' => 'pembukaan-pendaftaran-inkubator-bisnis-batch-8',
                'ringkasan' => 'Inkubator Bisnis Mahasiswa membuka pendaftaran batch 8 bagi mahasiswa aktif yang memiliki gagasan usaha.',
                'published_at' => '2026-11-25 10:00:00',
                'isi' => "Inkubator Bisnis Mahasiswa STB Cakrawala membuka pendaftaran peserta batch 8. Program ini terbuka bagi mahasiswa aktif yang sudah memiliki gagasan usaha dan tim inti minimal dua orang.\n\nPeserta terpilih akan mendapatkan pendampingan mentor, akses Ruang Inkubator, serta kesempatan memamerkan produk pada kegiatan kampus. Seleksi dilakukan melalui penilaian proposal dan wawancara singkat.\n\nPendaftaran dibuka hingga 15 Januari 2027. Informasi lebih lanjut dapat diperoleh melalui koordinator Inkubator Bisnis di kampus.",
            ],
            [
                'judul' => 'Libur Akhir Tahun dan Awal Perkuliahan Semester Genap',
                'slug' => 'libur-akhir-tahun-dan-awal-perkuliahan-semester-genap',
                'ringkasan' => 'Kegiatan administratif kampus diliburkan pada 31 Desember 2026–1 Januari 2027. Perkuliahan semester genap dimulai 23 Februari 2027.',
                'published_at' => '2026-11-05 08:30:00',
                'isi' => "Sehubungan dengan pergantian tahun, seluruh layanan administratif kampus diliburkan pada 31 Desember 2026 hingga 1 Januari 2027. Layanan perkuliahan kembali beroperasi pada 2 Januari 2027.\n\nPerkuliahan semester genap tahun akademik 2026/2027 dimulai pada 23 Februari 2027, sementara pengisian KRS dijadwalkan pada 15–20 Februari 2027. Mahasiswa diharapkan menyelesaikan pengisian KRS secara tepat waktu.\n\nKegiatan akademik seperti ujian susulan dan bimbingan proposal mengikuti jadwal terpisah yang ditetapkan masing-masing program studi.",
            ],
        ];

        foreach ($pengumumans as $pengumuman) {
            Pengumuman::updateOrCreate(
                ['slug' => $pengumuman['slug']],
                [
                    'user_id' => $adminId,
                    'judul' => $pengumuman['judul'],
                    'ringkasan' => $pengumuman['ringkasan'],
                    'isi' => $pengumuman['isi'],
                    'lampiran' => null,
                    'status' => 'published',
                    'published_at' => $pengumuman['published_at'],
                ],
            );
        }
    }
}
