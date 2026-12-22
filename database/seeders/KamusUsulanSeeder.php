<?php

namespace Database\Seeders;

use App\Models\KamusUsulan;
use Illuminate\Database\Seeder;

class KamusUsulanSeeder extends Seeder
{
    /**
     * Memuat seluruh Kamus Usulan Musrenbang (Lampiran IA, 218 item)
     * dan Kamus Usulan RT Berkelas / RTB (Lampiran II, 40 item).
     */
    public function run(): void
    {
        $sources = [
            [
                'jenis_usulan' => 'musrenbang',
                'lampiran' => 'Lampiran IA',
                'path' => database_path('data/kamus_musrenbang_lampiran_ia.json'),
            ],
            [
                'jenis_usulan' => 'rtb',
                'lampiran' => 'Lampiran II',
                'path' => database_path('data/kamus_rtb_lampiran_ii.json'),
            ],
        ];

        foreach ($sources as $source) {
            if (!is_file($source['path'])) {
                continue;
            }

            $rows = json_decode((string) file_get_contents($source['path']), true);
            if (!is_array($rows)) {
                continue;
            }

            $now = now();
            $payload = [];

            foreach ($rows as $row) {
                $payload[] = [
                    'jenis_usulan' => $source['jenis_usulan'],
                    'lampiran' => $source['lampiran'],
                    'tema_no' => isset($row['tema_no']) ? (string) $row['tema_no'] : null,
                    'tema_kamus' => (string) ($row['tema_kamus'] ?? ''),
                    'program_strategis_nasional' => $row['psn'] ?? null,
                    'dasabakti' => $row['dasabakti'] ?? null,
                    'no_urut' => (int) ($row['no_urut'] ?? 0),
                    'kode_program' => (string) ($row['kode_program'] ?? ''),
                    'program' => (string) ($row['program'] ?? ''),
                    'kode_kegiatan' => (string) ($row['kode_kegiatan'] ?? ''),
                    'kegiatan' => (string) ($row['kegiatan'] ?? ''),
                    'kode_sub_kegiatan' => (string) ($row['kode_sub_kegiatan'] ?? ''),
                    'sub_kegiatan' => (string) ($row['sub_kegiatan'] ?? ''),
                    'uraian' => (string) ($row['uraian'] ?? ''),
                    'definisi_ketentuan' => $row['definisi_ketentuan'] ?? null,
                    'satuan' => (string) ($row['satuan'] ?? '-'),
                    'harga_satuan' => (float) ($row['harga_satuan'] ?? 0),
                    'perangkat_daerah' => (string) ($row['perangkat_daerah'] ?? ''),
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($payload, 50) as $chunk) {
                KamusUsulan::query()->upsert(
                    $chunk,
                    ['jenis_usulan', 'no_urut'],
                    [
                        'lampiran',
                        'tema_no',
                        'tema_kamus',
                        'program_strategis_nasional',
                        'dasabakti',
                        'kode_program',
                        'program',
                        'kode_kegiatan',
                        'kegiatan',
                        'kode_sub_kegiatan',
                        'sub_kegiatan',
                        'uraian',
                        'definisi_ketentuan',
                        'satuan',
                        'harga_satuan',
                        'perangkat_daerah',
                        'is_active',
                        'updated_at',
                    ]
                );
            }
        }
    }
}
