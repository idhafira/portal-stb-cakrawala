<?php

namespace Database\Factories;

use App\Models\ProgramStudi;
use App\Models\Startup;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Startup>
 */
class StartupFactory extends Factory
{
    protected $model = Startup::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = ucwords(fake()->words(2, true));

        return [
            'program_studi_id' => ProgramStudi::factory(),
            'nama' => $nama,
            'slug' => Str::slug($nama).'-'.Str::lower(Str::random(6)),
            'founder' => fake()->name(),
            'kategori' => fake()->randomElement(Startup::KATEGORI),
            'status' => fake()->randomElement(array_keys(Startup::STATUSES)),
            'tahun_berdiri' => fake()->numberBetween(2019, 2026),
            'deskripsi' => fake()->paragraphs(2, true),
            'logo' => null,
            'website' => null,
            'instagram' => null,
            'kontak_email' => fake()->safeEmail(),
            'is_featured' => false,
        ];
    }

    /**
     * State startup unggulan (tampil di beranda).
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    /**
     * State startup dengan status tertentu.
     */
    public function status(string $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
        ]);
    }
}
