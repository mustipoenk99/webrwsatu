<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed akun pengguna awal untuk setiap level peran (RBAC).
     * Password default seluruh akun contoh: PasswordRW01! (wajib diganti di produksi).
     */
    public function run(): void
    {
        $superAdminRole = Role::query()->where('slug', Role::SUPER_ADMIN)->firstOrFail();
        $pengurusRole = Role::query()->where('slug', Role::PENGURUS)->firstOrFail();
        $ketuaRtRole = Role::query()->where('slug', Role::KETUA_RT)->firstOrFail();
        $wargaRole = Role::query()->where('slug', Role::WARGA)->firstOrFail();

        $rt01 = Rt::query()->where('nomor_rt', '01')->first();
        $rt02 = Rt::query()->where('nomor_rt', '02')->first();

        $defaultPassword = Hash::make('PasswordRW01!');

        $users = [
            [
                'role_id' => $superAdminRole->id,
                'rt_id' => null,
                'name' => 'Admin Sekretariat RW 01',
                'username' => 'adminrw01',
                'email' => 'admin@rw01.id',
                'phone' => '6281234567890',
                'is_active' => true,
            ],
            [
                'role_id' => $pengurusRole->id,
                'rt_id' => null,
                'name' => 'Rina Marlina (Bendahara RW)',
                'username' => 'bendahararw01',
                'email' => 'bendahara@rw01.id',
                'phone' => '6281234567891',
                'is_active' => true,
            ],
            [
                'role_id' => $ketuaRtRole->id,
                'rt_id' => $rt01?->id,
                'name' => 'Budi Santoso (Ketua RT 01)',
                'username' => 'ketuart01',
                'email' => 'rt01@rw01.id',
                'phone' => '6281211110001',
                'is_active' => true,
            ],
            [
                'role_id' => $ketuaRtRole->id,
                'rt_id' => $rt02?->id,
                'name' => 'Hendra Wijaya (Ketua RT 02)',
                'username' => 'ketuart02',
                'email' => 'rt02@rw01.id',
                'phone' => '6281211110002',
                'is_active' => true,
            ],
            [
                'role_id' => $wargaRole->id,
                'rt_id' => $rt01?->id,
                'name' => 'Andi Pratama (Warga RT 01)',
                'username' => 'wargart01',
                'email' => 'warga@rw01.id',
                'phone' => '6285210001001',
                'nik' => Crypt::encryptString('3275011205940001'),
                'alamat' => 'Jl. Melati No. 15, RT 01 / RW 01, Kel. Pandanwangi',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                array_merge($user, [
                    'password' => $defaultPassword,
                    'email_verified_at' => now(),
                ])
            );
        }
    }
}
