<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_login_dan_logout(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin-uji@stbcakrawala.test',
            'password' => 'password-uji-123',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password-uji-123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($admin->name);

        $logout = $this->post(route('logout'));

        $logout->assertRedirect(route('login'));
        $this->assertGuest();

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_dengan_password_salah_menolak_dan_mengembalikan_error_email(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin-salah@stbcakrawala.test',
            'password' => 'password-benar-123',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $admin->email,
                'password' => 'password-salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
