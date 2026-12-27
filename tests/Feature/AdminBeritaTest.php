<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBeritaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_membuat_berita_dengan_slug_unik(): void
    {
        Storage::fake(config('filesystems.media_disk'));

        $admin = User::factory()->admin()->create();
        $payload = [
            'judul' => 'Festival Kewirausahaan Mahasiswa',
            'ringkasan' => 'Ringkasan festival kewirausahaan mahasiswa.',
            'isi' => "Paragraf pertama berita.\n\nParagraf kedua berita.",
            'status' => 'published',
            'gambar' => UploadedFile::fake()->image('sampul.jpg', 800, 600),
        ];

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $payload)
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('success');

        $pertama = Berita::where('slug', 'festival-kewirausahaan-mahasiswa')->first();

        $this->assertNotNull($pertama);
        $this->assertSame('published', $pertama->status);
        $this->assertNotNull($pertama->published_at);
        $this->assertSame($admin->id, $pertama->user_id);
        $this->assertNotNull($pertama->gambar);
        Storage::disk(config('filesystems.media_disk'))->assertExists($pertama->gambar);

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), array_merge($payload, [
                'gambar' => UploadedFile::fake()->image('sampul-kedua.jpg', 800, 600),
            ]))
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('beritas', [
            'judul' => 'Festival Kewirausahaan Mahasiswa',
            'slug' => 'festival-kewirausahaan-mahasiswa-2',
        ]);
        $this->assertSame(2, Berita::count());

        $kedua = Berita::where('slug', 'festival-kewirausahaan-mahasiswa-2')->first();
        Storage::disk(config('filesystems.media_disk'))->assertExists($kedua->gambar);
    }

    public function test_validasi_server_menolak_input_tidak_valid(): void
    {
        Storage::fake(config('filesystems.media_disk'));

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [])
            ->assertRedirect(route('admin.berita.create'))
            ->assertSessionHasErrors(['judul', 'isi', 'status']);

        $this->assertSame(0, Berita::count());

        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                'judul' => 'Judul Valid Dengan File Salah',
                'isi' => 'Isi berita yang valid.',
                'status' => 'draft',
                'gambar' => UploadedFile::fake()->create('dokumen.txt', 10, 'text/plain'),
            ])
            ->assertRedirect(route('admin.berita.create'))
            ->assertSessionHasErrors('gambar');

        $this->assertSame(0, Berita::count());
    }
}
