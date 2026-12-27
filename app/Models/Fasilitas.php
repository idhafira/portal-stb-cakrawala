<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'fasilitas';

    protected $fillable = [
        'nama',
        'deskripsi',
        'gambar',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->gambar)) {
            return null;
        }

        return Storage::disk(config('filesystems.media_disk'))->url($this->gambar);
    }
}
