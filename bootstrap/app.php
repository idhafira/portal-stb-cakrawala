<?php

use App\Http\Middleware\EnsureUserRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Vercel berada di belakang reverse proxy (X-Forwarded-*).
        // Percayai proxy agar URL aset, redirect, dan cookie memakai HTTPS.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => EnsureUserRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Unggahan ke Supabase Storage gagal (kredensial/endpoint salah, jaringan, dsb.):
        // kembalikan admin ke form dengan pesan yang bisa dibaca, bukan halaman 500.
        $exceptions->render(function (\League\Flysystem\FilesystemException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Gagal menyimpan file ke penyimpanan. Periksa konfigurasi Supabase Storage.',
                ], 500);
            }

            report($e);

            return back()->withInput()->with(
                'error',
                'Gagal mengunggah file ke Supabase Storage. Periksa kredensial S3 (AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_ENDPOINT) di Environment Variables.'
            );
        });
    })->create();
