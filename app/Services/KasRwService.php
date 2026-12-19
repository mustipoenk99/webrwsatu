<?php

namespace App\Services;

use App\Models\KasRw;
use Carbon\Carbon;

class KasRwService
{
    /**
     * Hitung total pemasukan, total pengeluaran, dan saldo terkini kas RW.
     */
    public function getRingkasanSaldo(): array
    {
        $totals = KasRw::query()
            ->verified()
            ->selectRaw("
                COALESCE(SUM(CASE WHEN jenis = 'pemasukan' THEN nominal ELSE 0 END), 0) AS total_pemasukan,
                COALESCE(SUM(CASE WHEN jenis = 'pengeluaran' THEN nominal ELSE 0 END), 0) AS total_pengeluaran
            ")
            ->first();

        $pemasukan = (float) ($totals->total_pemasukan ?? 0);
        $pengeluaran = (float) ($totals->total_pengeluaran ?? 0);

        return [
            'total_pemasukan' => $pemasukan,
            'total_pengeluaran' => $pengeluaran,
            'saldo_akhir' => $pemasukan - $pengeluaran,
        ];
    }

    /**
     * Siapkan data grafik pemasukan & pengeluaran N bulan terakhir untuk Chart.js.
     */
    public function getGrafikBulanan(int $jumlahBulan = 6): array
    {
        $startMonth = Carbon::now()->startOfMonth()->subMonths($jumlahBulan - 1);

        $transaksi = KasRw::query()
            ->verified()
            ->whereDate('tanggal_transaksi', '>=', $startMonth->toDateString())
            ->get(['tanggal_transaksi', 'jenis', 'nominal']);

        $labels = [];
        $pemasukanPerBulan = [];
        $pengeluaranPerBulan = [];

        for ($i = 0; $i < $jumlahBulan; $i++) {
            $bulan = $startMonth->copy()->addMonths($i);
            $key = $bulan->format('Y-m');

            $labels[] = $bulan->translatedFormat('M Y');
            $pemasukanPerBulan[$key] = 0.0;
            $pengeluaranPerBulan[$key] = 0.0;
        }

        foreach ($transaksi as $item) {
            $key = $item->tanggal_transaksi->format('Y-m');
            if (!array_key_exists($key, $pemasukanPerBulan)) {
                continue;
            }

            if ($item->jenis === 'pemasukan') {
                $pemasukanPerBulan[$key] += (float) $item->nominal;
            } else {
                $pengeluaranPerBulan[$key] += (float) $item->nominal;
            }
        }

        return [
            'labels' => $labels,
            'pemasukan' => array_values($pemasukanPerBulan),
            'pengeluaran' => array_values($pengeluaranPerBulan),
        ];
    }
}
