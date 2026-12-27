<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\ProgramStudi;
use App\Models\Pengumuman;
use App\Models\Startup;
use App\Models\StartupProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalPublikTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_menampilkan_konten_publik_dan_startup_unggulan(): void
    {
        $berita = Berita::factory()->published()->create([
            'judul' => 'Judul Berita Unggulan Pengujian',
            'slug' => 'judul-berita-unggulan-pengujian',
        ]);
        $pengumuman = Pengumuman::factory()->published()->create([
            'judul' => 'Pengumuman Penting Pengujian',
        ]);

        $featured = Startup::factory()->featured()->create([
            'nama' => 'Startup Unggulan Pengujian',
        ]);
        StartupProduct::factory()->create([
            'startup_id' => $featured->id,
            'nama' => 'Produk Unggulan Pengujian',
            'harga' => 65000,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($berita->judul);
        $response->assertSee($pengumuman->judul);
        $response->assertSee($featured->nama);
    }

    public function test_detail_berita_published_tampil_dan_draft_404(): void
    {
        $published = Berita::factory()->published()->create([
            'judul' => 'Berita Terbit Untuk Detail',
            'slug' => 'berita-terbit-untuk-detail',
        ]);
        $draft = Berita::factory()->draft()->create([
            'judul' => 'Berita Draft Rahasia',
            'slug' => 'berita-draft-rahasia',
        ]);

        $this->get(route('berita.show', $published))
            ->assertOk()
            ->assertSee('Berita Terbit Untuk Detail');

        $this->get('/berita/'.$draft->slug)->assertNotFound();
        $this->get('/pengumuman/'.Pengumuman::factory()->draft()->create(['slug' => 'pengumuman-draft-rahasia'])->slug)
            ->assertNotFound();
    }

    public function test_publik_bisa_memfilter_startup_dan_melihat_detail_produk(): void
    {
        $prodi = ProgramStudi::factory()->create(['nama' => 'S1 Manajemen']);

        $kuliner = Startup::factory()->create([
            'program_studi_id' => $prodi->id,
            'nama' => 'Kopi Loka',
            'slug' => 'kopi-loka',
            'founder' => 'Raka Pratama',
            'kategori' => 'Kuliner',
            'status' => 'aktif',
            'tahun_berdiri' => 2024,
            'website' => 'https://kopiloka.id',
            'instagram' => 'https://www.instagram.com/kopiloka',
        ]);

        StartupProduct::factory()->create([
            'startup_id' => $kuliner->id,
            'nama' => 'Kopi Arabika Gayo 200g',
            'deskripsi' => 'Biji kopi arabika pilihan.',
            'harga' => 65000,
        ]);

        Startup::factory()->create([
            'nama' => 'EduPintar',
            'slug' => 'edupintar',
            'founder' => 'Nadia Salsabila',
            'kategori' => 'Teknologi',
            'status' => 'inkubasi',
        ]);

        $filter = $this->get(route('inkubator.index', ['kategori' => 'Kuliner']));

        $filter->assertOk();
        $filter->assertSee('Kopi Loka');
        $filter->assertDontSee('EduPintar');

        $detail = $this->get(route('inkubator.show', $kuliner));

        $detail->assertOk();
        $detail->assertSee('Kopi Loka');
        $detail->assertSee('Kopi Arabika Gayo 200g');
        $detail->assertSee('Rp65.000');
        $detail->assertSee('@kopiloka');
        $detail->assertDontSee('@https://www.instagram.com/kopiloka');
    }
}
