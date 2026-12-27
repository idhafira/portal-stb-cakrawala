<?php

namespace Database\Factories;

use App\Models\ProgramStudi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgramStudi>
 */
class ProgramStudiFactory extends Factory
{
    protected $model = ProgramStudi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $topik = fake()->randomElement([
            'Manajemen',
            'Akuntansi',
            'Bisnis Digital',
            'Kewirausahaan',
            'Pemasaran Digital',
        ]);

        return [
            'nama' => 'S1 '.$topik,
            'jenjang' => 'S1',
            'gelar' => 'Sarjana '.$topik,
            'deskripsi' => fake()->paragraphs(2, true),
            'akreditasi' => 'Baik Sekali',
            'gambar' => null,
        ];
    }
}
