<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StartupRequest;
use App\Models\ProgramStudi;
use App\Models\Startup;
use App\Models\StartupProduct;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StartupController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');
        $status = (string) $request->query('status', '');

        $startups = Startup::with('programStudi')
            ->withCount('products')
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
            ->paginate(10)
            ->withQueryString();

        return view('admin.startups.index', [
            'startups' => $startups,
            'q' => $q !== '' ? $q : null,
            'kategori' => $kategori !== '' ? $kategori : null,
            'status' => $status !== '' ? $status : null,
            'kategoris' => Startup::KATEGORI,
            'statuses' => Startup::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('admin.startups.create', [
            'startup' => new Startup([
                'status' => 'inkubasi',
                'is_featured' => false,
                'tahun_berdiri' => (int) date('Y'),
            ]),
            'programStudis' => ProgramStudi::orderBy('nama')->get(),
            'initialProducts' => [],
        ]);
    }

    public function store(StartupRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $productsData = $data['products'];
        unset($data['products']);

        $disk = config('filesystems.media_disk');

        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : Startup::generateUniqueSlug($data['nama']);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('startups/logo', $disk);
        } else {
            unset($data['logo']);
        }

        $startup = DB::transaction(function () use ($data, $productsData, $disk) {
            $startup = Startup::create($data);

            foreach ($productsData as $item) {
                $productData = [
                    'nama' => $item['nama'],
                    'deskripsi' => filled($item['deskripsi'] ?? null) ? $item['deskripsi'] : null,
                    'harga' => filled($item['harga'] ?? null) ? $item['harga'] : null,
                    'gambar' => null,
                ];

                if (($item['gambar'] ?? null) instanceof UploadedFile) {
                    $productData['gambar'] = $item['gambar']->store('startups/produk', $disk);
                }

                $startup->products()->create($productData);
            }

            return $startup;
        });

        return redirect()
            ->route('admin.startups.index')
            ->with('success', "Startup \"{$startup->nama}\" beserta produknya berhasil ditambahkan.");
    }

    public function edit(Startup $startup): View
    {
        $startup->load(['products', 'programStudi']);

        return view('admin.startups.edit', [
            'startup' => $startup,
            'programStudis' => ProgramStudi::orderBy('nama')->get(),
            'initialProducts' => $this->productRows($startup),
        ]);
    }

    public function update(StartupRequest $request, Startup $startup): RedirectResponse
    {
        $data = $request->validated();
        $productsData = $data['products'];
        unset($data['products']);

        $disk = config('filesystems.media_disk');

        if (filled($data['slug'] ?? null)) {
            $data['slug'] = $data['slug'];
        } elseif ($data['nama'] !== $startup->nama) {
            $data['slug'] = Startup::generateUniqueSlug($data['nama'], $startup->id);
        } else {
            $data['slug'] = $startup->slug;
        }

        $data['is_featured'] = $request->boolean('is_featured');

        $oldLogo = null;

        if ($request->hasFile('logo')) {
            $oldLogo = $startup->logo;
            $data['logo'] = $request->file('logo')->store('startups/logo', $disk);
        } else {
            unset($data['logo']);
        }

        $filesToDelete = [];

        DB::transaction(function () use ($startup, $data, $productsData, $disk, &$filesToDelete) {
            $startup->update($data);

            $keptIds = [];

            foreach ($productsData as $item) {
                $productData = [
                    'nama' => $item['nama'],
                    'deskripsi' => filled($item['deskripsi'] ?? null) ? $item['deskripsi'] : null,
                    'harga' => filled($item['harga'] ?? null) ? $item['harga'] : null,
                ];

                $newImage = ($item['gambar'] ?? null) instanceof UploadedFile ? $item['gambar'] : null;

                if (! empty($item['id'])) {
                    $product = $startup->products()->whereKey($item['id'])->firstOrFail();

                    if ($newImage) {
                        $productData['gambar'] = $newImage->store('startups/produk', $disk);

                        if ($product->gambar) {
                            $filesToDelete[] = $product->gambar;
                        }
                    }

                    $product->update($productData);
                    $keptIds[] = $product->id;
                } else {
                    $productData['gambar'] = $newImage ? $newImage->store('startups/produk', $disk) : null;
                    $keptIds[] = $startup->products()->create($productData)->id;
                }
            }

            $removedProducts = $startup->products()->whereNotIn('id', $keptIds)->get();

            foreach ($removedProducts as $product) {
                if ($product->gambar) {
                    $filesToDelete[] = $product->gambar;
                }

                $product->delete();
            }
        });

        if ($oldLogo) {
            $filesToDelete[] = $oldLogo;
        }

        foreach ($filesToDelete as $file) {
            Storage::disk($disk)->delete($file);
        }

        return redirect()
            ->route('admin.startups.index')
            ->with('success', "Startup \"{$startup->nama}\" berhasil diperbarui.");
    }

    public function destroy(Startup $startup): RedirectResponse
    {
        $disk = config('filesystems.media_disk');
        $nama = $startup->nama;

        $files = $startup->products()
            ->whereNotNull('gambar')
            ->pluck('gambar')
            ->all();

        if ($startup->logo) {
            $files[] = $startup->logo;
        }

        DB::transaction(function () use ($startup) {
            $startup->products()->delete();
            $startup->delete();
        });

        foreach ($files as $file) {
            Storage::disk($disk)->delete($file);
        }

        return redirect()
            ->route('admin.startups.index')
            ->with('success', "Startup \"{$nama}\" beserta seluruh produknya berhasil dihapus.");
    }

    /**
     * Siapkan baris produk awal untuk repeater Alpine.js pada form edit.
     *
     * @return array<int, array<string, mixed>>
     */
    private function productRows(Startup $startup): array
    {
        return $startup->products
            ->map(function (StartupProduct $product) {
                return [
                    'key' => 'p-'.$product->id,
                    'id' => $product->id,
                    'nama' => $product->nama,
                    'deskripsi' => $product->deskripsi ?? '',
                    'harga' => $product->harga !== null
                        ? rtrim(rtrim((string) $product->harga, '0'), '.')
                        : '',
                    'gambar_url' => $product->image_url,
                ];
            })
            ->values()
            ->all();
    }
}
