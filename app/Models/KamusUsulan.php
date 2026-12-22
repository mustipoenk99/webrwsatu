<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KamusUsulan extends Model
{
    use HasFactory;

    protected $table = 'kamus_usulans';

    public const JENIS_LABELS = [
        'musrenbang' => 'Musrenbang (Kamus Lampiran IA)',
        'rtb' => 'RT Berkelas / RTB (Kamus Lampiran II)',
    ];

    protected $fillable = [
        'jenis_usulan',
        'lampiran',
        'tema_no',
        'tema_kamus',
        'program_strategis_nasional',
        'dasabakti',
        'no_urut',
        'kode_program',
        'program',
        'kode_kegiatan',
        'kegiatan',
        'kode_sub_kegiatan',
        'sub_kegiatan',
        'uraian',
        'definisi_ketentuan',
        'satuan',
        'harga_satuan',
        'perangkat_daerah',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'no_urut' => 'integer',
            'harga_satuan' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function usulans(): HasMany
    {
        return $this->hasMany(Usulan::class, 'kamus_usulan_id');
    }

    /**
     * Ringkasan data kamus aktif untuk dropdown dinamis 3-langkah Form Usulan.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function payloadForForm(): array
    {
        return static::query()
            ->active()
            ->orderBy('jenis_usulan')
            ->orderBy('no_urut')
            ->get([
                'id',
                'jenis_usulan',
                'lampiran',
                'tema_no',
                'tema_kamus',
                'no_urut',
                'uraian',
                'definisi_ketentuan',
                'satuan',
                'harga_satuan',
                'perangkat_daerah',
                'kode_program',
                'program',
                'kode_sub_kegiatan',
                'sub_kegiatan',
            ])
            ->map(static fn (self $item): array => [
                'id' => $item->id,
                'jenis_usulan' => $item->jenis_usulan,
                'lampiran' => $item->lampiran,
                'tema_no' => $item->tema_no,
                'tema_kamus' => $item->tema_kamus,
                'no_urut' => $item->no_urut,
                'uraian' => $item->uraian,
                'definisi' => $item->definisi_ketentuan ?? '',
                'satuan' => $item->satuan,
                'harga' => (float) $item->harga_satuan,
                'pd' => $item->perangkat_daerah,
                'kode_program' => $item->kode_program,
                'sub_kegiatan' => $item->sub_kegiatan,
            ])
            ->values()
            ->all();
    }
}
