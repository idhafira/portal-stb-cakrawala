<?php

namespace App\Http\Requests;

use App\Models\Pengumuman;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PengumumanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pengumuman = $this->route('pengumuman');
        $pengumumanId = $pengumuman instanceof Pengumuman ? $pengumuman->id : $pengumuman;

        return [
            'judul' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('pengumumans', 'slug')->ignore($pengumumanId),
            ],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'isi' => ['required', 'string'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'judul' => 'judul pengumuman',
            'slug' => 'slug',
            'ringkasan' => 'ringkasan',
            'isi' => 'isi pengumuman',
            'lampiran' => 'lampiran PDF',
            'status' => 'status',
            'published_at' => 'tanggal terbit',
        ];
    }
}
