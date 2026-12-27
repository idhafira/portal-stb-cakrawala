<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Pengumuman;
use App\Models\ProgramStudi;
use App\Models\Startup;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $beritas = Berita::published()
            ->with('user')
            ->latest('published_at')
            ->take(3)
            ->get();

        $pengumumans = Pengumuman::published()
            ->latest('published_at')
            ->take(4)
            ->get();

        $programStudis = ProgramStudi::orderBy('nama')->get();

        $fasilitas = Fasilitas::orderBy('nama')->get();

        $featuredStartups = Startup::with('programStudi')
            ->orderByDesc('is_featured')
            ->latest()
            ->take(3)
            ->get();

        $stats = [
            'mahasiswa' => '1.250+',
            'prodi' => ProgramStudi::count(),
            'startup' => Startup::count(),
            'mitra' => '120+',
        ];

        return view('public.home', compact(
            'beritas',
            'pengumumans',
            'programStudis',
            'fasilitas',
            'featuredStartups',
            'stats',
        ));
    }
}
