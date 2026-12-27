<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Buat akun admin dan editor dari kredensial di .env lokal.
     */
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@stbcakrawala.test');
        $editorEmail = env('EDITOR_EMAIL', 'editor@stbcakrawala.test');
        $adminPassword = env('ADMIN_PASSWORD');
        $editorPassword = env('EDITOR_PASSWORD');

        if (blank($adminPassword) || blank($editorPassword)) {
            throw new RuntimeException('Isi ADMIN_PASSWORD dan EDITOR_PASSWORD di .env lokal sebelum menjalankan seeder.');
        }

        if (strlen((string) $adminPassword) < 8 || strlen((string) $editorPassword) < 8) {
            throw new RuntimeException('ADMIN_PASSWORD dan EDITOR_PASSWORD minimal 8 karakter.');
        }

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Admin STB Cakrawala',
                'password' => $adminPassword,
                'role' => 'admin',
            ],
        );

        User::updateOrCreate(
            ['email' => $editorEmail],
            [
                'name' => 'Editor STB Cakrawala',
                'password' => $editorPassword,
                'role' => 'editor',
            ],
        );
    }
}
