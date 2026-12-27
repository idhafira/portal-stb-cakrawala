<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProgramStudiRequest;
use App\Models\ProgramStudi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramStudiController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $programStudis = ProgramStudi::withCount('startups')
            ->when($q !== '', function ($query) use ($q) {
                $query->whereLike('nama', "%{$q}%", caseSensitive: false);
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.prodi.index', [
            'programStudis' => $programStudis,
            'q' => $q !== '' ? $q : null,
        ]);
    }

    public function create(): View
    {
        return view('admin.prodi.create', [
            'prodi' => new ProgramStudi(),
        ]);
    }

    public function store(ProgramStudiRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $disk = config('filesystems.media_disk');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('prodi', $disk);
        } else {
            unset($data['gambar']);
        }

        $prodi = ProgramStudi::create($data);

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', "Program studi \"{$prodi->nama}\" berhasil ditambahkan.");
    }

    public function edit(ProgramStudi $prodi): View
    {
        return view('admin.prodi.edit', compact('prodi'));
    }

    public function update(ProgramStudiRequest $request, ProgramStudi $prodi): RedirectResponse
    {
        $data = $request->validated();
        $disk = config('filesystems.media_disk');
        $oldGambar = null;

        if ($request->hasFile('gambar')) {
            $oldGambar = $prodi->gambar;
            $data['gambar'] = $request->file('gambar')->store('prodi', $disk);
        } else {
            unset($data['gambar']);
        }

        $prodi->update($data);

        if ($oldGambar) {
            Storage::disk($disk)->delete($oldGambar);
        }

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', "Program studi \"{$prodi->nama}\" berhasil diperbarui.");
    }

    public function destroy(ProgramStudi $prodi): RedirectResponse
    {
        $nama = $prodi->nama;

        if ($prodi->gambar) {
            Storage::disk(config('filesystems.media_disk'))->delete($prodi->gambar);
        }

        $prodi->delete();

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', "Program studi \"{$nama}\" berhasil dihapus.");
    }
}
