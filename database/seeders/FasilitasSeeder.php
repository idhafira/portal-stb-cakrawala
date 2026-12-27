<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    /**
     * Seed empat fasilitas kampus STB Cakrawala.
     */
    public function run(): void
    {
        $fasilitas = [
            [
                'nama' => 'Laboratorium Bisnis Digital',
                'deskripsi' => 'Laboratorium Bisnis Digital menyediakan komputer, perangkat lunak analisis data, dan ruang simulasi bisnis untuk praktikum mahasiswa. Fasilitas ini dipakai untuk kelas pemasaran digital, pengembangan produk, dan riset pasar.',
                'gambar' => null,
            ],
            [
                'nama' => 'Ruang Inkubator',
                'deskripsi' => 'Ruang Inkubator menjadi markas mahasiswa yang sedang membangun startup di bawah pendampingan mentor. Tersedia ruang kerja kolaboratif, ruang rapat, dan akses jaringan internet selama jam operasional kampus.',
                'gambar' => null,
            ],
            [
                'nama' => 'Perpustakaan Bisnis',
                'deskripsi' => 'Perpustakaan Bisnis mengoleksi buku manajemen, akuntansi, kewirausahaan, dan literatur bisnis digital dalam bentuk cetak maupun digital. Mahasiswa dapat memanfaatkan ruang baca yang tenang dan akses katalog daring.',
                'gambar' => null,
            ],
            [
                'nama' => 'Co-working Space',
                'deskripsi' => 'Co-working Space disediakan untuk kerja kelompok, diskusi lintas program studi, dan pertemuan dengan mitra industri. Ruang ini dirancang nyaman dengan meja bersama, colokan listrik, dan area presentasi kecil.',
                'gambar' => null,
            ],
        ];

        foreach ($fasilitas as $item) {
            Fasilitas::updateOrCreate(
                ['nama' => $item['nama']],
                $item,
            );
        }
    }
}
