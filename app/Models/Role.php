<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    // Konstanta slug role agar konsisten di Middleware, Policy, dan Seeder
    public const SUPER_ADMIN = 'super_admin';
    public const PENGURUS = 'pengurus';
    public const KETUA_RT = 'ketua_rt';
    public const WARGA = 'warga';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'permissions',
    ];

    protected function casts(): array
    {
        return [
            'permissions' => 'array',
        ];
    }

    /**
     * Daftar user yang memiliki peran ini.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
