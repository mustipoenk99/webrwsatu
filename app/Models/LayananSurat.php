<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class LayananSurat extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'layanan_surat';

    public const JENIS_LABELS = [
        'pengantar_ktp' => 'Surat Pengantar KTP',
        'pengantar_kk' => 'Surat Pengantar Kartu Keluarga (KK)',
        'domisili' => 'Surat Keterangan Domisili',
        'sktm' => 'Surat Keterangan Tidak Mampu (SKTM)',
        'pengantar_nikah' => 'Surat Pengantar Nikah',
        'keterangan_usaha' => 'Surat Keterangan Usaha',
        'kelahiran' => 'Surat Pengantar Akta Kelahiran',
        'kematian' => 'Surat Pengantar Keterangan Kematian',
        'lainnya' => 'Surat Pengantar Lainnya',
    ];

    public const STATUS_LABELS = [
        'pending_rt' => 'Menunggu Verifikasi Ketua RT',
        'disetujui_rt' => 'Disetujui Ketua RT',
        'diproses_rw' => 'Sedang Diproses Pengurus RW',
        'selesai' => 'Selesai / Siap Diambil',
        'ditolak' => 'Ditolak',
    ];

    public const STATUS_PERNIKAHAN_OPTIONS = [
        'Belum Kawin',
        'Kawin',
        'Cerai Hidup',
        'Cerai Mati',
    ];

    public const PENDIDIKAN_OPTIONS = [
        'Tidak / Belum Sekolah',
        'SD / Sederajat',
        'SMP / Sederajat',
        'SMA / SMK / Sederajat',
        'D1 / D2 / D3',
        'D4 / S1',
        'S2 / S3',
    ];

    protected $fillable = [
        'user_id',
        'kode_tracking',
        'rt_id',
        'jenis_surat',
        'nama_pemohon',
        'nik_pemohon',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'telepon_pemohon',
        'alamat_pemohon',
        'keperluan',
        'data_tambahan',
        'dokumen_pendukung',
        'nomor_surat',
        'file_surat_hasil',
        'status',
        'catatan_pemohon',
        'catatan_verifikasi',
        'verified_rt_by',
        'verified_rt_at',
        'processed_rw_by',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'data_tambahan' => 'array',
            'verified_rt_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class, 'rt_id');
    }

    public function verifiedRtBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_rt_by');
    }

    public function processedRwBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_rw_by');
    }

    /**
     * Scope isolasi wilayah: jika user adalah Ketua RT, batasi hanya pada RT miliknya.
     */
    public function scopeVisibleForUser(Builder $query, User $user): Builder
    {
        if ($user->isKetuaRt() && $user->rt_id) {
            return $query->where('rt_id', $user->rt_id);
        }

        return $query;
    }

    public function getJenisSuratLabelAttribute(): string
    {
        return self::JENIS_LABELS[$this->jenis_surat] ?? ucfirst($this->jenis_surat);
    }

    /**
     * Kelompokkan jenis surat ke 3 format cetak resmi:
     * - kematian   -> Surat Keterangan Kematian
     * - keterangan -> Surat Keterangan (Domisili, SKTM, Usaha, Kelahiran)
     * - pengantar  -> Surat Pengantar (KTP, KK, Nikah, Lainnya)
     */
    public function getKategoriCetakAttribute(): string
    {
        if ($this->jenis_surat === 'kematian') {
            return 'kematian';
        }

        if (in_array($this->jenis_surat, ['domisili', 'sktm', 'keterangan_usaha', 'kelahiran'], true)) {
            return 'keterangan';
        }

        return 'pengantar';
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending_rt' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            'disetujui_rt' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            'diproses_rw' => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
            'selesai' => 'bg-success-subtle text-success border border-success-subtle',
            'ditolak' => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-light text-dark',
        };
    }

    /**
     * Dekripsi NIK secara aman untuk ditampilkan hanya kepada admin berwenang.
     */
    public function getNikPlainAttribute(): string
    {
        $raw = (string) $this->nik_pemohon;
        if ($raw === '') {
            return '-';
        }

        try {
            return Crypt::decryptString($raw);
        } catch (DecryptException) {
            // Fallback bila data awal (seeder/SQL) disimpan langsung 16 digit
            return $raw;
        }
    }

    /**
     * Menyamarkan NIK (contoh: 317401******0001) demi privasi warga.
     */
    public function getMaskedNikAttribute(): string
    {
        $plain = $this->nik_plain;
        if (strlen($plain) < 10) {
            return str_repeat('*', strlen($plain));
        }

        return substr($plain, 0, 6) . str_repeat('*', strlen($plain) - 10) . substr($plain, -4);
    }
}
