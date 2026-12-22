<?php

namespace App\Exports;

use App\Models\Rt;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UsulanExcelExporter
{
    /**
     * Hasilkan file Excel (.xlsx) sementara sesuai format:
     * - jenis = 'musrenbang' -> Form 2.3 (Lampiran Berita Acara Rembug RW)
     * - jenis = 'rtb'        -> Form 1.3 (Lampiran Berita Acara Rembug RT)
     */
    public function exportToTempFile(
        string $jenisUsulan,
        Collection $usulans,
        array $settings = [],
        ?Rt $filterRt = null
    ): string {
        $isRtb = $jenisUsulan === 'rtb';
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle($isRtb ? 'Form 1.3' : 'Form 2.3');
        $sheet->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setFitToWidth(1)
            ->setFitToHeight(0);

        $rwNomor = '01';
        $wilayah = trim((string) ($settings['wilayah_label'] ?? 'Kelurahan Pandanwangi'));
        $kelurahan = preg_replace('/^\s*Kel(?:urahan)?\.?\s+/i', '', $wilayah) ?: 'Pandanwangi';
        $kecamatan = 'Blimbing';
        $kota = 'Kota Malang';
        $kotaShort = 'Malang';

        $rtDisplay = $this->resolveRtDisplay($usulans, $filterRt);
        $rwDigits = str_pad(preg_replace('/\D/', '', $rwNomor) ?: '1', 3, '0', STR_PAD_LEFT);

        // Lebar kolom identik dengan template Form 2.3 & Form 1.3
        $colWidths = [
            'A' => 10,
            'B' => 25,
            'C' => 30,
            'D' => 8,
            'E' => 10,
            'F' => 16,
            'G' => 16,
            'H' => 18,
            'I' => 30,
            'J' => 25,
            'K' => 20,
        ];
        foreach ($colWidths as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }

        // Baris 1: Judul Form
        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', $isRtb
            ? 'Form 1.3 (Lampiran Berita Acara Rembug RT)'
            : 'Form 2.3 (Lampiran Berita Acara Rembug RW)');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(10);
        $sheet->getRowDimension(1)->setRowHeight(22);

        // Baris 2: Judul Rekapitulasi
        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue('A2', "REKAPITULASI DAFTAR USULAN\nMUSRENBANG");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_BOTTOM)
            ->setWrapText(true);
        $sheet->getRowDimension(2)->setRowHeight(38);

        // Baris 3-6: Identitas Wilayah
        if ($isRtb) {
            $sheet->mergeCells('A3:B3');
            $sheet->setCellValue('A3', 'RT : ' . $rtDisplay);
            $sheet->mergeCells('C3:D3');
            $sheet->setCellValue('C3', 'RW : ' . $rwNomor);
        } else {
            $sheet->mergeCells('A3:E3');
            $sheet->setCellValue('A3', 'RW : ' . $rwNomor);
        }

        $sheet->mergeCells('A4:E4')->setCellValue('A4', 'Kelurahan : ' . $kelurahan);
        $sheet->mergeCells('A5:E5')->setCellValue('A5', 'Kecamatan : ' . $kecamatan);
        $sheet->mergeCells('A6:E6')->setCellValue('A6', 'Kota : ' . $kota);

        // Baris 9-10: Header Tabel
        $headers = [
            'A' => "No.\n(Prioritas)",
            'B' => 'Permasalahan',
            'C' => 'Uraian Usulan',
            'D' => 'Volume',
            'E' => 'Satuan',
            'F' => 'Harga per Satuan',
            'G' => 'Subtotal Biaya',
            'H' => 'Kelompok Sasaran',
            'I' => 'Alamat Lengkap/Lokasi',
            'J' => 'Perangkat Daerah Pengampu',
            'K' => 'Keterangan',
        ];
        foreach ($headers as $col => $title) {
            $idx = Coordinate::columnIndexFromString($col);
            $sheet->setCellValue("{$col}9", $title);
            $sheet->setCellValue("{$col}10", "({$idx})");
        }

        $sheet->getRowDimension(9)->setRowHeight(48);
        $sheet->getRowDimension(10)->setRowHeight(18);
        $sheet->getStyle('A9:K10')->applyFromArray([
            'font' => ['name' => 'Arial', 'size' => 10, 'bold' => true],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
            ],
        ]);

        // Freeze baris header dan 3 kolom awal
        $sheet->freezePane('D11');

        // Baris Data
        $firstDataRow = 11;
        $currentRow = $firstDataRow;
        $numFmt = $isRtb ? '#,##0.00' : '#,##0';

        foreach ($usulans as $usulan) {
            $permasalahan = trim((string) $usulan->permasalahan);
            if ($isRtb && $usulan->rt && !preg_match('/^RT\d+/i', $permasalahan)) {
                $rtDigits = str_pad(preg_replace('/\D/', '', (string) $usulan->rt->nomor_rt) ?: '1', 3, '0', STR_PAD_LEFT);
                $permasalahan = "RT{$rtDigits} RW{$rwDigits}_{$permasalahan}";
            }

            $sheet->setCellValue("A{$currentRow}", (int) $usulan->prioritas);
            $sheet->setCellValueExplicit("B{$currentRow}", $permasalahan, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("C{$currentRow}", $usulan->excel_uraian, DataType::TYPE_STRING);
            $sheet->setCellValue("D{$currentRow}", (float) $usulan->volume);
            $sheet->setCellValueExplicit("E{$currentRow}", (string) $usulan->satuan, DataType::TYPE_STRING);
            $sheet->setCellValue("F{$currentRow}", (float) $usulan->harga_satuan);
            $sheet->setCellValue("G{$currentRow}", "=D{$currentRow}*F{$currentRow}");
            $sheet->setCellValueExplicit("H{$currentRow}", (string) $usulan->kelompok_sasaran, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("I{$currentRow}", (string) $usulan->alamat_lokasi, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("J{$currentRow}", (string) $usulan->perangkat_daerah, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("K{$currentRow}", (string) ($usulan->keterangan ?? ''), DataType::TYPE_STRING);

            $sheet->getStyle("A{$currentRow}:K{$currentRow}")->applyFromArray([
                'font' => ['name' => 'Arial', 'size' => 10, 'bold' => false],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_TOP,
                    'wrapText' => true,
                ],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                ],
            ]);
            $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("D{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("E{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("F{$currentRow}:G{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("F{$currentRow}:G{$currentRow}")->getNumberFormat()->setFormatCode($numFmt);

            $sheet->getRowDimension($currentRow)->setRowHeight(54);
            $currentRow++;
        }

        // Jika belum ada data, sediakan 1 baris kosong berborder rapi
        if ($usulans->isEmpty()) {
            $sheet->getStyle("A{$currentRow}:K{$currentRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $sheet->getRowDimension($currentRow)->setRowHeight(28);
            $currentRow++;
        }

        $lastDataRow = $currentRow - 1;
        $totalRow = $currentRow;

        // Baris Total Biaya
        $sheet->mergeCells("A{$totalRow}:F{$totalRow}");
        $sheet->setCellValue("A{$totalRow}", 'Total Biaya');
        $sheet->setCellValue(
            "G{$totalRow}",
            $usulans->isNotEmpty() ? "=SUM(G{$firstDataRow}:G{$lastDataRow})" : 0
        );

        $sheet->getStyle("A{$totalRow}:K{$totalRow}")->applyFromArray([
            'font' => ['name' => 'Arial', 'size' => 10, 'bold' => true],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
            ],
        ]);
        $sheet->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("G{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("G{$totalRow}")->getNumberFormat()->setFormatCode($numFmt);
        $sheet->getRowDimension($totalRow)->setRowHeight(22);

        // Blok Tanda Tangan & Persetujuan
        $sigStart = $totalRow + 3;

        $sheet->setCellValue("B{$sigStart}", $isRtb ? 'Ketua RT ' . $rtDisplay : 'Ketua RW ' . $rwNomor);
        $sheet->getStyle("B{$sigStart}")->getFont()->setBold(true);

        $sheet->mergeCells("D{$sigStart}:F{$sigStart}");
        $sheet->setCellValue("D{$sigStart}", $isRtb ? 'Sekretaris RT ' . $rtDisplay : 'Sekretaris RW ' . $rwNomor);
        $sheet->getStyle("D{$sigStart}")->getFont()->setBold(true);

        $sheet->mergeCells("G{$sigStart}:K{$sigStart}");
        $sheet->setCellValue("G{$sigStart}", "{$kotaShort}, ................................");

        $rowSign2 = $sigStart + 1;
        $sheet->mergeCells("G{$rowSign2}:K{$rowSign2}");
        $sheet->setCellValue("G{$rowSign2}", 'Mengetahui dan menyetujui:');

        $rowSign3 = $sigStart + 2;
        $sheet->mergeCells("G{$rowSign3}:H{$rowSign3}")->setCellValue("G{$rowSign3}", 'Nama');
        $sheet->mergeCells("I{$rowSign3}:J{$rowSign3}")->setCellValue("I{$rowSign3}", 'Alamat');
        $sheet->setCellValue("K{$rowSign3}", 'Tanda Tangan');
        $sheet->getRowDimension($rowSign3)->setRowHeight(22);

        for ($i = 1; $i <= 5; $i++) {
            $r = $rowSign3 + $i;
            $sheet->mergeCells("G{$r}:H{$r}")->setCellValue("G{$r}", "{$i}. ................................");
            $sheet->mergeCells("I{$r}:J{$r}")->setCellValue("I{$r}", '................................................');
            $sheet->setCellValue("K{$r}", '........................');
            $sheet->getRowDimension($r)->setRowHeight(22);
        }

        $rowKetuaName = $sigStart + 4;
        $sheet->setCellValue("B{$rowKetuaName}", '(....................)');
        $sheet->mergeCells("D{$rowKetuaName}:F{$rowKetuaName}")->setCellValue("D{$rowKetuaName}", '(....................)');

        $rowMengetahui = $sigStart + 6;
        $sheet->mergeCells("B{$rowMengetahui}:F{$rowMengetahui}")->setCellValue("B{$rowMengetahui}", 'Mengetahui');
        $sheet->getStyle("B{$rowMengetahui}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $rowPejabat = $sigStart + 7;
        $sheet->mergeCells("B{$rowPejabat}:F{$rowPejabat}")
            ->setCellValue("B{$rowPejabat}", $isRtb ? 'Ketua RW ' . $rwNomor : 'Lurah ' . $kelurahan);
        $sheet->getStyle("B{$rowPejabat}")->getFont()->setBold(true);
        $sheet->getStyle("B{$rowPejabat}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $rowPejabatName = $sigStart + 11;
        $sheet->mergeCells("B{$rowPejabatName}:F{$rowPejabatName}")->setCellValue("B{$rowPejabatName}", '(................................)');
        $sheet->getStyle("B{$rowPejabatName}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $tempPath = tempnam(sys_get_temp_dir(), 'usulan_xlsx_') . '.xlsx';
        (new Xlsx($spreadsheet))->save($tempPath);

        return $tempPath;
    }

    /**
     * Hasilkan response download .xlsx siap unduh dan hapus file sementara otomatis.
     */
    public function download(
        string $jenisUsulan,
        Collection $usulans,
        array $settings = [],
        ?Rt $filterRt = null
    ): BinaryFileResponse {
        $tempPath = $this->exportToTempFile($jenisUsulan, $usulans, $settings, $filterRt);
        $timestamp = now()->format('Ymd_His');
        $rtSegment = $filterRt ? ('_RT' . $filterRt->nomor_rt) : '';

        $filename = $jenisUsulan === 'rtb'
            ? "RT_Berkelas_RW01{$rtSegment}_{$timestamp}.xlsx"
            : "Form_2.3_Musrenbang_RW_01{$rtSegment}_{$timestamp}.xlsx";

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    private function resolveRtDisplay(Collection $usulans, ?Rt $filterRt): string
    {
        if ($filterRt) {
            return $filterRt->nomor_rt;
        }

        $uniqueRts = $usulans
            ->map(fn ($item) => $item->rt?->nomor_rt)
            ->filter()
            ->unique()
            ->values();

        if ($uniqueRts->count() === 1) {
            return (string) $uniqueRts->first();
        }

        return $uniqueRts->isEmpty() ? '01' : $uniqueRts->implode(', ');
    }
}
