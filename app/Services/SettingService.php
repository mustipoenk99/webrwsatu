<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SettingService
{
    public const CACHE_KEY = 'rw01_public_settings';

    /**
     * Nilai default aman apabila database belum di-seed atau key belum tersedia.
     */
    public static function defaults(): array
    {
        return [
            'site_name' => 'Portal Resmi RW 01',
            'wilayah_label' => 'Kelurahan Pandanwangi',
            'tagline' => 'Transparan, Guyub, Asri, dan Melayani Warga Sepenuh Hati',
            'hero_title' => 'Membangun Lingkungan RW 01 yang Aman, Asri, dan Transparan',
            'hero_subtitle' => 'Akses layanan administrasi surat pengantar, laporan keuangan kas RW, potensi UMKM warga, serta informasi kegiatan lingkungan secara cepat dan mudah.',
            'hero_image' => 'assets/images/hero-rw01.svg',
            'logo_path' => '',
            'ketua_rw_nama' => 'H. Ahmad Subagyo, S.Sos.',
            'ketua_rw_jabatan' => 'Ketua RW 01 Periode 2024 - 2029',
            'ketua_rw_foto' => 'assets/images/ketua-rw-placeholder.svg',
            'ketua_rw_slides' => json_encode([
                [
                    'path' => 'assets/images/ketua-rw-placeholder.svg',
                    'caption' => 'Potret Resmi Ketua RW 01',
                ],
                [
                    'path' => 'assets/images/ketua-rw-slide-2.svg',
                    'caption' => 'Meninjau Kerja Bakti & Lingkungan Asri',
                ],
                [
                    'path' => 'assets/images/ketua-rw-slide-3.svg',
                    'caption' => 'Musyawarah & Pelayanan Warga RW 01',
                ],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'sambutan_judul' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh & Salam Sejahtera',
            'sambutan_teks' => 'Selamat datang di Portal Informasi Resmi RW 01. Kehadiran platform digital ini merupakan wujud komitmen kami dalam menghadirkan pelayanan administrasi yang lebih cepat, pengelolaan kas RW yang transparan, serta wadah promosi bagi UMKM warga.',
            'sejarah_rw' => 'RW 01 berdiri sejak tahun 1988 sebagai salah satu kawasan pemukiman pelopor kebersihan dan kerukunan warga.',
            'visi' => 'Terwujudnya lingkungan RW 01 yang religius, asri, aman, mandiri secara ekonomi, dan transparan dalam tata kelola warga.',
            'misi' => "1. Meningkatkan kualitas pelayanan administrasi berbasis digital.\n2. Menjaga transparansi dan akuntabilitas keuangan kas RW.\n3. Menggerakkan gotong royong dan kepedulian sosial antarwarga.\n4. Memberdayakan UMKM lokal sebagai penggerak ekonomi lingkungan.",
            'batas_utara' => 'Jalan Raya Utama / RW 02',
            'batas_selatan' => 'Taman Kota & Saluran Sekunder',
            'batas_timur' => 'RW 05 Kelurahan Pandanwangi',
            'batas_barat' => 'Komplek Pendidikan & Masjid Agung',
            'google_maps_embed' => 'https://www.google.com/maps?q=-7.9468995,112.6485981&hl=id&z=16&output=embed',
            'google_maps_url' => 'https://www.google.com/maps/@-7.9468995,112.6485981,15.75z/data=!4m3!11m2!2s0fKEJVYwTIq_N8hWG-mvJw!3e3?entry=ttu&g_ep=EgoyMDI2MTIxNi4wIKXMDSoASAFQAw%3D%3D',
            'alamat_sekretariat' => 'Balai RW 01, Kel. Pandanwangi',
            'jam_operasional' => 'Senin – Sabtu, 08.00 – 16.00 WIB (Pelayanan Online 24 Jam)',
            'whatsapp_layanan' => '6281234567890',
            'email_resmi' => 'sekretariat@rw01pandanwangi.or.id',
            'instagram_url' => 'https://instagram.com/rw01official',
            'facebook_url' => 'https://facebook.com/rw01official',
            'youtube_url' => 'https://youtube.com/@rw01official',
        ];
    }

    /**
     * Ambil seluruh setting publik dengan cache 1 jam agar hemat query.
     */
    public function allPublic(): array
    {
        try {
            $cached = Cache::remember(self::CACHE_KEY, 3600, function () {
                return Setting::query()
                    ->where('is_public', true)
                    ->pluck('value', 'key')
                    ->toArray();
            });

            return array_merge(self::defaults(), array_filter($cached, static fn ($v) => $v !== null && $v !== ''));
        } catch (Throwable) {
            return self::defaults();
        }
    }

    public function get(string $key, ?string $default = null): ?string
    {
        $settings = $this->allPublic();

        return $settings[$key] ?? $default;
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Validasi dan konversi URL Google Maps menjadi URL iframe embed yang aman.
     * Mendukung baik link /maps/embed maupun link koordinat /maps/@lat,lng.
     */
    public static function resolveMapsEmbedUrl(?string $rawUrl): ?string
    {
        $url = trim((string) $rawUrl);
        if ($url === '') {
            return null;
        }

        if (!preg_match('#^https://(www\.google\.com/maps|maps\.google\.com/)#i', $url)) {
            return null;
        }

        if (str_contains($url, '/maps/embed') || str_contains($url, 'output=embed')) {
            return $url;
        }

        if (preg_match('/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $url, $m)) {
            return "https://www.google.com/maps?q={$m[1]},{$m[2]}&hl=id&z=16&output=embed";
        }

        return null;
    }

    /**
     * Validasi URL Google Maps untuk tombol "Buka di Google Maps".
     */
    public static function resolveMapsDirectUrl(?string $rawUrl): ?string
    {
        $url = trim((string) $rawUrl);
        if ($url === '') {
            return null;
        }

        return preg_match('#^https://(www\.google\.com/maps|maps\.google\.com|maps\.app\.goo\.gl)/#i', $url)
            ? $url
            : null;
    }

    /**
     * Resolve path gambar publik dari assets/ atau storage/app/public/.
     */
    public static function resolvePublicImageUrl(?string $path, string $fallback = 'assets/images/ketua-rw-placeholder.svg'): string
    {
        $clean = trim((string) $path);
        if ($clean !== '') {
            if (str_starts_with($clean, 'assets/') && file_exists(public_path($clean))) {
                return asset($clean);
            }
            if (Storage::disk('public')->exists($clean)) {
                return asset('storage/' . $clean);
            }
        }

        return asset($fallback);
    }

    /**
     * Susun daftar slide foto Ketua RW untuk komponen carousel di Beranda.
     *
     * @return array<int, array{path: string, url: string, caption: string}>
     */
    public static function getKetuaRwSlides(array $settings): array
    {
        $slides = [];
        $rawSlides = $settings['ketua_rw_slides'] ?? '';

        if (is_string($rawSlides) && $rawSlides !== '') {
            $decoded = json_decode($rawSlides, true);
            if (is_array($decoded)) {
                foreach ($decoded as $item) {
                    if (!empty($item['path'])) {
                        $slides[] = [
                            'path' => (string) $item['path'],
                            'url' => self::resolvePublicImageUrl((string) $item['path']),
                            'caption' => (string) ($item['caption'] ?? ''),
                        ];
                    }
                }
            }
        }

        // Pastikan foto utama Ketua RW ikut tampil bila diunggah terpisah dan belum ada di daftar slide
        $mainFoto = trim((string) ($settings['ketua_rw_foto'] ?? ''));
        if ($mainFoto !== '') {
            $alreadyExists = collect($slides)->contains(fn ($s) => $s['path'] === $mainFoto);
            if (!$alreadyExists) {
                array_unshift($slides, [
                    'path' => $mainFoto,
                    'url' => self::resolvePublicImageUrl($mainFoto),
                    'caption' => (string) ($settings['ketua_rw_nama'] ?? 'Ketua RW 01'),
                ]);
            }
        }

        if ($slides === []) {
            $slides[] = [
                'path' => 'assets/images/ketua-rw-placeholder.svg',
                'url' => asset('assets/images/ketua-rw-placeholder.svg'),
                'caption' => (string) ($settings['ketua_rw_nama'] ?? 'Ketua RW 01'),
            ];
        }

        return $slides;
    }
}
