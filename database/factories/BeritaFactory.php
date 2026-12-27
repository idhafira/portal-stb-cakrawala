<?php

namespace Database\Factories;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Berita>
 */
class BeritaFactory extends Factory
{
    protected $model = Berita::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = ucfirst(rtrim(fake()->sentence(6), '.'));

        return [
            'user_id' => User::factory()->admin(),
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.Str::lower(Str::random(6)),
            'ringkasan' => fake()->text(200),
            'isi' => fake()->paragraphs(3, true),
            'gambar' => null,
            'status' => 'published',
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
        ];
    }

    /**
     * State berita berstatus draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }

    /**
     * State berita terbit dengan tanggal terbit tertentu.
     */
    public function published(?string $publishedAt = null): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => $publishedAt ?? now()->subDay(),
        ]);
    }
}
