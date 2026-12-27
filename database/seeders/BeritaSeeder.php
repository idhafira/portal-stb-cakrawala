<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    /**
     * Seed enam berita kampus berstatus published.
     */
    public function run(): void
    {
        $adminId = User::where('email', env('ADMIN_EMAIL', 'admin@stbcakrawala.test'))->value('id');

        $beritas = [
            [
                'judul' => 'STB Cakrawala Resmikan Ruang Inkubator Baru',
                'slug' => 'stb-cakrawala-resmikan-ruang-inkubator-baru',
                'ringkasan' => 'Ruang inkubator anyar di lantai dua kampus resmi beroperasi untuk mendukung tim startup mahasiswa lintas program studi.',
                'published_at' => '2026-12-20 09:00:00',
                'isi' => "Sekolah Tinggi Bisnis Cakrawala resmi mengoperasikan Ruang Inkubator baru di lantai dua Gedung Kewirausahaan. Peresmian ditandai dengan peninjauan fasilitas bersama pimpinan kampus dan para mentor startup mahasiswa.\n\nRuang inkubator dilengkapi area kerja kolaboratif, ruang rapat untuk sesi pitching, serta akses jaringan internet bagi tim yang lolos seleksi program inkubasi. Mahasiswa dapat menggunakan fasilitas ini selama masa pembinaan berlangsung.\n\nDirektur STB Cakrawala, Dr. Ratna Prameswari, M.M., menyampaikan bahwa ruang tersebut menjadi rumah bersama bagi mahasiswa yang ingin mengubah ide menjadi bisnis nyata. Ia berharap lebih banyak tim memanfaatkan pendampingan mentor dan jaringan mitra kampus.\n\nPada tahap awal, Ruang Inkubator akan digunakan oleh tiga batch startup aktif dan menjadi lokasi pertemuan mingguan antara founder dengan mentor.",
            ],
            [
                'judul' => 'Mahasiswa Bisnis Digital Raih Juara Kompetisi Nasional',
                'slug' => 'mahasiswa-bisnis-digital-raih-juara-kompetisi-nasional',
                'ringkasan' => 'Tim mahasiswa STB Cakrawala meraih penghargaan dalam kompetisi rencana bisnis tingkat nasional di Jakarta.',
                'published_at' => '2026-12-14 10:30:00',
                'isi' => "Tim mahasiswa S1 Bisnis Digital STB Cakrawala berhasil meraih juara kedua pada kompetisi rencana bisnis tingkat nasional yang digelar di Jakarta. Tim membawakan gagasan platform pembukuan sederhana untuk pelaku UMKM.\n\nDalam presentasi akhir, tim memaparkan riset pasar, model pendapatan, dan strategi akuisisi pengguna yang telah diuji bersama pelaku usaha di Bandung. Dewan juri menilai solusi tersebut relevan dengan kebutuhan digitalisasi UMKM.\n\nKetua tim, Nadia Salsabila, mengaku persiapan dilakukan selama dua bulan melalui bimbingan dosen dan mentor Inkubator Bisnis. Ia berharap gagasan tersebut dapat dilanjutkan menjadi produk yang benar-benar dipakai pelaku usaha.\n\nCapaian ini menjadi motivasi bagi mahasiswa lain untuk aktif mengikuti kompetisi dan memanfaatkan program inkubasi kampus.",
            ],
            [
                'judul' => 'Seminar Kewirausahaan Hadirkan 5 Pendiri Startup',
                'slug' => 'seminar-kewirausahaan-hadirkan-5-pendiri-startup',
                'ringkasan' => 'Lima pendiri startup berbagi pengalaman membangun bisnis dari nol dalam seminar kewirausahaan di kampus.',
                'published_at' => '2026-12-05 13:00:00',
                'isi' => "Program Studi Manajemen bersama Inkubator Bisnis menyelenggarakan seminar kewirausahaan bertajuk Membangun Bisnis Pertama. Kegiatan ini menghadirkan lima pendiri startup yang bergerak di bidang kuliner, teknologi, fesyen, jasa, dan kreatif.\n\nPara pembicara berbagi pengalaman tentang mencari masalah yang layak diselesaikan, menguji ide kepada calon pelanggan, hingga mengelola keuangan awal usaha. Peserta diberi kesempatan bertanya langsung dan melakukan konsultasi singkat atas gagasan bisnis masing-masing.\n\nAcara dihadiri lebih dari dua ratus mahasiswa dari berbagai program studi. Selain sesi diskusi, peserta juga dapat mencoba produk dari startup binaan inkubator di stan pameran.\n\nSeminar ini merupakan bagian dari rangkaian pembekalan calon peserta inkubasi batch berikutnya.",
            ],
            [
                'judul' => 'Program Mentoring Bisnis Batch 7 Resmi Dibuka',
                'slug' => 'program-mentoring-bisnis-batch-7-resmi-dibuka',
                'ringkasan' => 'Pendaftaran peserta mentoring bisnis batch 7 dibuka bagi mahasiswa aktif yang memiliki tim dan gagasan usaha.',
                'published_at' => '2026-11-22 08:00:00',
                'isi' => "Inkubator Bisnis Mahasiswa STB Cakrawala membuka pendaftaran Program Mentoring Bisnis Batch 7. Program ini diperuntukkan bagi mahasiswa aktif yang sudah memiliki gagasan usaha dan tim inti minimal dua orang.\n\nSelama enam belas pekan, peserta akan mendapatkan pendampingan mentor, klinik keuangan, sesi validasi pasar, dan dukungan pengembangan produk. Setiap tim juga wajib mengikuti evaluasi berkala di hadapan panel mentor.\n\nPendaftaran dapat dilakukan melalui koordinator inkubator di kampus, dan seleksi tahap awal akan menilai kejelasan masalah, solusi, serta kesiapan tim. Jumlah tim yang diterima terbatas agar pendampingan tetap intensif.\n\nInformasi lengkap mengenai jadwal dan persyaratan dapat ditanyakan langsung ke Inkubator Bisnis STB Cakrawala.",
            ],
            [
                'judul' => 'Kerja Sama dengan 10 UMKM Bandung',
                'slug' => 'kerja-sama-dengan-10-umkm-bandung',
                'ringkasan' => 'STB Cakrawala menandatangani nota kesepahaman dengan sepuluh UMKM Bandung untuk proyek mahasiswa dan penempatan magang.',
                'published_at' => '2026-11-10 09:15:00',
                'isi' => "STB Cakrawala menandatangani nota kesepahaman dengan sepuluh pelaku UMKM di Kota Bandung sebagai mitra pembelajaran mahasiswa. Kerja sama ini mencakup proyek konsultasi bisnis, riset pasar, hingga penempatan magang.\n\nMahasiswa akan bekerja dalam tim untuk membantu mitra menyusun strategi pemasaran digital, menata pembukuan, dan merancang kemasan produk. Setiap proyek diawasi dosen pembimbing dan pelaku usaha sebagai mitra.\n\nSelain memberi pengalaman langsung bagi mahasiswa, program ini diharapkan membantu UMKM meningkatkan daya saing di pasar digital. Sejumlah mitra juga berkomitmen membuka kesempatan rekrutmen bagi lulusan terbaik.\n\nKolaborasi akan dievaluasi setiap semester untuk memperluas jangkauan kemitraan ke wilayah lain di Jawa Barat.",
            ],
            [
                'judul' => 'Pameran Produk Mahasiswa Semester Ganjil',
                'slug' => 'pameran-produk-mahasiswa-semester-ganjil',
                'ringkasan' => 'Puluhan produk karya mahasiswa dan startup binaan dipamerkan dalam kegiatan akhir semester di pelataran kampus.',
                'published_at' => '2026-10-28 11:00:00',
                'isi' => "Pelataran kampus STB Cakrawala menjadi tempat pameran produk mahasiswa pada kegiatan akhir semester ganjil. Acara ini menampilkan produk kuliner, fesyen kreatif, aplikasi digital, dan jasa konsultasi yang dikembangkan mahasiswa.\n\nStan pameran dikelola langsung oleh pemilik usaha. Pengunjung dapat mencoba produk, berdiskusi dengan tim pengembang, dan memberikan masukan atas kemasan maupun harga jual.\n\nBeberapa startup binaan inkubator seperti Kopi Loka dan Tenun Aria turut membuka stan serta mencatat transaksi penjualan. Kegiatan ini sekaligus menjadi ajang latihan bagi mahasiswa dalam berkomunikasi dengan pelanggan.\n\nPameran ditutup dengan penilaian produk terfavorit pilihan pengunjung dan apresiasi dari pihak kampus.",
            ],
        ];

        foreach ($beritas as $berita) {
            Berita::updateOrCreate(
                ['slug' => $berita['slug']],
                [
                    'user_id' => $adminId,
                    'judul' => $berita['judul'],
                    'ringkasan' => $berita['ringkasan'],
                    'isi' => $berita['isi'],
                    'gambar' => null,
                    'status' => 'published',
                    'published_at' => $berita['published_at'],
                ],
            );
        }
    }
}
