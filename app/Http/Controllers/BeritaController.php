<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $beritas = Berita::published()
            ->with('user')
            ->when($q !== '', function (Builder $query) use ($q) {
                $query->where(function (Builder $query) use ($q) {
                    $query->whereLike('judul', "%{$q}%", caseSensitive: false)
                        ->orWhereLike('ringkasan', "%{$q}%", caseSensitive: false);
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.berita.index', [
            'beritas' => $beritas,
            'q' => $q !== '' ? $q : null,
        ]);
    }

    public function show(string $slug): View
    {
        $berita = Berita::published()
            ->with('user')
            ->where('slug', $slug)
            ->firstOrFail();

        $beritaLain = Berita::published()
            ->where('id', '!=', $berita->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.berita.show', compact('berita', 'beritaLain'));
    }
}
