<?php

namespace App\Http\Requests;

use App\Models\ProgramStudi;
use Illuminate\Foundation\Http\FormRequest;

class ProgramStudiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'jenjang' => ['required', 'string', 'max:10'],
            'gelar' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'akreditasi' => ['nullable', 'string', 'max:50'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama program studi',
            'jenjang' => 'jenjang',
            'gelar' => 'gelar',
            'deskripsi' => 'deskripsi',
            'akreditasi' => 'akreditasi',
            'gambar' => 'gambar',
        ];
    }
}
