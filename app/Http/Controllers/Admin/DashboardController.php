<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Pengumuman;
use App\Models\Startup;
use App\Models\StartupProduct;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'berita' => Berita::count(),
            'pengumuman' => Pengumuman::count(),
            'startup' => Startup::count(),
            'produk' => StartupProduct::count(),
        ];

        $latestBeritas = Berita::with('user')
            ->latest()
            ->take(5)
            ->get();

        $latestStartups = Startup::with('programStudi')
            ->withCount('products')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestBeritas', 'latestStartups'));
    }
}
