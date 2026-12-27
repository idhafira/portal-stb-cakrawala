<?php

namespace App\Http\Requests;

use App\Models\Berita;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BeritaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $berita = $this->route('berita');
        $beritaId = $berita instanceof Berita ? $berita->id : $berita;

        return [
            'judul' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('beritas', 'slug')->ignore($beritaId),
            ],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'judul' => 'judul berita',
            'slug' => 'slug',
            'ringkasan' => 'ringkasan',
            'isi' => 'isi berita',
            'gambar' => 'gambar',
            'status' => 'status',
            'published_at' => 'tanggal terbit',
        ];
    }
}
