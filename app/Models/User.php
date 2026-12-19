<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Crypt;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'rt_id',
        'name',
        'username',
        'email',
        'password',
        'phone',
        'nik',
        'alamat',
        'avatar',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed', // Otomatis memakai Bcrypt di Laravel 11
            'is_active' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class, 'rt_id');
    }

    public function berita(): HasMany
    {
        return $this->hasMany(Berita::class);
    }

    public function galeri(): HasMany
    {
        return $this->hasMany(Galeri::class);
    }

    public function kasRw(): HasMany
    {
        return $this->hasMany(KasRw::class);
    }

    public function layananSurat(): HasMany
    {
        return $this->hasMany(LayananSurat::class, 'user_id');
    }

    /**
     * Cek apakah user memiliki salah satu slug role yang diizinkan.
     */
    public function hasRole(string|array $roles): bool
    {
        $roleSlug = $this->role?->slug;
        if (!$roleSlug) {
            return false;
        }

        return in_array($roleSlug, (array) $roles, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(Role::SUPER_ADMIN);
    }

    public function isPengurus(): bool
    {
        return $this->hasRole(Role::PENGURUS);
    }

    public function isKetuaRt(): bool
    {
        return $this->hasRole(Role::KETUA_RT);
    }

    public function isWarga(): bool
    {
        return $this->hasRole(Role::WARGA);
    }

    public function getNikPlainAttribute(): string
    {
        $raw = (string) ($this->nik ?? '');
        if ($raw === '') {
            return '';
        }

        try {
            return Crypt::decryptString($raw);
        } catch (DecryptException) {
            return $raw;
        }
    }
}
