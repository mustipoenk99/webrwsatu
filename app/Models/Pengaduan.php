<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengaduan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pengaduan';

    public const KATEGORI_LABELS = [
        'infrastruktur' => 'Infrastruktur & Jalan',
        'kebersihan' => 'Kebersihan & Lingkungan',
        'keamanan' => 'Keamanan & Ketertiban',
        'sosial' => 'Sosial Kemasyarakatan',
        'pelayanan' => 'Pelayanan Warga',
        'aspirasi' => 'Saran & Aspirasi',
        'lainnya' => 'Lainnya',
    ];

    public const STATUS_LABELS = [
        'baru' => 'Laporan Baru',
        'ditinjau' => 'Sedang Ditinjau',
        'diproses' => 'Dalam Penanganan',
        'selesai' => 'Selesai Ditangani',
        'ditolak' => 'Tidak Dapat Diproses',
    ];

    protected $fillable = [
        'kode_tiket',
        'rt_id',
        'nama_pelapor',
        'telepon_pelapor',
        'email_pelapor',
        'kategori',
        'judul',
        'isi_laporan',
        'lokasi_kejadian',
        'foto_bukti',
        'is_anonim',
        'status',
        'tanggapan_pengurus',
        'handled_by',
        'handled_at',
    ];

    protected function casts(): array
    {
        return [
            'is_anonim' => 'boolean',
            'handled_at' => 'datetime',
        ];
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class, 'rt_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI_LABELS[$this->kategori] ?? ucfirst($this->kategori);
    }
}
