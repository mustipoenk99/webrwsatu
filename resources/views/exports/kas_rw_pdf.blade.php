<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transparansi Kas RW 01 - {{ $tahun }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #0f172a; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #0f766e; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 16px; color: #0f766e; }
        .summary { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
        .summary td { border: 1px solid #cbd5e1; padding: 8px; background: #f8fafc; }
        table.ledger { width: 100%; border-collapse: collapse; }
        table.ledger th, table.ledger td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        table.ledger th { background-color: #f1f5f9; }
        .text-right { text-align: right !important; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    @if(!empty($browserPrint))
        <div class="no-print" style="margin-bottom: 12px;">
            <button onclick="window.print()">Cetak / Simpan sebagai PDF</button>
        </div>
    @endif

    <div class="header">
        <h1>LAPORAN TRANSPARANSI KAS RW 01 (TAHUN {{ $tahun }})</h1>
        <p style="margin: 4px 0 0; color: #475569;">Dicetak pada {{ $generatedAt->translatedFormat('d F Y, H:i') }} WIB • Tanpa Data Pribadi Warga</p>
    </div>

    <table class="summary">
        <tr>
            <td><strong>Total Pemasukan:</strong><br>Rp {{ number_format($ringkasan['total_pemasukan'], 0, ',', '.') }}</td>
            <td><strong>Total Pengeluaran:</strong><br>Rp {{ number_format($ringkasan['total_pengeluaran'], 0, ',', '.') }}</td>
            <td><strong>Saldo Kas RW Terkini:</strong><br>Rp {{ number_format($ringkasan['saldo_akhir'], 0, ',', '.') }}</td>
        </tr>
    </table>

    <table class="ledger">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kode</th>
                <th>Kategori &amp; Sumber/Tujuan</th>
                <th>Uraian</th>
                <th>Jenis</th>
                <th class="text-right">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>{{ $row->tanggal_transaksi->format('d/m/Y') }}</td>
                    <td>{{ $row->kode_transaksi }}</td>
                    <td>{{ $row->kategori }} ({{ $row->sumber_atau_tujuan ?? '-' }})</td>
                    <td>{{ $row->uraian }}</td>
                    <td>{{ ucfirst($row->jenis) }}</td>
                    <td class="text-right">{{ number_format((float) $row->nominal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center;">Tidak ada catatan transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
