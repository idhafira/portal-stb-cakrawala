<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $pengumumans = Pengumuman::published()
            ->when($q !== '', function (Builder $query) use ($q) {
                $query->where(function (Builder $query) use ($q) {
                    $query->whereLike('judul', "%{$q}%", caseSensitive: false)
                        ->orWhereLike('ringkasan', "%{$q}%", caseSensitive: false);
                });
            })
            ->latest('published_at')
            ->paginate(8)
            ->withQueryString();

        return view('public.pengumuman.index', [
            'pengumumans' => $pengumumans,
            'q' => $q !== '' ? $q : null,
        ]);
    }

    public function show(string $slug): View
    {
        $pengumuman = Pengumuman::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $pengumumanLain = Pengumuman::published()
            ->where('id', '!=', $pengumuman->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.pengumuman.show', compact('pengumuman', 'pengumumanLain'));
    }
}
