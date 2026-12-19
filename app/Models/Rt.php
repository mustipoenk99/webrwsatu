<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rt extends Model
{
    use HasFactory;

    // Nama tabel eksplisit karena berbentuk singular ('rt', bukan 'rts')
    protected $table = 'rt';

    protected $fillable = [
        'nomor_rt',
        'nama_rt',
        'ketua_rt_nama',
        'ketua_rt_telepon',
        'alamat_sekretariat',
        'jumlah_kk',
        'jumlah_jiwa',
        'jumlah_laki',
        'jumlah_perempuan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_kk' => 'integer',
            'jumlah_jiwa' => 'integer',
            'jumlah_laki' => 'integer',
            'jumlah_perempuan' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'rt_id');
    }

    public function pengurus(): HasMany
    {
        return $this->hasMany(Pengurus::class, 'rt_id');
    }

    public function umkm(): HasMany
    {
        return $this->hasMany(Umkm::class, 'rt_id');
    }

    public function layananSurat(): HasMany
    {
        return $this->hasMany(LayananSurat::class, 'rt_id');
    }

    public function pengaduan(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'rt_id');
    }
}
