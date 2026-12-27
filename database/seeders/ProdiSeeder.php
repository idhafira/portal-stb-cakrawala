<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    /**
     * Seed tiga program studi STB Cakrawala.
     */
    public function run(): void
    {
        $programStudis = [
            [
                'nama' => 'S1 Manajemen',
                'jenjang' => 'S1',
                'gelar' => 'Sarjana Manajemen (S.M.)',
                'akreditasi' => 'Baik Sekali',
                'deskripsi' => 'Program studi S1 Manajemen membekali mahasiswa dengan pemahaman menyeluruh tentang perencanaan, pengorganisasian, dan pengambilan keputusan bisnis. Kurikulumnya memadukan teori manajemen modern dengan studi kasus nyata dari UMKM dan perusahaan di Bandung. Lulusan disiapkan untuk menjadi manajer, konsultan, atau wirausaha yang mampu memimpin tim lintas fungsi.',
                'gambar' => null,
            ],
            [
                'nama' => 'S1 Akuntansi',
                'jenjang' => 'S1',
                'gelar' => 'Sarjana Akuntansi (S.Ak.)',
                'akreditasi' => 'Baik Sekali',
                'deskripsi' => 'Program studi S1 Akuntansi melatih mahasiswa menyusun, menganalisis, dan mengaudit laporan keuangan sesuai standar yang berlaku. Pembelajaran didukung laboratorium praktik akuntansi serta studi kasus perpajakan dan keuangan digital. Lulusan siap berkarier sebagai akuntan, analis keuangan, auditor, maupun pendamping pembukuan startup.',
                'gambar' => null,
            ],
            [
                'nama' => 'S1 Bisnis Digital',
                'jenjang' => 'S1',
                'gelar' => 'Sarjana Bisnis Digital (S.Bns.)',
                'akreditasi' => 'Baik Sekali',
                'deskripsi' => 'Program studi S1 Bisnis Digital mempersiapkan mahasiswa membangun dan mengembangkan bisnis berbasis teknologi. Mahasiswa mempelajari pemasaran digital, analisis data bisnis, desain model bisnis, dan pengelolaan produk digital. Melalui proyek kolaboratif bersama Inkubator Bisnis, lulusan siap meluncurkan startup atau memimpin transformasi digital perusahaan.',
                'gambar' => null,
            ],
        ];

        foreach ($programStudis as $programStudi) {
            ProgramStudi::updateOrCreate(
                ['nama' => $programStudi['nama']],
                $programStudi,
            );
        }
    }
}
