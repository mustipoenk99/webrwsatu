<?php

namespace App\Models;

use App\Services\SettingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengurus extends Model
{
    use HasFactory;

    protected $table = 'pengurus';

    public const TINGKATAN_LABELS = [
        'rw' => 'Pengurus Inti RW',
        'seksi' => 'Koordinator Seksi',
        'rt' => 'Ketua RT',
        'mantan_ketua' => 'Mantan Ketua RW',
    ];

    protected $fillable = [
        'rt_id',
        'nama',
        'jabatan',
        'tingkatan',
        'periode',
        'foto',
        'telepon',
        'email',
        'bio_singkat',
        'urutan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('urutan');
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class, 'rt_id');
    }

    public function getTingkatanLabelAttribute(): string
    {
        return self::TINGKATAN_LABELS[$this->tingkatan] ?? strtoupper($this->tingkatan);
    }

    public function getFotoUrlAttribute(): string
    {
        return SettingService::resolvePublicImageUrl(
            $this->foto,
            'assets/images/ketua-rw-placeholder.svg'
        );
    }
}
