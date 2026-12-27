<?php

namespace Tests\Feature;

use App\Models\ProgramStudi;
use App\Models\Startup;
use App\Models\StartupProduct;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminStartupTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_bisa_kelola_startup_dengan_produk_dan_hapus_cascade(): void
    {
        Storage::fake(config('filesystems.media_disk'));

        $editor = User::factory()->editor()->create();
        $prodi = ProgramStudi::factory()->create(['nama' => 'S1 Bisnis Digital']);

        $payload = [
            'nama' => 'Startup Uji Coba',
            'founder' => 'Founder Uji Coba',
            'program_studi_id' => $prodi->id,
            'kategori' => 'Teknologi',
            'status' => 'inkubasi',
            'tahun_berdiri' => 2025,
            'deskripsi' => 'Deskripsi startup uji coba yang lengkap.',
            'website' => 'https://startupuji.id',
            'instagram' => 'https://www.instagram.com/startupuji',
            'kontak_email' => 'halo@startupuji.id',
            'is_featured' => '1',
            'logo' => UploadedFile::fake()->image('logo.png', 400, 400),
            'products' => [
                [
                    'nama' => 'Produk Pertama',
                    'deskripsi' => 'Deskripsi produk pertama.',
                    'harga' => '45000',
                    'gambar' => UploadedFile::fake()->image('produk1.jpg', 600, 450),
                ],
                [
                    'nama' => 'Produk Kedua',
                    'deskripsi' => 'Deskripsi produk kedua.',
                    'harga' => '',
                ],
            ],
        ];

        $this->actingAs($editor)
            ->post(route('admin.startups.store'), $payload)
            ->assertRedirect(route('admin.startups.index'))
            ->assertSessionHas('success');

        $startup = Startup::where('slug', 'startup-uji-coba')->firstOrFail();

        $this->assertTrue($startup->is_featured);
        $this->assertSame($prodi->id, $startup->program_studi_id);
        $this->assertNotNull($startup->logo);
        Storage::disk(config('filesystems.media_disk'))->assertExists($startup->logo);

        $this->assertSame(2, $startup->products()->count());
        $this->assertDatabaseHas('startup_products', [
            'startup_id' => $startup->id,
            'nama' => 'Produk Pertama',
            'harga' => 45000,
        ]);

        $produkKedua = $startup->products()->where('nama', 'Produk Kedua')->firstOrFail();
        $this->assertNull($produkKedua->harga);

        $produkPertama = $startup->products()->where('nama', 'Produk Pertama')->firstOrFail();
        $this->assertNotNull($produkPertama->gambar);
        Storage::disk(config('filesystems.media_disk'))->assertExists($produkPertama->gambar);

        // Update: ubah produk pertama, tambah produk ketiga, produk kedua tidak dikirim (dihapus).
        $this->actingAs($editor)
            ->put(route('admin.startups.update', $startup), [
                'nama' => 'Startup Uji Coba',
                'founder' => 'Founder Uji Coba',
                'program_studi_id' => $prodi->id,
                'kategori' => 'Teknologi',
                'status' => 'aktif',
                'tahun_berdiri' => 2025,
                'deskripsi' => 'Deskripsi startup uji coba yang telah diperbarui.',
                'is_featured' => '1',
                'products' => [
                    [
                        'id' => $produkPertama->id,
                        'nama' => 'Produk Pertama Diperbarui',
                        'deskripsi' => 'Deskripsi produk pertama yang baru.',
                        'harga' => '55000',
                    ],
                    [
                        'nama' => 'Produk Ketiga Baru',
                        'deskripsi' => 'Deskripsi produk ketiga.',
                        'harga' => '75000',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.startups.index'))
            ->assertSessionHas('success');

        $startup->refresh();

        $this->assertSame('aktif', $startup->status);
        $this->assertSame(2, $startup->products()->count());

        $this->assertDatabaseHas('startup_products', [
            'id' => $produkPertama->id,
            'nama' => 'Produk Pertama Diperbarui',
            'harga' => 55000,
        ]);
        $this->assertDatabaseHas('startup_products', [
            'startup_id' => $startup->id,
            'nama' => 'Produk Ketiga Baru',
            'harga' => 75000,
        ]);
        $this->assertDatabaseMissing('startup_products', [
            'id' => $produkKedua->id,
        ]);

        // Hapus startup: startup dan seluruh produknya hilang dari database.
        $startupId = $startup->id;

        $this->actingAs($editor)
            ->delete(route('admin.startups.destroy', $startup))
            ->assertRedirect(route('admin.startups.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('startups', ['id' => $startupId]);
        $this->assertSame(0, StartupProduct::where('startup_id', $startupId)->count());
    }
}
