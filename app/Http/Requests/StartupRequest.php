<?php

namespace App\Http\Requests;

use App\Models\Startup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StartupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $startup = $this->route('startup');
        $startupId = $startup instanceof Startup ? $startup->id : $startup;

        return [
            'nama' => ['required', 'string', 'max:150'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('startups', 'slug')->ignore($startupId),
            ],
            'founder' => ['required', 'string', 'max:150'],
            'program_studi_id' => ['nullable', 'exists:program_studis,id'],
            'kategori' => ['required', Rule::in(Startup::KATEGORI)],
            'status' => ['required', Rule::in(array_keys(Startup::STATUSES))],
            'tahun_berdiri' => ['required', 'integer', 'min:2000', 'max:2100'],
            'deskripsi' => ['required', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'website' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'kontak_email' => ['nullable', 'email', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],

            'products' => ['required', 'array', 'min:1'],
            'products.*.id' => [
                'nullable',
                'integer',
                Rule::exists('startup_products', 'id')
                    ->where(fn ($query) => $query->where('startup_id', $startupId ?? 0)),
            ],
            'products.*.nama' => ['required', 'string', 'max:150'],
            'products.*.deskripsi' => ['nullable', 'string', 'max:2000'],
            'products.*.harga' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'products.*.gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama startup',
            'founder' => 'founder',
            'program_studi_id' => 'program studi',
            'kategori' => 'kategori',
            'status' => 'status',
            'tahun_berdiri' => 'tahun berdiri',
            'deskripsi' => 'deskripsi',
            'logo' => 'logo',
            'website' => 'website',
            'instagram' => 'Instagram',
            'kontak_email' => 'email kontak',
            'products' => 'produk',
            'products.*.nama' => 'nama produk',
            'products.*.deskripsi' => 'deskripsi produk',
            'products.*.harga' => 'harga produk',
            'products.*.gambar' => 'gambar produk',
        ];
    }

    public function messages(): array
    {
        return [
            'products.required' => 'Minimal satu produk wajib diisi.',
            'products.min' => 'Minimal satu produk wajib diisi.',
            'products.*.nama.required' => 'Nama produk wajib diisi.',
        ];
    }
}
