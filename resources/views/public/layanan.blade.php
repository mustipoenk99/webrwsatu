@extends('layouts.app')

@section('title', 'Layanan Surat & Pengaduan - ' . ($settings['site_name'] ?? 'Portal Resmi RW 01'))

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <span class="rw-section-badge mb-2"><i class="bi bi-clipboard2-check"></i> Pelayanan Terpadu</span>
        <h1 class="rw-section-title h2">Layanan Surat &amp; Aspirasi Warga</h1>
        <p class="text-muted small mb-0">Ajukan dan cetak Surat Pengantar, Surat Keterangan, atau Surat Keterangan Kematian secara online.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger small mb-4">
            <strong>Mohon periksa kembali isian formulir:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tracking Status Surat & Pengaduan --}}
    <div id="tracking-surat" class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="rw-card p-4 h-100 border-start border-4 border-success">
                <h2 class="h5 fw-bold mb-2">Lacak Status Pengajuan Surat</h2>
                <form method="GET" action="{{ route('public.layanan') }}#tracking-surat" class="row g-2 align-items-center">
                    <div class="col-8">
                        <input type="text" name="kode_tracking" value="{{ $trackingCode }}" class="form-control" placeholder="Kode: SRT-20261219-RT01" required>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-rw-primary w-100"><i class="bi bi-search me-1"></i> Cek</button>
                    </div>
                </form>

                @if($trackingCode !== '')
                    <div class="mt-3 pt-3 border-top">
                        @if($hasilTracking)
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-bold">{{ $hasilTracking->jenis_surat_label }} ({{ $hasilTracking->kode_tracking }})</div>
                                    <small class="text-muted">Pemohon: {{ $hasilTracking->nama_pemohon }} &bull; {{ $hasilTracking->rt?->nama_rt }}</small>
                                </div>
                                <span class="badge {{ $hasilTracking->status_badge_class }} px-3 py-2">{{ $hasilTracking->status_label }}</span>
                            </div>
                            @if($hasilTracking->catatan_verifikasi)
                                <div class="alert alert-light border mt-2 mb-0 small">
                                    <strong>Catatan Petugas:</strong> {{ $hasilTracking->catatan_verifikasi }}
                                </div>
                            @endif
                        @else
                            <div class="alert alert-warning mb-0 small">Kode tracking <strong>{{ $trackingCode }}</strong> tidak ditemukan.</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-6">
            <div class="rw-card p-4 h-100 border-start border-4 border-primary">
                <h2 class="h5 fw-bold mb-2">Lacak Tiket Pengaduan Warga</h2>
                <form method="GET" action="{{ route('public.layanan') }}#tracking-surat" class="row g-2 align-items-center">
                    <div class="col-8">
                        <input type="text" name="kode_tiket" value="{{ $tiketCode }}" class="form-control" placeholder="Kode: ADU-20261218-LP01" required>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-outline-primary w-100"><i class="bi bi-search me-1"></i> Cek</button>
                    </div>
                </form>

                @if($tiketCode !== '')
                    <div class="mt-3 pt-3 border-top">
                        @if($hasilTiket)
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-bold">{{ $hasilTiket->judul }}</div>
                                    <small class="text-muted">{{ $hasilTiket->kode_tiket }} &bull; {{ $hasilTiket->kategori_label }}</small>
                                </div>
                                <span class="badge bg-primary-subtle text-primary px-3 py-2">{{ $hasilTiket->status_label }}</span>
                            </div>
                            @if($hasilTiket->tanggapan_pengurus)
                                <div class="alert alert-light border mt-2 mb-0 small">
                                    <strong>Tanggapan Pengurus:</strong> {{ $hasilTiket->tanggapan_pengurus }}
                                </div>
                            @endif
                        @else
                            <div class="alert alert-warning mb-0 small">Kode tiket <strong>{{ $tiketCode }}</strong> tidak ditemukan.</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Riwayat Pengajuan Surat Warga Terdaftar + Tombol Cetak --}}
    @auth
        <div id="riwayat-surat" class="rw-card p-4 mb-5 border-top border-4 border-success">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-0">Riwayat &amp; Cetak Surat Saya</h2>
                    <small class="text-muted">Surat berstatus <strong>Selesai</strong> dapat langsung dicetak atau diunduh dalam format PDF resmi RW 01.</small>
                </div>
                <span class="badge bg-success-subtle text-success px-3 py-2">
                    <i class="bi bi-person-check me-1"></i> {{ auth()->user()->name }}
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode &amp; Tanggal</th>
                            <th>Jenis Surat</th>
                            <th>Nomor Surat</th>
                            <th>Status</th>
                            <th class="text-end">Cetak / PDF</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratSaya as $item)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item->kode_tracking }}</div>
                                    <small class="text-muted">{{ $item->created_at->translatedFormat('d M Y') }}</small>
                                </td>
                                <td>{{ $item->jenis_surat_label }}</td>
                                <td>{{ $item->nomor_surat ?? '-' }}</td>
                                <td><span class="badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span></td>
                                <td class="text-end text-nowrap">
                                    @can('printOwn', $item)
                                        <a href="{{ route('public.layanan.surat.cetak', ['surat' => $item, 'preview' => 1]) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-printer"></i> Pratinjau
                                        </a>
                                        <a href="{{ route('public.layanan.surat.cetak', $item) }}" class="btn btn-sm btn-rw-primary">
                                            <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
                                        </a>
                                    @else
                                        <small class="text-muted">Menunggu pengesahan RW</small>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">Anda belum pernah mengajukan surat. Silakan isi formulir di bawah ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endauth

    <div class="row g-4">
        {{-- Formulir Pengajuan Surat (Wajib Registrasi & Login Warga) --}}
        <div class="col-lg-6" id="form-surat">
            <div class="rw-card p-4 h-100">
                <h2 class="h5 fw-bold mb-2">Entri Pengajuan Surat Online</h2>
                <p class="small text-muted mb-3">Meliputi Surat Pengantar, Surat Keterangan (Domisili/SKTM/Usaha/Kelahiran), dan Surat Keterangan Kematian.</p>

                @if(session('success_surat'))
                    <div class="alert alert-success small">{{ session('success_surat') }}</div>
                @endif

                @guest
                    <div class="bg-light border rounded-4 p-4 text-center my-3">
                        <div class="rw-stat-icon bg-warning-subtle text-warning-emphasis mx-auto mb-3">
                            <i class="bi bi-person-lock"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Wajib Daftar / Masuk Akun Warga Terlebih Dahulu</h3>
                        <p class="small text-muted mb-4">
                            Untuk keamanan data kependudukan dan memudahkan Anda mencetak surat yang telah disahkan,
                            warga diharuskan mendaftarkan akun terlebih dahulu sebelum mengentri permohonan surat.
                        </p>
                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                            <a href="{{ route('register') }}" class="btn btn-rw-primary fw-semibold">
                                <i class="bi bi-person-plus-fill me-1"></i> Daftar Akun Warga
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-rw-outline fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Sudah Punya Akun? Masuk
                            </a>
                        </div>
                    </div>
                @else
                    @php $u = auth()->user(); @endphp
                    <form method="POST" action="{{ route('public.layanan.surat.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Asal RT *</label>
                                <select name="rt_id" class="form-select" required>
                                    <option value="">Pilih RT</option>
                                    @foreach($daftarRt as $rt)
                                        <option value="{{ $rt->id }}" @selected(old('rt_id', $u->rt_id) == $rt->id)>{{ $rt->nama_rt }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Jenis Surat *</label>
                                <select id="jenisSuratSelect" name="jenis_surat" class="form-select" required>
                                    @foreach(\App\Models\LayananSurat::JENIS_LABELS as $k => $lbl)
                                        <option value="{{ $k }}" @selected(old('jenis_surat') == $k)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nama Pemohon / Pelapor *</label>
                                <input type="text" name="nama_pemohon" value="{{ old('nama_pemohon', $u->name) }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">NIK Pemohon (16 Digit) *</label>
                                <input type="text" name="nik_pemohon" value="{{ old('nik_pemohon', $u->nik_plain) }}" maxlength="16" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select">
                                    <option value="">Pilih</option>
                                    <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                                    <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">No. WhatsApp Aktif *</label>
                                <input type="text" name="telepon_pemohon" value="{{ old('telepon_pemohon', $u->phone) }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Dokumen Pendukung (KTP/KK)</label>
                                <input type="file" name="dokumen_pendukung" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Pekerjaan *</label>
                                <input type="text" name="pekerjaan" value="{{ old('pekerjaan') }}" class="form-control @error('pekerjaan') is-invalid @enderror" placeholder="Mis. Karyawan Swasta / Wiraswasta" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Status Pernikahan *</label>
                                <select name="status_pernikahan" class="form-select @error('status_pernikahan') is-invalid @enderror" required>
                                    <option value="">Pilih Status</option>
                                    @foreach(\App\Models\LayananSurat::STATUS_PERNIKAHAN_OPTIONS as $opt)
                                        <option value="{{ $opt }}" @selected(old('status_pernikahan') === $opt)>{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Pendidikan Terakhir *</label>
                                <select name="pendidikan" class="form-select @error('pendidikan') is-invalid @enderror" required>
                                    <option value="">Pilih Pendidikan</option>
                                    @foreach(\App\Models\LayananSurat::PENDIDIKAN_OPTIONS as $opt)
                                        <option value="{{ $opt }}" @selected(old('pendidikan') === $opt)>{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Field Khusus Surat Keterangan / Pengantar --}}
                            <div id="sectionBiodataTambahan" class="col-12">
                                <div class="row g-2 bg-light p-3 rounded-3 border">
                                    <div class="col-12 small fw-bold text-success">Rincian Tambahan (Untuk Surat Pengantar / Surat Keterangan)</div>
                                    <div class="col-md-4">
                                        <input type="text" name="agama" value="{{ old('agama') }}" class="form-control form-control-sm" placeholder="Agama (opsional)">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="nama_usaha" value="{{ old('nama_usaha') }}" class="form-control form-control-sm" placeholder="Nama/Jenis Usaha (jika Surat Usaha)">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="rincian_keterangan" value="{{ old('rincian_keterangan') }}" class="form-control form-control-sm" placeholder="Catatan Domisili / SKTM">
                                    </div>
                                </div>
                            </div>

                            {{-- Field Khusus Surat Keterangan Kematian --}}
                            <div id="sectionSuratKematian" class="col-12 d-none">
                                <div class="row g-2 bg-warning-subtle p-3 rounded-3 border border-warning">
                                    <div class="col-12 small fw-bold text-dark">Data Almarhum / Almarhumah (Khusus Surat Kematian)</div>
                                    <div class="col-md-6">
                                        <input type="text" name="nama_almarhum" value="{{ old('nama_almarhum') }}" class="form-control form-control-sm" placeholder="Nama Lengkap Almarhum/ah *">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="nik_almarhum" value="{{ old('nik_almarhum') }}" maxlength="16" class="form-control form-control-sm" placeholder="NIK Almarhum/ah (16 digit)">
                                    </div>
                                    <div class="col-md-4">
                                        <select name="jenis_kelamin_almarhum" class="form-select form-select-sm">
                                            <option value="">Jenis Kelamin</option>
                                            <option value="L" @selected(old('jenis_kelamin_almarhum') === 'L')>Laki-laki</option>
                                            <option value="P" @selected(old('jenis_kelamin_almarhum') === 'P')>Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" min="0" max="150" name="usia_almarhum" value="{{ old('usia_almarhum') }}" class="form-control form-control-sm" placeholder="Usia (Tahun)">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="hubungan_pelapor" value="{{ old('hubungan_pelapor') }}" class="form-control form-control-sm" placeholder="Hubungan Pelapor">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="tanggal_meninggal" value="{{ old('tanggal_meninggal') }}" class="form-control form-control-sm" placeholder="Hari & Tanggal Meninggal *">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="waktu_meninggal" value="{{ old('waktu_meninggal') }}" class="form-control form-control-sm" placeholder="Waktu Meninggal (mis. 04.30)">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="tempat_meninggal" value="{{ old('tempat_meninggal') }}" class="form-control form-control-sm" placeholder="Tempat Meninggal *">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="sebab_kematian" value="{{ old('sebab_kematian') }}" class="form-control form-control-sm" placeholder="Sebab Kematian">
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Alamat Lengkap *</label>
                                <textarea name="alamat_pemohon" rows="2" class="form-control" required>{{ old('alamat_pemohon', $u->alamat) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Keperluan Surat *</label>
                                <textarea name="keperluan" rows="2" class="form-control" required>{{ old('keperluan') }}</textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-rw-primary w-100 mt-3 fw-semibold">Kirim Pengajuan Surat</button>
                    </form>
                @endguest
            </div>
        </div>

        {{-- Formulir Pengaduan / Aspirasi --}}
        <div class="col-lg-6" id="form-pengaduan">
            <div class="rw-card p-4 h-100">
                <h2 class="h5 fw-bold mb-3">Aspirasi &amp; Pengaduan Lingkungan</h2>
                @if(session('success_aduan'))
                    <div class="alert alert-success small">{{ session('success_aduan') }}</div>
                @endif
                <form method="POST" action="{{ route('public.layanan.aduan.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Pelapor *</label>
                            <input type="text" name="nama_pelapor" value="{{ old('nama_pelapor', auth()->user()?->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">No. HP / WhatsApp</label>
                            <input type="text" name="telepon_pelapor" value="{{ old('telepon_pelapor', auth()->user()?->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Wilayah RT</label>
                            <select name="rt_id" class="form-select">
                                <option value="">Umum / Seluruh RW 01</option>
                                @foreach($daftarRt as $rt)
                                    <option value="{{ $rt->id }}">{{ $rt->nama_rt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori *</label>
                            <select name="kategori" class="form-select" required>
                                @foreach(\App\Models\Pengaduan::KATEGORI_LABELS as $k => $lbl)
                                    <option value="{{ $k }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Judul Laporan *</label>
                            <input type="text" name="judul" value="{{ old('judul') }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Lokasi Kejadian</label>
                            <input type="text" name="lokasi_kejadian" value="{{ old('lokasi_kejadian') }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Isi Laporan / Aspirasi *</label>
                            <textarea name="isi_laporan" rows="3" class="form-control" required>{{ old('isi_laporan') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Foto Kondisi Lapangan (Opsional)</label>
                            <input type="file" name="foto_bukti" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-success fw-semibold w-100 mt-3">Kirim Laporan Warga</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('jenisSuratSelect');
    const kematianBox = document.getElementById('sectionSuratKematian');
    const biodataBox = document.getElementById('sectionBiodataTambahan');
    if (!select || !kematianBox || !biodataBox) return;

    const toggleSections = () => {
        const isKematian = select.value === 'kematian';
        kematianBox.classList.toggle('d-none', !isKematian);
        biodataBox.classList.toggle('d-none', isKematian);
    };

    toggleSections();
    select.addEventListener('change', toggleSections);
});
</script>
@endpush
