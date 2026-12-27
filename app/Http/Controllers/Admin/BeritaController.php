<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BeritaRequest;
use App\Models\Berita;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $beritas = Berita::with('user')
            ->when($q !== '', function (Builder $query) use ($q) {
                $query->where(function (Builder $query) use ($q) {
                    $query->whereLike('judul', "%{$q}%", caseSensitive: false)
                        ->orWhereLike('slug', "%{$q}%", caseSensitive: false);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.berita.index', [
            'beritas' => $beritas,
            'q' => $q !== '' ? $q : null,
        ]);
    }

    public function create(): View
    {
        return view('admin.berita.create', [
            'berita' => new Berita(['status' => 'draft']),
        ]);
    }

    public function store(BeritaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $disk = config('filesystems.media_disk');

        $data['user_id'] = $request->user()->id;
        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : Berita::generateUniqueSlug($data['judul']);
        $data['status'] = $data['status'] ?? 'draft';

        if ($data['status'] === 'published' && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('berita', $disk);
        } else {
            unset($data['gambar']);
        }

        $berita = Berita::create($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', "Berita \"{$berita->judul}\" berhasil ditambahkan.");
    }

    public function edit(Berita $berita): View
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(BeritaRequest $request, Berita $berita): RedirectResponse
    {
        $data = $request->validated();
        $disk = config('filesystems.media_disk');

        if (filled($data['slug'] ?? null)) {
            $data['slug'] = $data['slug'];
        } elseif ($data['judul'] !== $berita->judul) {
            $data['slug'] = Berita::generateUniqueSlug($data['judul'], $berita->id);
        } else {
            $data['slug'] = $berita->slug;
        }

        if ($data['status'] === 'published' && blank($data['published_at'] ?? null)) {
            $data['published_at'] = $berita->published_at ?? now();
        }

        $oldGambar = null;

        if ($request->hasFile('gambar')) {
            $oldGambar = $berita->gambar;
            $data['gambar'] = $request->file('gambar')->store('berita', $disk);
        } else {
            unset($data['gambar']);
        }

        $berita->update($data);

        if ($oldGambar) {
            Storage::disk($disk)->delete($oldGambar);
        }

        return redirect()
            ->route('admin.berita.index')
            ->with('success', "Berita \"{$berita->judul}\" berhasil diperbarui.");
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        $judul = $berita->judul;

        if ($berita->gambar) {
            Storage::disk(config('filesystems.media_disk'))->delete($berita->gambar);
        }

        $berita->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('success', "Berita \"{$judul}\" berhasil dihapus.");
    }
}
