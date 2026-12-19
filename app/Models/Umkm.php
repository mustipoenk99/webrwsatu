<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Umkm extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'umkm';

    public const KATEGORI_LABELS = [
        'kuliner' => 'Kuliner & Makanan',
        'jasa' => 'Jasa & Perbaikan',
        'fashion' => 'Fashion & Pakaian',
        'kerajinan' => 'Kerajinan Tangan',
        'sembako' => 'Warung & Sembako',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'rt_id',
        'user_id',
        'nama_usaha',
        'slug',
        'nama_pemilik',
        'kategori',
        'deskripsi',
        'produk_unggulan',
        'kisaran_harga',
        'foto',
        'alamat',
        'jam_operasional',
        'whatsapp',
        'instagram',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class, 'rt_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Hasilkan tautan WhatsApp siap klik dengan pesan pembuka sopan.
     */
    public function getWhatsappUrlAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        $pesan = rawurlencode("Halo {$this->nama_pemilik}, saya melihat {$this->nama_usaha} di Portal RW 01 dan ingin bertanya tentang produk/jasanya.");

        return "https://wa.me/{$digits}?text={$pesan}";
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI_LABELS[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(storage_path('app/public/' . $this->foto))) {
            return asset('storage/' . $this->foto);
        }

        return asset('assets/images/placeholder-umkm.svg');
    }
}
