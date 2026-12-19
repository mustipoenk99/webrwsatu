<?php

namespace Database\Seeders;

use App\Models\Rt;
use Illuminate\Database\Seeder;

class RtSeeder extends Seeder
{
    /**
     * Seed daftar wilayah RT di bawah naungan RW 01 beserta statistik agregat KK & jiwa.
     */
    public function run(): void
    {
        $daftarRt = [
            [
                'nomor_rt' => '01',
                'nama_rt' => 'RT 01 / RW 01',
                'ketua_rt_nama' => 'Budi Santoso',
                'ketua_rt_telepon' => '6281211110001',
                'alamat_sekretariat' => 'Jl. Melati No. 12, Blok A',
                'jumlah_kk' => 68,
                'jumlah_jiwa' => 234,
                'jumlah_laki' => 115,
                'jumlah_perempuan' => 119,
                'is_active' => true,
            ],
            [
                'nomor_rt' => '02',
                'nama_rt' => 'RT 02 / RW 01',
                'ketua_rt_nama' => 'Hendra Wijaya',
                'ketua_rt_telepon' => '6281211110002',
                'alamat_sekretariat' => 'Jl. Melati No. 28, Blok B',
                'jumlah_kk' => 74,
                'jumlah_jiwa' => 256,
                'jumlah_laki' => 130,
                'jumlah_perempuan' => 126,
                'is_active' => true,
            ],
            [
                'nomor_rt' => '03',
                'nama_rt' => 'RT 03 / RW 01',
                'ketua_rt_nama' => 'Siti Aminah',
                'ketua_rt_telepon' => '6281211110003',
                'alamat_sekretariat' => 'Jl. Kenanga No. 05, Blok C',
                'jumlah_kk' => 62,
                'jumlah_jiwa' => 210,
                'jumlah_laki' => 102,
                'jumlah_perempuan' => 108,
                'is_active' => true,
            ],
            [
                'nomor_rt' => '04',
                'nama_rt' => 'RT 04 / RW 01',
                'ketua_rt_nama' => 'Agus Priyanto',
                'ketua_rt_telepon' => '6281211110004',
                'alamat_sekretariat' => 'Jl. Mawar No. 19, Blok D',
                'jumlah_kk' => 81,
                'jumlah_jiwa' => 289,
                'jumlah_laki' => 146,
                'jumlah_perempuan' => 143,
                'is_active' => true,
            ],
            [
                'nomor_rt' => '05',
                'nama_rt' => 'RT 05 / RW 01',
                'ketua_rt_nama' => 'Dedi Kurniawan',
                'ketua_rt_telepon' => '6281211110005',
                'alamat_sekretariat' => 'Jl. Anggrek No. 07, Blok E',
                'jumlah_kk' => 59,
                'jumlah_jiwa' => 198,
                'jumlah_laki' => 97,
                'jumlah_perempuan' => 101,
                'is_active' => true,
            ],
        ];

        foreach ($daftarRt as $item) {
            Rt::query()->updateOrCreate(
                ['nomor_rt' => $item['nomor_rt']],
                $item
            );
        }
    }
}
