<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use App\Services\SettingService;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Seed pengaturan awal identitas portal, sambutan Ketua RW, wilayah & kontak.
     */
    public function run(): void
    {
        $adminId = User::query()->where('email', 'admin@rw01.id')->value('id');
        $defaults = SettingService::defaults();

        $items = [
            // Kelompok: Identitas Portal
            ['group' => 'identitas', 'key' => 'site_name', 'label' => 'Nama Platform', 'type' => 'text'],
            ['group' => 'identitas', 'key' => 'wilayah_label', 'label' => 'Kelurahan / Kota', 'type' => 'text'],
            ['group' => 'identitas', 'key' => 'tagline', 'label' => 'Slogan / Tagline RW', 'type' => 'text'],
            ['group' => 'identitas', 'key' => 'hero_title', 'label' => 'Judul Utama Hero Beranda', 'type' => 'text'],
            ['group' => 'identitas', 'key' => 'hero_subtitle', 'label' => 'Subjudul Hero Beranda', 'type' => 'textarea'],
            ['group' => 'identitas', 'key' => 'hero_image', 'label' => 'Foto Latar Hero', 'type' => 'image'],
            ['group' => 'identitas', 'key' => 'logo_path', 'label' => 'Logo Resmi RW 01', 'type' => 'image'],

            // Kelompok: Sambutan Ketua RW
            ['group' => 'sambutan', 'key' => 'ketua_rw_nama', 'label' => 'Nama Ketua RW 01', 'type' => 'text'],
            ['group' => 'sambutan', 'key' => 'ketua_rw_jabatan', 'label' => 'Keterangan Periode Jabatan', 'type' => 'text'],
            ['group' => 'sambutan', 'key' => 'ketua_rw_foto', 'label' => 'Foto Utama Ketua RW 01', 'type' => 'image'],
            ['group' => 'sambutan', 'key' => 'ketua_rw_slides', 'label' => 'Slide Foto Ketua RW 01', 'type' => 'json'],
            ['group' => 'sambutan', 'key' => 'sambutan_judul', 'label' => 'Salam Pembuka Sambutan', 'type' => 'text'],
            ['group' => 'sambutan', 'key' => 'sambutan_teks', 'label' => 'Isi Sambutan Ketua RW', 'type' => 'textarea'],

            // Kelompok: Profil Wilayah & Peta
            ['group' => 'profil_wilayah', 'key' => 'sejarah_rw', 'label' => 'Sejarah Singkat RW 01', 'type' => 'textarea'],
            ['group' => 'profil_wilayah', 'key' => 'visi', 'label' => 'Visi RW 01', 'type' => 'textarea'],
            ['group' => 'profil_wilayah', 'key' => 'misi', 'label' => 'Misi RW 01', 'type' => 'textarea'],
            ['group' => 'profil_wilayah', 'key' => 'batas_utara', 'label' => 'Batas Wilayah Utara', 'type' => 'text'],
            ['group' => 'profil_wilayah', 'key' => 'batas_selatan', 'label' => 'Batas Wilayah Selatan', 'type' => 'text'],
            ['group' => 'profil_wilayah', 'key' => 'batas_timur', 'label' => 'Batas Wilayah Timur', 'type' => 'text'],
            ['group' => 'profil_wilayah', 'key' => 'batas_barat', 'label' => 'Batas Wilayah Barat', 'type' => 'text'],
            ['group' => 'profil_wilayah', 'key' => 'google_maps_embed', 'label' => 'URL Embed / Koordinat Google Maps', 'type' => 'url'],
            ['group' => 'profil_wilayah', 'key' => 'google_maps_url', 'label' => 'Tautan Buka Lokasi Google Maps', 'type' => 'url'],

            // Kelompok: Kontak & Sosial Media
            ['group' => 'kontak', 'key' => 'alamat_sekretariat', 'label' => 'Alamat Sekretariat RW 01', 'type' => 'textarea'],
            ['group' => 'kontak', 'key' => 'jam_operasional', 'label' => 'Jam Operasional Layanan', 'type' => 'text'],
            ['group' => 'kontak', 'key' => 'whatsapp_layanan', 'label' => 'Nomor WhatsApp Layanan (628xxx)', 'type' => 'phone'],
            ['group' => 'kontak', 'key' => 'email_resmi', 'label' => 'Email Resmi RW 01', 'type' => 'email'],
            ['group' => 'sosial_media', 'key' => 'instagram_url', 'label' => 'Tautan Instagram', 'type' => 'url'],
            ['group' => 'sosial_media', 'key' => 'facebook_url', 'label' => 'Tautan Facebook', 'type' => 'url'],
            ['group' => 'sosial_media', 'key' => 'youtube_url', 'label' => 'Tautan YouTube', 'type' => 'url'],
        ];

        foreach ($items as $item) {
            Setting::query()->updateOrCreate(
                ['key' => $item['key']],
                [
                    'group' => $item['group'],
                    'label' => $item['label'],
                    'value' => $defaults[$item['key']] ?? '',
                    'type' => $item['type'],
                    'is_public' => true,
                    'updated_by' => $adminId,
                ]
            );
        }

        app(SettingService::class)->clearCache();
    }
}
