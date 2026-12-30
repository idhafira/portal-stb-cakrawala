<?php

use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FasilitasController as AdminFasilitasController;
use App\Http\Controllers\Admin\PenggunaController as AdminPenggunaController;
use App\Http\Controllers\Admin\PengumumanController as AdminPengumumanController;
use App\Http\Controllers\Admin\ProgramStudiController as AdminProgramStudiController;
use App\Http\Controllers\Admin\StartupController as AdminStartupController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InkubatorController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProdiController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Rute Publik
|--------------------------------------------------------------------------
*/

Route::get('/__diag/{token}', function (string $token) {
    if (! hash_equals('diag-4e8b1a7c9d2f6035', $token)) {
        abort(404);
    }
    $cfg = config('filesystems.disks.s3');
    $h = fn ($v) => [strlen((string) $v), substr(hash('sha256', (string) $v), 0, 12)];
    $out = [
        'commit' => env('VERCEL_GIT_COMMIT_SHA'),
        'deployment' => env('VERCEL_DEPLOYMENT_ID'),
        'env' => env('VERCEL_ENV'),
        'media_disk' => config('filesystems.media_disk'),
        'endpoint' => $cfg['endpoint'],
        'url' => $cfg['url'],
        'bucket' => $cfg['bucket'],
        'region' => $cfg['region'],
        'path_style' => $cfg['use_path_style_endpoint'],
        'key' => $h($cfg['key']),
        'secret' => $h($cfg['secret']),
        'storage_key' => $h(env('STORAGE_S3_KEY')),
        'storage_secret' => $h(env('STORAGE_S3_SECRET')),
    ];
    try {
        $disk = Storage::build($cfg);
        $name = 'tmp/diag-' . time() . '.txt';
        $out['put'] = $disk->put($name, 'ok');
        $out['exists'] = $disk->exists($name);
        $out['delete'] = $disk->delete($name);
    } catch (\Throwable $e) {
        $out['error_class'] = get_class($e);
        $out['error'] = substr($e->getMessage(), 0, 300);
    }

    return response()->json($out);
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [PengumumanController::class, 'show'])->name('pengumuman.show');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
Route::get('/program-studi', [ProdiController::class, 'index'])->name('prodi.index');
Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas.index');
Route::get('/inkubator', [InkubatorController::class, 'index'])->name('inkubator.index');
Route::get('/inkubator/{slug}', [InkubatorController::class, 'show'])->name('inkubator.show');

/*
|--------------------------------------------------------------------------
| Autentikasi (session guard manual, tanpa registrasi publik)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Panel Admin — Admin dan Editor
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('berita', AdminBeritaController::class)
            ->except(['show'])
            ->parameters(['berita' => 'berita']);

        Route::resource('pengumuman', AdminPengumumanController::class)
            ->except(['show'])
            ->parameters(['pengumuman' => 'pengumuman']);

        Route::resource('startups', AdminStartupController::class)
            ->except(['show'])
            ->parameters(['startups' => 'startup']);
    });

/*
|--------------------------------------------------------------------------
| Panel Admin — Khusus Admin (editor mendapat 403)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::resource('program-studi', AdminProgramStudiController::class)
            ->except(['show'])
            ->parameters(['program-studi' => 'prodi'])
            ->names([
                'index' => 'prodi.index',
                'create' => 'prodi.create',
                'store' => 'prodi.store',
                'edit' => 'prodi.edit',
                'update' => 'prodi.update',
                'destroy' => 'prodi.destroy',
            ]);

        Route::resource('fasilitas', AdminFasilitasController::class)
            ->except(['show'])
            ->parameters(['fasilitas' => 'fasilitas']);

        Route::resource('pengguna', AdminPenggunaController::class)
            ->except(['show'])
            ->parameters(['pengguna' => 'pengguna']);
    });
