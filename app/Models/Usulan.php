<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Usulan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'usulans';

    public const JENIS_LABELS = [
        'musrenbang' => 'Usulan Musrenbang (Lampiran IA)',
        'rtb' => 'Usulan RT Berkelas / RTB (Lampiran II)',
    ];

    public const STATUS_LABELS = [
        'diajukan' => 'Diajukan',
        'disetujui_rw' => 'Disetujui Rembug RW',
        'prioritas_musrenbang' => 'Prioritas Musrenbang / Kelurahan',
        'ditolak' => 'Ditolak / Tidak Memenuhi Syarat',
    ];

    /**
     * Batas maksimal akumulasi pagu anggaran aktif (selain status ditolak):
     * - RT Berkelas (RTB): Rp 50.000.000 per RT
     * - Musrenbang: Rp 63.000.000 per RW
     */
    public const PAGU_MAKSIMAL = [
        'rtb' => 50_000_000.00,
        'musrenbang' => 63_000_000.00,
    ];

    protected $fillable = [
        'kode_usulan',
        'user_id',
        'rt_id',
        'kamus_usulan_id',
        'jenis_usulan',
        'tahun_usulan',
        'prioritas',
        'perangkat_daerah',
        'uraian_usulan',
        'satuan',
        'harga_satuan',
        'volume',
        'subtotal_biaya',
        'permasalahan',
        'kelompok_sasaran',
        'alamat_lokasi',
        'keterangan',
        'lampiran_foto',
        'status',
        'catatan_admin',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'tahun_usulan' => 'integer',
            'prioritas' => 'integer',
            'harga_satuan' => 'decimal:2',
            'volume' => 'decimal:2',
            'subtotal_biaya' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    public function pengusul(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class, 'rt_id');
    }

    public function kamus(): BelongsTo
    {
        return $this->belongsTo(KamusUsulan::class, 'kamus_usulan_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Isolasi wilayah: Ketua RT hanya mengelola usulan wilayah RT miliknya.
     */
    public function scopeVisibleForUser(Builder $query, User $user): Builder
    {
        if ($user->isKetuaRt() && $user->rt_id) {
            return $query->where('rt_id', $user->rt_id);
        }

        return $query;
    }

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS_LABELS[$this->jenis_usulan] ?? strtoupper($this->jenis_usulan);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'diajukan' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            'disetujui_rw' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            'prioritas_musrenbang' => 'bg-success-subtle text-success border border-success-subtle',
            'ditolak' => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-light text-dark',
        };
    }

    /**
     * Format uraian untuk output Excel Form 1.3 (RTB diawali #RTB_) atau Form 2.3.
     */
    public function getExcelUraianAttribute(): string
    {
        if ($this->jenis_usulan === 'rtb' && !str_starts_with($this->uraian_usulan, '#RTB_')) {
            return '#RTB_' . $this->uraian_usulan;
        }

        return $this->uraian_usulan;
    }

    /**
     * Susun atribut tervalidasi dari Kamus Usulan dengan kalkulasi subtotal di server.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    public static function attributesFromKamus(KamusUsulan $kamus, array $validated, ?string $lampiranPath = null): array
    {
        $volume = round((float) $validated['volume'], 2);
        $harga = round((float) $kamus->harga_satuan, 2);

        $attributes = [
            'rt_id' => (int) $validated['rt_id'],
            'kamus_usulan_id' => $kamus->id,
            'jenis_usulan' => $kamus->jenis_usulan,
            'tahun_usulan' => (int) ($validated['tahun_usulan'] ?? 2028),
            'prioritas' => (int) $validated['prioritas'],
            'perangkat_daerah' => $kamus->perangkat_daerah,
            'uraian_usulan' => $kamus->uraian,
            'satuan' => $kamus->satuan,
            'harga_satuan' => $harga,
            'volume' => $volume,
            'subtotal_biaya' => round($volume * $harga, 2),
            'permasalahan' => trim((string) $validated['permasalahan']),
            'kelompok_sasaran' => trim((string) $validated['kelompok_sasaran']),
            'alamat_lokasi' => trim((string) $validated['alamat_lokasi']),
            'keterangan' => isset($validated['keterangan']) && trim((string) $validated['keterangan']) !== ''
                ? trim((string) $validated['keterangan'])
                : null,
        ];

        if ($lampiranPath !== null) {
            $attributes['lampiran_foto'] = $lampiranPath;
        }

        return $attributes;
    }

    /**
     * Batas pagu nominal maksimal per jenis usulan.
     */
    public static function maxBudgetForJenis(string $jenisUsulan): ?float
    {
        return self::PAGU_MAKSIMAL[$jenisUsulan] ?? null;
    }

    /**
     * Hitung total nominal usulan aktif (status != ditolak) pada cakupan pagu:
     * - 'rtb': akumulasi per RT pada tahun usulan
     * - 'musrenbang': akumulasi seluruh RW 01 pada tahun usulan
     */
    public static function usedBudget(
        string $jenisUsulan,
        int $tahunUsulan = 2028,
        ?int $rtId = null,
        ?int $excludeUsulanId = null
    ): float {
        return (float) static::query()
            ->where('jenis_usulan', $jenisUsulan)
            ->where('tahun_usulan', $tahunUsulan)
            ->where('status', '!=', 'ditolak')
            ->when($jenisUsulan === 'rtb' && $rtId !== null, fn (Builder $q) => $q->where('rt_id', $rtId))
            ->when($excludeUsulanId !== null, fn (Builder $q) => $q->where('id', '!=', $excludeUsulanId))
            ->sum('subtotal_biaya');
    }

    /**
     * Hitung sisa pagu yang masih tersedia untuk pengajuan baru / pembaruan.
     */
    public static function remainingBudget(
        string $jenisUsulan,
        int $tahunUsulan = 2028,
        ?int $rtId = null,
        ?int $excludeUsulanId = null
    ): float {
        $limit = self::maxBudgetForJenis($jenisUsulan);
        if ($limit === null) {
            return 0.0;
        }

        $used = self::usedBudget($jenisUsulan, $tahunUsulan, $rtId, $excludeUsulanId);

        return max(0.0, round($limit - $used, 2));
    }

    /**
     * Ringkasan pemakaian pagu untuk kebutuhan UI & validasi interaktif di form/indeks.
     *
     * @return array<string, mixed>
     */
    public static function paguSummaryPayload(int $tahunUsulan = 2028, ?int $excludeUsulanId = null): array
    {
        $musrenUsed = self::usedBudget('musrenbang', $tahunUsulan, null, $excludeUsulanId);
        $musrenLimit = (float) self::PAGU_MAKSIMAL['musrenbang'];

        $rtbTotals = static::query()
            ->selectRaw('rt_id, COALESCE(SUM(subtotal_biaya), 0) as total')
            ->where('jenis_usulan', 'rtb')
            ->where('tahun_usulan', $tahunUsulan)
            ->where('status', '!=', 'ditolak')
            ->when($excludeUsulanId !== null, fn (Builder $q) => $q->where('id', '!=', $excludeUsulanId))
            ->groupBy('rt_id')
            ->pluck('total', 'rt_id')
            ->map(static fn ($val): float => round((float) $val, 2))
            ->all();

        return [
            'tahun' => $tahunUsulan,
            'musrenbang' => [
                'limit' => $musrenLimit,
                'used' => round($musrenUsed, 2),
                'remaining' => max(0.0, round($musrenLimit - $musrenUsed, 2)),
            ],
            'rtb' => [
                'limit' => (float) self::PAGU_MAKSIMAL['rtb'],
                'used_by_rt' => $rtbTotals,
            ],
        ];
    }
}
