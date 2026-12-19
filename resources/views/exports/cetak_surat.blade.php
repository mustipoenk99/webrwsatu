<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $surat->jenis_surat_label }} - {{ $surat->kode_tracking }}</title>
    <style>
        @page { margin: 20mm 20mm 18mm 20mm; }
        body {
            font-family: DejaVu Serif, Georgia, "Times New Roman", serif;
            font-size: 12px;
            line-height: 1.55;
            color: #0f172a;
            margin: 0;
        }
        .toolbar {
            font-family: DejaVu Sans, Arial, sans-serif;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 10px 14px;
            margin-bottom: 18px;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn-print {
            background: #0f766e;
            color: #fff;
            border: none;
            padding: 7px 14px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .kop {
            text-align: center;
            border-bottom: 3px double #0f172a;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .kop-org {
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin: 0;
        }
        .kop-sub {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 2px 0;
        }
        .kop-addr {
            font-size: 10.5px;
            color: #334155;
            margin: 3px 0 0;
        }
        .doc-title-wrap {
            text-align: center;
            margin: 14px 0 18px;
        }
        .doc-title {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0 0 4px;
        }
        .doc-number {
            font-size: 11.5px;
            margin: 0;
        }
        .draft-note {
            border: 1px dashed #d97706;
            background: #fffbeb;
            color: #92400e;
            padding: 6px 10px;
            font-size: 10.5px;
            margin-bottom: 14px;
            text-align: center;
            font-family: DejaVu Sans, Arial, sans-serif;
        }
        .indent {
            text-align: justify;
            text-indent: 28px;
            margin: 0 0 12px;
        }
        table.bio {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 14px 20px;
        }
        table.bio td {
            padding: 3px 4px;
            vertical-align: top;
        }
        table.bio td.lbl {
            width: 185px;
        }
        table.bio td.sep {
            width: 14px;
            text-align: center;
        }
        table.ttd {
            width: 100%;
            margin-top: 28px;
            border-collapse: collapse;
        }
        table.ttd td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .ttd-space {
            height: 62px;
        }
        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
        }
        .verify-stamp {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9px;
            color: #0f766e;
            margin-top: 4px;
        }
        .doc-footer {
            margin-top: 26px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9.5px;
            color: #475569;
            display: flex;
            justify-content: space-between;
        }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
@php
    $extra = $surat->data_tambahan ?? [];
    $kategoriCetak = $surat->kategori_cetak;
    $wilayah = $settings['wilayah_label'] ?? 'Kelurahan Pandanwangi';
    $tanggalSurat = ($surat->completed_at ?? now())->translatedFormat('d F Y');
    $nomorResmi = $surat->nomor_surat ?: '____ / RW01 / ' . now()->format('m') . ' / ' . now()->format('Y');

    $judulCetak = match ($kategoriCetak) {
        'kematian' => 'SURAT KETERANGAN KEMATIAN',
        default => strtoupper($surat->jenis_surat_label),
    };
@endphp

@if(!empty($browserPrint))
    <div class="toolbar no-print">
        <span>Pratinjau Cetak Resmi &bull; Kode: <strong>{{ $surat->kode_tracking }}</strong></span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>
@endif

<div class="kop">
    <p class="kop-org">PENGURUS RUKUN WARGA 01 (RW 01)</p>
    <p class="kop-sub">{{ strtoupper($wilayah) }} &bull; {{ strtoupper($surat->rt?->nama_rt ?? 'RT 01 / RW 01') }}</p>
    <p class="kop-addr">
        Sekretariat: {{ $settings['alamat_sekretariat'] ?? 'Balai RW 01, Kel. Pandanwangi' }}
        @if(!empty($settings['email_resmi'])) &bull; Email: {{ $settings['email_resmi'] }} @endif
        @if(!empty($settings['whatsapp_layanan'])) &bull; WA: {{ $settings['whatsapp_layanan'] }} @endif
    </p>
</div>

@if($surat->status !== 'selesai')
    <div class="draft-note">
        Dokumen berstatus <strong>{{ $surat->status_label }}</strong> (pratinjau administratif sebelum pengesahan akhir RW).
    </div>
@endif

<div class="doc-title-wrap">
    <p class="doc-title">{{ $judulCetak }}</p>
    <p class="doc-number">Nomor: {{ $nomorResmi }}</p>
</div>

@if($kategoriCetak === 'kematian')
    {{-- =================================================================
         FORMAT 3: SURAT KETERANGAN KEMATIAN
         ================================================================= --}}
    <p class="indent">
        Yang bertanda tangan di bawah ini Pengurus {{ $surat->rt?->nama_rt ?? 'RT 01 / RW 01' }} bersama Ketua RW 01 {{ $wilayah }},
        menerangkan dengan sebenarnya bahwa telah meninggal dunia seorang warga:
    </p>

    <table class="bio">
        <tr>
            <td class="lbl">Nama Lengkap Almarhum/ah</td><td class="sep">:</td>
            <td><strong>{{ $extra['nama_almarhum'] ?? $surat->nama_pemohon }}</strong></td>
        </tr>
        <tr>
            <td class="lbl">NIK Almarhum/ah</td><td class="sep">:</td>
            <td>{{ $extra['nik_almarhum'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Jenis Kelamin / Usia</td><td class="sep">:</td>
            <td>
                {{ ($extra['jenis_kelamin_almarhum'] ?? '') === 'P' ? 'Perempuan' : (($extra['jenis_kelamin_almarhum'] ?? '') === 'L' ? 'Laki-laki' : '-') }}
                @if(!empty($extra['usia_almarhum'])) ({{ $extra['usia_almarhum'] }} Tahun) @endif
            </td>
        </tr>
        <tr>
            <td class="lbl">Hari / Tanggal Meninggal</td><td class="sep">:</td>
            <td>{{ $extra['tanggal_meninggal'] ?? '-' }} @if(!empty($extra['waktu_meninggal'])) Pukul {{ $extra['waktu_meninggal'] }} WIB @endif</td>
        </tr>
        <tr>
            <td class="lbl">Tempat Meninggal</td><td class="sep">:</td>
            <td>{{ $extra['tempat_meninggal'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Sebab Kematian</td><td class="sep">:</td>
            <td>{{ $extra['sebab_kematian'] ?? '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Alamat Terakhir</td><td class="sep">:</td>
            <td>{{ $surat->alamat_pemohon }}</td>
        </tr>
    </table>

    <p class="indent">
        Surat keterangan ini dibuat atas laporan keluarga/pelapor:
    </p>
    <table class="bio">
        <tr><td class="lbl">Nama Pelapor</td><td class="sep">:</td><td><strong>{{ $surat->nama_pemohon }}</strong></td></tr>
        <tr><td class="lbl">NIK Pelapor</td><td class="sep">:</td><td>{{ $surat->nik_plain }}</td></tr>
        @if(!empty($extra['hubungan_pelapor']))
            <tr><td class="lbl">Hubungan dengan Almarhum/ah</td><td class="sep">:</td><td>{{ $extra['hubungan_pelapor'] }}</td></tr>
        @endif
        @if(!empty($extra['pekerjaan']))
            <tr><td class="lbl">Pekerjaan</td><td class="sep">:</td><td>{{ $extra['pekerjaan'] }}</td></tr>
        @endif
        @if(!empty($extra['status_pernikahan']) || !empty($extra['status_perkawinan']))
            <tr><td class="lbl">Status Pernikahan</td><td class="sep">:</td><td>{{ $extra['status_pernikahan'] ?? $extra['status_perkawinan'] }}</td></tr>
        @endif
        @if(!empty($extra['pendidikan']))
            <tr><td class="lbl">Pendidikan Terakhir</td><td class="sep">:</td><td>{{ $extra['pendidikan'] }}</td></tr>
        @endif
        <tr><td class="lbl">Alamat Pelapor</td><td class="sep">:</td><td>{{ $surat->alamat_pemohon }}</td></tr>
        <tr><td class="lbl">Keperluan</td><td class="sep">:</td><td><strong>{{ $surat->keperluan }}</strong></td></tr>
    </table>
@elseif($kategoriCetak === 'keterangan')
    {{-- =================================================================
         FORMAT 2: SURAT KETERANGAN (Domisili, SKTM, Usaha, Kelahiran)
         ================================================================= --}}
    <p class="indent">
        Yang bertanda tangan di bawah ini Ketua {{ $surat->rt?->nama_rt ?? 'RT 01 / RW 01' }} dan Ketua RW 01 {{ $wilayah }},
        dengan ini menerangkan dengan sebenarnya bahwa:
    </p>

    <table class="bio">
        <tr><td class="lbl">Nama Lengkap</td><td class="sep">:</td><td><strong>{{ $surat->nama_pemohon }}</strong></td></tr>
        <tr><td class="lbl">NIK</td><td class="sep">:</td><td>{{ $surat->nik_plain }}</td></tr>
        <tr>
            <td class="lbl">Tempat / Tgl. Lahir</td><td class="sep">:</td>
            <td>{{ $surat->tempat_lahir ?: '-' }}, {{ optional($surat->tanggal_lahir)->translatedFormat('d F Y') ?? '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Jenis Kelamin</td><td class="sep">:</td>
            <td>{{ $surat->jenis_kelamin === 'L' ? 'Laki-laki' : ($surat->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}</td>
        </tr>
        @if(!empty($extra['status_pernikahan']) || !empty($extra['status_perkawinan']))
            <tr><td class="lbl">Status Pernikahan</td><td class="sep">:</td><td>{{ $extra['status_pernikahan'] ?? $extra['status_perkawinan'] }}</td></tr>
        @endif
        @if(!empty($extra['pendidikan']))
            <tr><td class="lbl">Pendidikan</td><td class="sep">:</td><td>{{ $extra['pendidikan'] }}</td></tr>
        @endif
        @if(!empty($extra['pekerjaan']))
            <tr><td class="lbl">Pekerjaan</td><td class="sep">:</td><td>{{ $extra['pekerjaan'] }}</td></tr>
        @endif
        @if(!empty($extra['nama_usaha']))
            <tr><td class="lbl">Nama / Bidang Usaha</td><td class="sep">:</td><td>{{ $extra['nama_usaha'] }}</td></tr>
        @endif
        @if(!empty($extra['rincian_keterangan']))
            <tr><td class="lbl">Keterangan Tambahan</td><td class="sep">:</td><td>{{ $extra['rincian_keterangan'] }}</td></tr>
        @endif
        <tr><td class="lbl">Alamat Domisili</td><td class="sep">:</td><td>{{ $surat->alamat_pemohon }}</td></tr>
        <tr><td class="lbl">Keperluan</td><td class="sep">:</td><td><strong>{{ $surat->keperluan }}</strong></td></tr>
    </table>

    <p class="indent">
        Berdasarkan catatan kependudukan dan pengamatan lingkungan {{ $surat->rt?->nama_rt ?? 'RT 01' }} RW 01 {{ $wilayah }},
        nama tersebut di atas benar berdomisili dan berkelakuan baik di lingkungan kami.
        Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.
    </p>
@else
    {{-- =================================================================
         FORMAT 1: SURAT PENGANTAR (KTP, KK, Nikah, Pengantar Umum)
         ================================================================= --}}
    <p class="indent">
        Yang bertanda tangan di bawah ini Pengurus {{ $surat->rt?->nama_rt ?? 'RT 01 / RW 01' }} dan Ketua RW 01 {{ $wilayah }},
        memberikan surat pengantar kepada warga kami:
    </p>

    <table class="bio">
        <tr><td class="lbl">Nama Lengkap</td><td class="sep">:</td><td><strong>{{ $surat->nama_pemohon }}</strong></td></tr>
        <tr><td class="lbl">NIK</td><td class="sep">:</td><td>{{ $surat->nik_plain }}</td></tr>
        <tr>
            <td class="lbl">Tempat / Tgl. Lahir</td><td class="sep">:</td>
            <td>{{ $surat->tempat_lahir ?: '-' }}, {{ optional($surat->tanggal_lahir)->translatedFormat('d F Y') ?? '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Jenis Kelamin</td><td class="sep">:</td>
            <td>{{ $surat->jenis_kelamin === 'L' ? 'Laki-laki' : ($surat->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}</td>
        </tr>
        @if(!empty($extra['agama']))
            <tr><td class="lbl">Agama</td><td class="sep">:</td><td>{{ $extra['agama'] }}</td></tr>
        @endif
        @if(!empty($extra['status_pernikahan']) || !empty($extra['status_perkawinan']))
            <tr><td class="lbl">Status Pernikahan</td><td class="sep">:</td><td>{{ $extra['status_pernikahan'] ?? $extra['status_perkawinan'] }}</td></tr>
        @endif
        @if(!empty($extra['pendidikan']))
            <tr><td class="lbl">Pendidikan</td><td class="sep">:</td><td>{{ $extra['pendidikan'] }}</td></tr>
        @endif
        @if(!empty($extra['pekerjaan']))
            <tr><td class="lbl">Pekerjaan</td><td class="sep">:</td><td>{{ $extra['pekerjaan'] }}</td></tr>
        @endif
        <tr><td class="lbl">Alamat</td><td class="sep">:</td><td>{{ $surat->alamat_pemohon }}</td></tr>
        <tr><td class="lbl">Maksud / Keperluan</td><td class="sep">:</td><td><strong>{{ $surat->keperluan }}</strong></td></tr>
    </table>

    <p class="indent">
        Demikian surat pengantar ini dibuat untuk pengurusan administrasi lebih lanjut di Kantor {{ $wilayah }} maupun instansi terkait.
        Atas perhatian dan kerja samanya kami ucapkan terima kasih.
    </p>
@endif

<table class="ttd">
    <tr>
        <td>
            <div>Mengetahui,</div>
            <div>Ketua {{ $surat->rt?->nama_rt ?? 'RT' }}</div>
            <div class="ttd-space">
                @if($surat->verified_rt_at)
                    <div class="verify-stamp">[Terverifikasi Digital RT<br>{{ $surat->verified_rt_at->format('d/m/Y H:i') }}]</div>
                @endif
            </div>
            <div class="ttd-name">{{ $surat->rt?->ketua_rt_nama ?? 'Ketua RT' }}</div>
        </td>
        <td>
            <div>{{ $wilayah }}, {{ $tanggalSurat }}</div>
            <div>Ketua RW 01</div>
            <div class="ttd-space">
                @if($surat->status === 'selesai')
                    <div class="verify-stamp">[Disahkan Digital RW 01<br>{{ optional($surat->completed_at)->format('d/m/Y H:i') }}]</div>
                @endif
            </div>
            <div class="ttd-name">{{ $settings['ketua_rw_nama'] ?? 'Ketua RW 01' }}</div>
        </td>
    </tr>
</table>

<div class="doc-footer">
    <span>Kode Tracking: {{ $surat->kode_tracking }}</span>
    <span>Dicetak melalui {{ $settings['site_name'] ?? 'Portal Resmi RW 01' }}</span>
</div>
</body>
</html>
