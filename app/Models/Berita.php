<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Berita extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'berita';

    public const KATEGORI_LABELS = [
        'berita' => 'Berita Warga',
        'pengumuman' => 'Pengumuman Resmi',
        'agenda' => 'Agenda RW',
        'kerja_bakti' => 'Kerja Bakti',
        'posyandu' => 'Jadwal Posyandu',
        'rapat_warga' => 'Rapat Warga',
    ];

    public const STATUS_LABELS = [
        'draft' => 'Draft',
        'published' => 'Dipublikasikan',
        'archived' => 'Diarsipkan',
    ];

    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'konten',
        'gambar',
        'tanggal_kegiatan',
        'lokasi_kegiatan',
        'is_pinned',
        'status',
        'published_at',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'datetime',
            'published_at' => 'datetime',
            'is_pinned' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope hanya artikel yang sudah dipublikasikan dan tanggal terbitnya sudah tiba.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(function (Builder $q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI_LABELS[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'published' => 'bg-success-subtle text-success border border-success-subtle',
            'draft' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            'archived' => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
            default => 'bg-light text-dark',
        };
    }

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && file_exists(storage_path('app/public/' . $this->gambar))) {
            return asset('storage/' . $this->gambar);
        }

        // Fallback gambar placeholder lokal atau SVG data URI yang aman
        return asset('assets/images/placeholder-berita.svg');
    }
}
