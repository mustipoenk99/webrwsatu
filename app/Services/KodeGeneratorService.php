<?php

namespace App\Services;

use App\Models\KasRw;
use App\Models\LayananSurat;
use App\Models\Pengaduan;
use App\Models\Usulan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class KodeGeneratorService
{
    /**
     * Hasilkan slug unik untuk model Berita, Galeri, atau UMKM.
     */
    public function uniqueSlug(string $modelClass, string $judul, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($judul) ?: 'item';
        $slug = $baseSlug;
        $counter = 1;

        /** @var class-string<Model> $modelClass */
        while (
            $modelClass::query()
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Generate kode tracking unik untuk pengajuan surat warga (contoh: SRT-20261219-A7K2).
     */
    public function kodeTrackingSurat(): string
    {
        do {
            $kode = 'SRT-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
        } while (LayananSurat::withTrashed()->where('kode_tracking', $kode)->exists());

        return $kode;
    }

    /**
     * Generate kode tiket pengaduan warga (contoh: ADU-20261219-M4N8).
     */
    public function kodeTiketPengaduan(): string
    {
        do {
            $kode = 'ADU-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
        } while (Pengaduan::withTrashed()->where('kode_tiket', $kode)->exists());

        return $kode;
    }

    /**
     * Generate kode transaksi kas RW (contoh: KAS-202612-0005).
     */
    public function kodeTransaksiKas(): string
    {
        $prefix = 'KAS-' . now()->format('Ym') . '-';
        $count = KasRw::withTrashed()->where('kode_transaksi', 'like', $prefix . '%')->count() + 1;

        do {
            $kode = $prefix . str_pad((string) $count, 4, '0', STR_PAD_LEFT);
            $count++;
        } while (KasRw::withTrashed()->where('kode_transaksi', $kode)->exists());

        return $kode;
    }

    /**
     * Generate kode unik usulan Musrenbang (MUS-...) atau RT Berkelas (RTB-...).
     */
    public function kodeUsulan(string $jenisUsulan): string
    {
        $tag = $jenisUsulan === 'rtb' ? 'RTB' : 'MUS';
        $prefix = $tag . '-' . now()->format('Ym') . '-';
        $count = Usulan::withTrashed()->where('kode_usulan', 'like', $prefix . '%')->count() + 1;

        do {
            $kode = $prefix . str_pad((string) $count, 4, '0', STR_PAD_LEFT);
            $count++;
        } while (Usulan::withTrashed()->where('kode_usulan', $kode)->exists());

        return $kode;
    }
}
