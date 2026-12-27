<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PengumumanRequest;
use App\Models\Pengumuman;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengumumanController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $pengumumans = Pengumuman::with('user')
            ->when($q !== '', function (Builder $query) use ($q) {
                $query->where(function (Builder $query) use ($q) {
                    $query->whereLike('judul', "%{$q}%", caseSensitive: false)
                        ->orWhereLike('slug', "%{$q}%", caseSensitive: false);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengumuman.index', [
            'pengumumans' => $pengumumans,
            'q' => $q !== '' ? $q : null,
        ]);
    }

    public function create(): View
    {
        return view('admin.pengumuman.create', [
            'pengumuman' => new Pengumuman(['status' => 'draft']),
        ]);
    }

    public function store(PengumumanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $disk = config('filesystems.media_disk');

        $data['user_id'] = $request->user()->id;
        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : Pengumuman::generateUniqueSlug($data['judul']);
        $data['status'] = $data['status'] ?? 'draft';

        if ($data['status'] === 'published' && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('pengumuman', $disk);
        } else {
            unset($data['lampiran']);
        }

        $pengumuman = Pengumuman::create($data);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', "Pengumuman \"{$pengumuman->judul}\" berhasil ditambahkan.");
    }

    public function edit(Pengumuman $pengumuman): View
    {
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    public function update(PengumumanRequest $request, Pengumuman $pengumuman): RedirectResponse
    {
        $data = $request->validated();
        $disk = config('filesystems.media_disk');

        if (filled($data['slug'] ?? null)) {
            $data['slug'] = $data['slug'];
        } elseif ($data['judul'] !== $pengumuman->judul) {
            $data['slug'] = Pengumuman::generateUniqueSlug($data['judul'], $pengumuman->id);
        } else {
            $data['slug'] = $pengumuman->slug;
        }

        if ($data['status'] === 'published' && blank($data['published_at'] ?? null)) {
            $data['published_at'] = $pengumuman->published_at ?? now();
        }

        $oldLampiran = null;

        if ($request->hasFile('lampiran')) {
            $oldLampiran = $pengumuman->lampiran;
            $data['lampiran'] = $request->file('lampiran')->store('pengumuman', $disk);
        } else {
            unset($data['lampiran']);
        }

        $pengumuman->update($data);

        if ($oldLampiran) {
            Storage::disk($disk)->delete($oldLampiran);
        }

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', "Pengumuman \"{$pengumuman->judul}\" berhasil diperbarui.");
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $judul = $pengumuman->judul;

        if ($pengumuman->lampiran) {
            Storage::disk(config('filesystems.media_disk'))->delete($pengumuman->lampiran);
        }

        $pengumuman->delete();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', "Pengumuman \"{$judul}\" berhasil dihapus.");
    }
}
