<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galeri extends Model
{
    use HasFactory;

    protected $table = 'galeri';

    public const KATEGORI_LABELS = [
        'gotong_royong' => 'Gotong Royong',
        'posyandu' => 'Posyandu',
        'rapat_warga' => 'Rapat Warga',
        'sosial' => 'Kegiatan Sosial',
        'lingkungan' => 'Lingkungan Asri',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'kategori',
        'deskripsi',
        'file_path',
        'tanggal_kegiatan',
        'lokasi',
        'is_featured',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI_LABELS[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function getImageUrlAttribute(): string
    {
        return \App\Services\SettingService::resolvePublicImageUrl(
            $this->file_path,
            'assets/images/placeholder-galeri.svg'
        );
    }
}
