<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan eksekusi seeder utama Portal RW 01.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            RtSeeder::class,
            UserSeeder::class,
            SettingSeeder::class,
            KamusUsulanSeeder::class,
            DemoContentSeeder::class,
        ]);
    }
}
