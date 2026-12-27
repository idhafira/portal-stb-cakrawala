<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FasilitasRequest;
use App\Models\Fasilitas;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FasilitasController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $fasilitas = Fasilitas::when($q !== '', function ($query) use ($q) {
            $query->whereLike('nama', "%{$q}%", caseSensitive: false);
        })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.fasilitas.index', [
            'fasilitas' => $fasilitas,
            'q' => $q !== '' ? $q : null,
        ]);
    }

    public function create(): View
    {
        return view('admin.fasilitas.create', [
            'fasilitasItem' => new Fasilitas(),
        ]);
    }

    public function store(FasilitasRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $disk = config('filesystems.media_disk');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('fasilitas', $disk);
        } else {
            unset($data['gambar']);
        }

        $fasilitas = Fasilitas::create($data);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', "Fasilitas \"{$fasilitas->nama}\" berhasil ditambahkan.");
    }

    public function edit(Fasilitas $fasilitas): View
    {
        return view('admin.fasilitas.edit', [
            'fasilitasItem' => $fasilitas,
        ]);
    }

    public function update(FasilitasRequest $request, Fasilitas $fasilitas): RedirectResponse
    {
        $data = $request->validated();
        $disk = config('filesystems.media_disk');
        $oldGambar = null;

        if ($request->hasFile('gambar')) {
            $oldGambar = $fasilitas->gambar;
            $data['gambar'] = $request->file('gambar')->store('fasilitas', $disk);
        } else {
            unset($data['gambar']);
        }

        $fasilitas->update($data);

        if ($oldGambar) {
            Storage::disk($disk)->delete($oldGambar);
        }

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', "Fasilitas \"{$fasilitas->nama}\" berhasil diperbarui.");
    }

    public function destroy(Fasilitas $fasilitas): RedirectResponse
    {
        $nama = $fasilitas->nama;

        if ($fasilitas->gambar) {
            Storage::disk(config('filesystems.media_disk'))->delete($fasilitas->gambar);
        }

        $fasilitas->delete();

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', "Fasilitas \"{$nama}\" berhasil dihapus.");
    }
}
