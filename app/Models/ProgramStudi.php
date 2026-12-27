<?php

namespace App\Models;

use Database\Factories\ProgramStudiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class ProgramStudi extends Model
{
    use HasFactory;

    protected $table = 'program_studis';

    protected $fillable = [
        'nama',
        'jenjang',
        'gelar',
        'deskripsi',
        'akreditasi',
        'gambar',
    ];

    public function startups(): HasMany
    {
        return $this->hasMany(Startup::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->gambar)) {
            return null;
        }

        return Storage::disk(config('filesystems.media_disk'))->url($this->gambar);
    }
}
