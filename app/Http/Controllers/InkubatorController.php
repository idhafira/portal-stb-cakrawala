<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use App\Models\StartupProduct;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class InkubatorController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');
        $status = (string) $request->query('status', '');

        $startups = Startup::with('programStudi')
            ->when($q !== '', function (Builder $query) use ($q) {
                $query->where(function (Builder $query) use ($q) {
                    $query->whereLike('nama', "%{$q}%", caseSensitive: false)
                        ->orWhereLike('founder', "%{$q}%", caseSensitive: false);
                });
            })
            ->when(in_array($kategori, Startup::KATEGORI, true), function (Builder $query) use ($kategori) {
                $query->where('kategori', $kategori);
            })
            ->when(array_key_exists($status, Startup::STATUSES), function (Builder $query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $kategoris = Startup::KATEGORI;
        $statuses = Startup::STATUSES;
        $stats = [
            'startups' => Startup::count(),
            'products' => StartupProduct::count(),
            'mentors' => 12,
        ];

        return view('public.inkubator.index', compact('startups', 'kategoris', 'statuses', 'stats'));
    }

    public function show(string $slug): View
    {
        $startup = Startup::with(['programStudi', 'products'])
            ->where('slug', $slug)
            ->firstOrFail();

        $startupLain = Startup::with('programStudi')
            ->where('id', '!=', $startup->id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.inkubator.show', compact('startup', 'startupLain'));
    }
}
