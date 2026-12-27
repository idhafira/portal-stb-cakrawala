<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use App\Models\Startup;
use Illuminate\Database\Seeder;

class StartupSeeder extends Seeder
{
    /**
     * Seed enam startup binaan Inkubator Bisnis beserta produknya.
     */
    public function run(): void
    {
        $prodiIds = ProgramStudi::pluck('id', 'nama');

        $startups = [
            [
                'nama' => 'Kopi Loka',
                'slug' => 'kopi-loka',
                'founder' => 'Raka Pratama',
                'kategori' => 'Kuliner',
                'status' => 'aktif',
                'tahun_berdiri' => 2024,
                'program_studi' => 'S1 Manajemen',
                'deskripsi' => "Kopi Loka menghadirkan biji kopi Nusantara pilihan yang disangrai dalam jumlah kecil untuk menjaga kesegaran rasa. Produknya dikemas praktis untuk seduh manual di rumah maupun di kantor.\n\nSelain biji kopi, Kopi Loka mengembangkan cold brew siap minum dan paket hadiah berisi ragam kopi daerah. Startup ini rutin membuka sesi seduh bersama komunitas pecinta kopi di Bandung.",
                'website' => 'https://kopiloka.id',
                'instagram' => 'https://www.instagram.com/kopiloka',
                'kontak_email' => 'halo@kopiloka.id',
                'is_featured' => true,
                'products' => [
                    [
                        'nama' => 'Kopi Arabika Gayo 200g',
                        'deskripsi' => 'Biji kopi arabika Gayo sangrai sedang dengan aroma rempah dan cokelat, dikemas dalam kantong katup 200 gram.',
                        'harga' => 65000,
                    ],
                    [
                        'nama' => 'Cold Brew Botol 250ml',
                        'deskripsi' => 'Kopi seduh dingin selama dua belas jam dalam botol kaca 250 ml, disajikan tanpa gula.',
                        'harga' => 25000,
                    ],
                    [
                        'nama' => 'Paket Kopi Nusantara',
                        'deskripsi' => 'Paket berisi tiga varietas biji kopi dari Aceh, Flores, dan Toraja dalam kemasan 100 gram.',
                        'harga' => 120000,
                    ],
                ],
            ],
            [
                'nama' => 'EduPintar',
                'slug' => 'edupintar',
                'founder' => 'Nadia Salsabila',
                'kategori' => 'Teknologi',
                'status' => 'inkubasi',
                'tahun_berdiri' => 2025,
                'program_studi' => 'S1 Bisnis Digital',
                'deskripsi' => "EduPintar adalah platform bimbingan belajar berbasis langganan yang menghubungkan siswa sekolah dengan tutor mahasiswa terpilih. Materi latihan disusun sesuai kurikulum dan dapat diakses kapan saja.\n\nFitur pendampingan mencakup latihan mandiri, rekaman sesi belajar, dan laporan kemajuan untuk orang tua. EduPintar sedang menjalankan program inkubasi untuk memperluas jangkauan ke sekolah di Bandung.",
                'website' => 'https://edupintar.id',
                'instagram' => 'https://www.instagram.com/edupintar.id',
                'kontak_email' => 'halo@edupintar.id',
                'is_featured' => true,
                'products' => [
                    [
                        'nama' => 'Langganan Bimbingan Sekolah',
                        'deskripsi' => 'Paket bimbingan belajar daring selama satu bulan untuk tingkat SMP dan SMA, mencakup empat sesi tatap muka virtual.',
                        'harga' => 99000,
                    ],
                    [
                        'nama' => 'Modul Latihan Mandiri',
                        'deskripsi' => 'Kumpulan soal latihan beserta pembahasan untuk persiapan ulangan dan ujian sekolah, tersedia dalam format digital.',
                        'harga' => 45000,
                    ],
                ],
            ],
            [
                'nama' => 'Tenun Aria',
                'slug' => 'tenun-aria',
                'founder' => 'Bima Arya',
                'kategori' => 'Kreatif',
                'status' => 'lulus',
                'tahun_berdiri' => 2022,
                'program_studi' => 'S1 Manajemen',
                'deskripsi' => "Tenun Aria mengolah kain tenun tradisional dari pengrajin lokal menjadi selendang dan tas dengan desain kontemporer. Setiap potong produk dikerjakan bersama kelompok penenun di Garut dengan pewarna alami.\n\nSejak lulus dari program inkubasi, Tenun Aria terus memperluas pasar melalui pameran dan penjualan daring. Startup ini juga membuka kelas singkat pengenalan menenun bagi mahasiswa.",
                'website' => 'https://tenunaria.id',
                'instagram' => 'https://www.instagram.com/tenunaria',
                'kontak_email' => 'halo@tenunaria.id',
                'is_featured' => true,
                'products' => [
                    [
                        'nama' => 'Selendang Tenun Aria',
                        'deskripsi' => 'Selendang tenun tangan berbahan katun pewarna alami dengan motif khas pesisir selatan, ukuran 180 x 50 cm.',
                        'harga' => 185000,
                    ],
                    [
                        'nama' => 'Tas Tenun Aria',
                        'deskripsi' => 'Tas selempang berbahan kain tenun lapis katun dengan tali kulit sintetis dan ritsleting depan.',
                        'harga' => 150000,
                    ],
                ],
            ],
            [
                'nama' => 'HijauKita',
                'slug' => 'hijau-kita',
                'founder' => 'Salsabila Putri',
                'kategori' => 'Jasa',
                'status' => 'aktif',
                'tahun_berdiri' => 2024,
                'program_studi' => 'S1 Akuntansi',
                'deskripsi' => "HijauKita menyediakan layanan konsultasi pengelolaan sampah organik untuk rumah tangga, kafe, dan kantor kecil. Layanan mencakup pendampingan pemilahan, penyediaan komposter, dan pelaporan pengurangan sampah.\n\nSelain layanan jasa, HijauKita menjual paket kompos rumah tangga hasil olahan sampah organik mitra binaan. Model usaha ini membantu pelanggan menekan biaya pengangkutan sampah sekaligus menghasilkan pupuk yang bermanfaat.",
                'website' => 'https://hijaukita.id',
                'instagram' => 'https://www.instagram.com/hijaukita.id',
                'kontak_email' => 'halo@hijaukita.id',
                'is_featured' => false,
                'products' => [
                    [
                        'nama' => 'Paket Konsultasi Pengelolaan Sampah',
                        'deskripsi' => 'Pendampingan selama satu bulan untuk merancang alur pemilahan dan pengomposan di rumah tangga atau usaha kecil.',
                        'harga' => 300000,
                    ],
                    [
                        'nama' => 'Paket Kompos Rumah Tangga',
                        'deskripsi' => 'Kompos organik siap pakai sebanyak lima kilogram hasil olahan sampah dapur mitra binaan HijauKita.',
                        'harga' => 75000,
                    ],
                ],
            ],
            [
                'nama' => 'FinTrack',
                'slug' => 'fintrack',
                'founder' => 'Dimas Prasetyo',
                'kategori' => 'Teknologi',
                'status' => 'inkubasi',
                'tahun_berdiri' => 2025,
                'program_studi' => 'S1 Akuntansi',
                'deskripsi' => "FinTrack adalah aplikasi pencatatan keuangan sederhana yang dirancang untuk warung dan usaha keluarga. Pengguna dapat mencatat pemasukan, pengeluaran, serta melihat ringkasan laba dalam tampilan yang mudah dipahami.\n\nTim FinTrack sedang mengembangkan fitur ekspor laporan keuangan untuk membantu pemilik usaha menyiapkan berkas pengajuan kredit. Produk ini berada dalam tahap inkubasi bersama mentor keuangan dan teknologi.",
                'website' => 'https://fintrack.id',
                'instagram' => 'https://www.instagram.com/fintrack.id',
                'kontak_email' => 'halo@fintrack.id',
                'is_featured' => false,
                'products' => [
                    [
                        'nama' => 'Langganan Aplikasi FinTrack',
                        'deskripsi' => 'Akses aplikasi pencatatan keuangan selama satu bulan untuk satu usaha, termasuk ringkasan laporan bulanan.',
                        'harga' => 39000,
                    ],
                ],
            ],
            [
                'nama' => 'Dapur Bunda',
                'slug' => 'dapur-bunda',
                'founder' => 'Intan Maharani',
                'kategori' => 'Kuliner',
                'status' => 'aktif',
                'tahun_berdiri' => 2023,
                'program_studi' => 'S1 Manajemen',
                'deskripsi' => "Dapur Bunda memproduksi sambal dan bumbu instan rumahan dengan resep keluarga yang diolah tanpa bahan pengawet. Produk dikemas higienis dan dipasarkan melalui toko daring serta titipan di koperasi kampus.\n\nDapur Bunda mempekerjakan ibu-ibu di sekitar lingkungan produksi sebagai tenaga pengolah. Startup ini aktif mengikuti bazar kuliner untuk memperkenalkan varian rasa baru kepada konsumen.",
                'website' => 'https://dapurbunda.id',
                'instagram' => 'https://www.instagram.com/dapurbunda',
                'kontak_email' => 'halo@dapurbunda.id',
                'is_featured' => false,
                'products' => [
                    [
                        'nama' => 'Sambal Bunda Botol 180g',
                        'deskripsi' => 'Sambal bawang pedas sedang dalam botol kaca 180 gram, dibuat dari cabai segar dan bawang goreng.',
                        'harga' => 32000,
                    ],
                    [
                        'nama' => 'Bumbu Instan Bunda',
                        'deskripsi' => 'Bumbu dasar serbaguna untuk tumisan dan sup dalam kemasan sachet 100 gram.',
                        'harga' => 18000,
                    ],
                ],
            ],
        ];

        foreach ($startups as $data) {
            $products = $data['products'];
            $programStudi = $data['program_studi'];
            unset($data['products'], $data['program_studi']);

            $startup = Startup::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    ...$data,
                    'program_studi_id' => $prodiIds[$programStudi] ?? null,
                ],
            );

            $startup->products()->delete();

            foreach ($products as $product) {
                $startup->products()->create([
                    'nama' => $product['nama'],
                    'deskripsi' => $product['deskripsi'],
                    'harga' => $product['harga'],
                    'gambar' => null,
                ]);
            }
        }
    }
}
