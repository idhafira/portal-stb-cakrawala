<?php

namespace Database\Factories;

use App\Models\Fasilitas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Fasilitas>
 */
class FasilitasFactory extends Factory
{
    protected $model = Fasilitas::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = fake()->randomElement([
            'Ruang Diskusi',
            'Laboratorium Komputer',
            'Studio Kreatif',
            'Ruang Kolaborasi',
            'Galeri Produk',
            'Perpustakaan',
        ]).' '.fake()->randomNumber(2, true);

        return [
            'nama' => $nama,
            'deskripsi' => fake()->paragraphs(2, true),
            'gambar' => null,
        ];
    }
}
