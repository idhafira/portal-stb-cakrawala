<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_ditolak_403_pada_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($editor)
            ->get(route('admin.pengguna.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.pengguna.create'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index'))
            ->assertOk();
    }

    public function test_editor_ditolak_403_pada_prodi_dan_fasilitas_tetapi_boleh_kelola_berita(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.prodi.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.fasilitas.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.pengguna.index'))->assertForbidden();

        $this->actingAs($editor)->get(route('admin.berita.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.startups.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.pengumuman.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.dashboard'))->assertOk();
    }
}
