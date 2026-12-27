<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database portal STB Cakrawala.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProdiSeeder::class,
            FasilitasSeeder::class,
            BeritaSeeder::class,
            PengumumanSeeder::class,
            StartupSeeder::class,
        ]);
    }
}
