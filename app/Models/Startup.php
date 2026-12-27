<?php

namespace App\Models;

use App\Support\GeneratesUniqueSlug;
use Database\Factories\StartupFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Startup extends Model
{
    use GeneratesUniqueSlug, HasFactory;

    protected $table = 'startups';

    public const KATEGORI = [
        'Teknologi',
        'Kuliner',
        'Fesyen',
        'Jasa',
        'Kreatif',
        'Pendidikan',
    ];

    public const STATUSES = [
        'inkubasi' => 'Inkubasi',
        'aktif' => 'Aktif',
        'lulus' => 'Lulus',
    ];

    protected $fillable = [
        'program_studi_id',
        'nama',
        'slug',
        'founder',
        'kategori',
        'status',
        'tahun_berdiri',
        'deskripsi',
        'logo',
        'website',
        'instagram',
        'kontak_email',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'tahun_berdiri' => 'integer',
        ];
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(StartupProduct::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (blank($this->logo)) {
            return null;
        }

        return Storage::disk(config('filesystems.media_disk'))->url($this->logo);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }
}
