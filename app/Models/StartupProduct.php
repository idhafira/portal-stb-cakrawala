<?php

namespace App\Models;

use Database\Factories\StartupProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class StartupProduct extends Model
{
    use HasFactory;

    protected $table = 'startup_products';

    protected $fillable = [
        'startup_id',
        'nama',
        'deskripsi',
        'harga',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    public function startup(): BelongsTo
    {
        return $this->belongsTo(Startup::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->gambar)) {
            return null;
        }

        return Storage::disk(config('filesystems.media_disk'))->url($this->gambar);
    }
}
