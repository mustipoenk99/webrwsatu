<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed peran utama pengguna Portal RW 01 (idempoten).
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Admin (Admin RW)',
                'slug' => Role::SUPER_ADMIN,
                'description' => 'Akses penuh ke seluruh modul portal, manajemen user/RT, dan pengaturan website.',
                'permissions' => [
                    'dashboard.view',
                    'berita.*',
                    'galeri.*',
                    'pengurus.*',
                    'rt.*',
                    'kas_rw.*',
                    'umkm.*',
                    'layanan_surat.*',
                    'pengaduan.*',
                    'users.*',
                    'settings.*',
                ],
            ],
            [
                'name' => 'Pengurus / Bendahara',
                'slug' => Role::PENGURUS,
                'description' => 'Mengelola berita/agenda, galeri, UMKM, tindak lanjut aduan, kas RW, dan proses surat tingkat RW.',
                'permissions' => [
                    'dashboard.view',
                    'berita.*',
                    'galeri.*',
                    'kas_rw.*',
                    'umkm.*',
                    'layanan_surat.process_rw',
                    'pengaduan.*',
                ],
            ],
            [
                'name' => 'Ketua RT',
                'slug' => Role::KETUA_RT,
                'description' => 'Memverifikasi dan menyetujui pengajuan surat pengantar warga di wilayah RT masing-masing.',
                'permissions' => [
                    'dashboard.view',
                    'layanan_surat.verify_rt',
                    'pengaduan.view_rt',
                ],
            ],
            [
                'name' => 'Warga RW 01',
                'slug' => Role::WARGA,
                'description' => 'Warga terdaftar yang dapat mengentri pengajuan surat online, memantau status, dan mencetak surat selesai.',
                'permissions' => [
                    'layanan_surat.create_own',
                    'layanan_surat.print_own',
                ],
            ],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(
                ['slug' => $role['slug']],
                [
                    'name' => $role['name'],
                    'description' => $role['description'],
                    'permissions' => $role['permissions'],
                ]
            );
        }
    }
}
