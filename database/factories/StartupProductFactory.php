<?php

namespace Database\Factories;

use App\Models\Startup;
use App\Models\StartupProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StartupProduct>
 */
class StartupProductFactory extends Factory
{
    protected $model = StartupProduct::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'startup_id' => Startup::factory(),
            'nama' => ucwords(fake()->words(3, true)),
            'deskripsi' => fake()->sentences(2, true),
            'harga' => fake()->randomElement([15000, 25000, 45000, 65000, 99000, 150000]),
            'gambar' => null,
        ];
    }
}
