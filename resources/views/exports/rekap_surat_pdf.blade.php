<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Pengajuan Surat RW 01</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #0f172a; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #0f766e; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 16px; color: #0f766e; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; }
        .no-print { margin-bottom: 14px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    @if(!empty($browserPrint))
        <div class="no-print">
            <button onclick="window.print()">Cetak / Simpan sebagai PDF</button>
        </div>
    @endif

    <div class="header">
        <h1>REKAPITULASI LAYANAN SURAT PENGANTAR WARGA RW 01</h1>
        <p>Dicetak pada: {{ $generatedAt->translatedFormat('d F Y, H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Tracking</th>
                <th>Tanggal</th>
                <th>RT</th>
                <th>Jenis Surat</th>
                <th>Pemohon</th>
                <th>NIK (Disamarkan)</th>
                <th>Nomor Surat</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->kode_tracking }}</td>
                    <td>{{ $row->created_at?->format('d/m/Y') }}</td>
                    <td>{{ $row->rt?->nama_rt ?? '-' }}</td>
                    <td>{{ $row->jenis_surat_label }}</td>
                    <td>{{ $row->nama_pemohon }}</td>
                    <td>{{ $row->masked_nik }}</td>
                    <td>{{ $row->nomor_surat ?? '-' }}</td>
                    <td>{{ $row->status_label }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align: center;">Tidak ada data pengajuan surat.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
