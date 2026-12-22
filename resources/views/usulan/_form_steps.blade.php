@php
    $selectedJenis = old('jenis_usulan', $usulan?->jenis_usulan ?? $defaultJenis ?? '');
    $selectedRtId = old('rt_id', $usulan?->rt_id ?? ($user?->rt_id ?? ''));
    $selectedKamusId = old('kamus_usulan_id', $usulan?->kamus_usulan_id ?? '');
    $selectedPd = old('perangkat_daerah', $usulan?->perangkat_daerah ?? '');
    $selectedUraian = old('uraian_usulan', $usulan?->uraian_usulan ?? '');
    $selectedVolume = old('volume', $usulan?->volume ?? 0);
    $selectedPrioritas = old('prioritas', $usulan?->prioritas ?? 1);
    $selectedSasaran = old('kelompok_sasaran', $usulan?->kelompok_sasaran ?? '');
    $selectedAlamat = old('alamat_lokasi', $usulan?->alamat_lokasi ?? '');
    $selectedPermasalahan = old('permasalahan', $usulan?->permasalahan ?? '');
    $selectedKeterangan = old('keterangan', $usulan?->keterangan ?? '');
    $selectedTahun = old('tahun_usulan', $usulan?->tahun_usulan ?? 2028);
    $lockRt = $user && ($user->isKetuaRt() || $user->isWarga()) && $user->rt_id;
@endphp

<div class="rw-card overflow-hidden border-0 shadow-sm">
    {{-- Header Form ala SIMPAN --}}
    <div class="p-4 border-bottom bg-white">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-3">
                <span class="rw-stat-icon bg-primary-subtle text-primary fs-4">
                    <i class="bi bi-pencil-square"></i>
                </span>
                <div>
                    <h2 class="h5 fw-bold mb-0">Form Usulan Kegiatan</h2>
                    <small class="text-muted">
                        Musrenbang (Kamus Lampiran IA) &amp; RT Berkelas (Kamus Lampiran II) &mdash; {{ $settings['wilayah_label'] ?? 'Kelurahan Pandanwangi' }}
                    </small>
                </div>
            </div>
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                Tahun Anggaran {{ $selectedTahun }}
            </span>
        </div>

        {{-- 3 Progress Segment Langkah 1 - 3 --}}
        <div class="row g-2 mt-3" id="usulan-step-bars">
            <div class="col-4">
                <div class="rounded-pill bg-primary" data-step-bar="1" style="height: 4px;"></div>
            </div>
            <div class="col-4">
                <div class="rounded-pill bg-secondary-subtle" data-step-bar="2" style="height: 4px;"></div>
            </div>
            <div class="col-4">
                <div class="rounded-pill bg-secondary-subtle" data-step-bar="3" style="height: 4px;"></div>
            </div>
        </div>
    </div>

    <div class="p-4 bg-white">
        <div class="alert alert-light border small text-secondary mb-4">
            <i class="bi bi-info-circle-fill text-primary me-1"></i>
            Pembuatan usulan dibuka. Pilih <strong>Musrenbang</strong> (Kamus Lampiran IA) atau <strong>RT Berkelas / RTB</strong> (Kamus Lampiran II), kemudian lengkapi seluruh langkah sesuai data lapangan.
        </div>

        @if($errors->any())
            <div class="alert alert-danger small mb-4">
                <strong>Mohon periksa kembali isian formulir usulan:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" id="form-usulan-kegiatan">
            @csrf
            @if(strtoupper($formMethod ?? 'POST') === 'PUT')
                @method('PUT')
            @endif
            <input type="hidden" name="tahun_usulan" value="{{ $selectedTahun }}">
            <input type="hidden" name="kamus_usulan_id" id="kamus_usulan_id" value="{{ $selectedKamusId }}">

            {{-- LANGKAH 1: JENIS USULAN --}}
            <div class="mb-4 pb-3 border-bottom">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary rounded-circle p-2"><i class="bi bi-tag-fill"></i></span>
                        <h3 class="h6 fw-bold mb-0">Jenis Usulan</h3>
                    </div>
                    <span class="small text-muted fw-semibold">Langkah 1</span>
                </div>

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="jenis_usulan" class="form-label small fw-semibold">
                            <i class="bi bi-list-ul text-primary me-1"></i> Jenis Usulan <span class="text-danger">*</span>
                        </label>
                        <select name="jenis_usulan" id="jenis_usulan" class="form-select @error('jenis_usulan') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis Usulan --</option>
                            <option value="musrenbang" @selected($selectedJenis === 'musrenbang')>
                                Usulan Musrenbang (Kamus Lampiran IA - Form 2.3)
                            </option>
                            <option value="rtb" @selected($selectedJenis === 'rtb')>
                                Usulan RT Berkelas / RTB (Kamus Lampiran II - Form 1.3)
                            </option>
                        </select>
                        <div class="form-text small" id="jenis-usulan-hint">
                            Menentukan daftar Perangkat Daerah, harga satuan kamus, dan format output Excel (Form 2.3 / Form 1.3).
                        </div>
                    </div>

                    <div class="col-md-5">
                        <label for="rt_id" class="form-label small fw-semibold">
                            <i class="bi bi-house-door text-primary me-1"></i> Wilayah RT Pengusul <span class="text-danger">*</span>
                        </label>
                        <select name="rt_id" id="rt_id" class="form-select @error('rt_id') is-invalid @enderror" {{ $lockRt ? 'disabled' : '' }} required>
                            <option value="">-- Pilih RT --</option>
                            @foreach($daftarRt as $rt)
                                <option value="{{ $rt->id }}" @selected((string) $selectedRtId === (string) $rt->id)>
                                    {{ $rt->nama_rt }} ({{ $rt->ketua_rt_nama ?: 'RW 01' }})
                                </option>
                            @endforeach
                        </select>
                        @if($lockRt)
                            <input type="hidden" name="rt_id" value="{{ $user->rt_id }}">
                            <div class="form-text small text-success">
                                <i class="bi bi-lock-fill me-1"></i> Terkunci otomatis ke {{ $user->rt?->nama_rt }}.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- LANGKAH 2: DETAIL USULAN --}}
            <div class="mb-4 pb-3 border-bottom">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary rounded-circle p-2"><i class="bi bi-file-earmark-text-fill"></i></span>
                        <h3 class="h6 fw-bold mb-0">Detail Usulan</h3>
                    </div>
                    <span class="small text-muted fw-semibold">Langkah 2</span>
                </div>

                <div class="mb-3">
                    <label for="perangkat_daerah_select" class="form-label small fw-semibold">
                        <i class="bi bi-building text-primary me-1"></i> Perangkat Daerah <span class="text-danger">*</span>
                    </label>
                    <select name="perangkat_daerah" id="perangkat_daerah_select" class="form-select @error('perangkat_daerah') is-invalid @enderror" required>
                        <option value="">-- Pilih Perangkat Daerah --</option>
                    </select>
                    <div class="form-text small" id="pd-helper-text">
                        <i class="bi bi-info-circle me-1"></i> Pilih jenis usulan terlebih dahulu.
                    </div>
                </div>

                <div class="mb-3 position-relative">
                    <label for="uraian_search" class="form-label small fw-semibold">
                        <i class="bi bi-pencil text-primary me-1"></i> Uraian Usulan <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input
                            type="text"
                            id="uraian_search"
                            name="uraian_usulan"
                            value="{{ $selectedUraian }}"
                            class="form-control @error('kamus_usulan_id') is-invalid @enderror"
                            placeholder="Ketik untuk mencari uraian atau klik untuk melihat daftar..."
                            autocomplete="off"
                            required
                        >
                        <button class="btn btn-outline-secondary" type="button" id="btn-clear-kamus" title="Reset pilihan uraian">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    <div class="form-text small">
                        <i class="bi bi-search me-1"></i> Ketik nama kegiatan atau pilih dari daftar Kamus Usulan.
                    </div>

                    {{-- Panel Hasil Pencarian Uraian --}}
                    <div
                        id="uraian_dropdown"
                        class="list-group position-absolute w-100 shadow-lg border mt-1 d-none"
                        style="z-index: 1050; max-height: 290px; overflow-y: auto;"
                    ></div>
                </div>

                <div class="mb-3">
                    <label for="kamus_definisi" class="form-label small fw-semibold">
                        <i class="bi bi-book text-primary me-1"></i> Definisi &amp; Ketentuan Teknis
                    </label>
                    <textarea id="kamus_definisi" class="form-control bg-light small" rows="3" readonly placeholder="Pilih uraian untuk melihat definisi"></textarea>
                    <div class="small text-muted mt-1 d-none" id="kamus-meta-badge"></div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="kamus_satuan" class="form-label small fw-semibold">
                            <i class="bi bi-rulers text-primary me-1"></i> Satuan
                        </label>
                        <input type="text" id="kamus_satuan" name="satuan" value="{{ old('satuan', $usulan?->satuan ?? '—') }}" class="form-control bg-light fw-semibold" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="kamus_harga_display" class="form-label small fw-semibold">
                            <i class="bi bi-cash-stack text-primary me-1"></i> Harga Satuan
                        </label>
                        <input type="text" id="kamus_harga_display" class="form-control bg-light fw-semibold" value="—" readonly>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="volume_input" class="form-label small fw-semibold">
                            <i class="bi bi-box-seam text-primary me-1"></i> Volume <span class="text-danger">*</span>
                        </label>
                        <input
                            type="number"
                            name="volume"
                            id="volume_input"
                            value="{{ $selectedVolume }}"
                            step="0.01"
                            min="0.01"
                            max="9999999"
                            class="form-control @error('volume') is-invalid @enderror"
                            required
                        >
                    </div>
                    <div class="col-md-6">
                        <label for="subtotal_display" class="form-label small fw-semibold">
                            <i class="bi bi-calculator text-primary me-1"></i> Subtotal Biaya
                        </label>
                        <input type="text" id="subtotal_display" class="form-control bg-success-subtle text-success fw-bold" value="Rp 0" readonly>
                    </div>
                </div>

                {{-- Indikator Pagu Nominal Real-time --}}
                <div id="pagu-info-box" class="alert alert-light border small py-2 px-3 mb-3 d-none">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span id="pagu-info-title" class="fw-semibold text-dark"></span>
                        <span id="pagu-info-remaining" class="fw-bold text-success"></span>
                    </div>
                    <div id="pagu-info-detail" class="text-muted mt-1" style="font-size: 0.8rem;"></div>
                </div>

                <div>
                    <label for="permasalahan" class="form-label small fw-semibold">
                        <i class="bi bi-exclamation-triangle text-primary me-1"></i> Permasalahan <span class="text-danger">*</span>
                    </label>
                    <textarea
                        name="permasalahan"
                        id="permasalahan"
                        rows="3"
                        maxlength="500"
                        class="form-control @error('permasalahan') is-invalid @enderror"
                        placeholder="Jelaskan permasalahan yang terjadi di lapangan..."
                        required
                    >{{ $selectedPermasalahan }}</textarea>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <small class="text-muted">Ringkas, jelas, dan mencerminkan kondisi eksisting lokasi.</small>
                        <small class="text-muted fw-semibold"><span id="permasalahan-count">0</span> / 500</small>
                    </div>
                </div>
            </div>

            {{-- LANGKAH 3: LOKASI & LAMPIRAN --}}
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary rounded-circle p-2"><i class="bi bi-geo-alt-fill"></i></span>
                        <h3 class="h6 fw-bold mb-0">Lokasi &amp; Lampiran</h3>
                    </div>
                    <span class="small text-muted fw-semibold">Langkah 3</span>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="prioritas" class="form-label small fw-semibold">
                            <i class="bi bi-sort-numeric-down text-primary me-1"></i> Urutan Prioritas <span class="text-danger">*</span>
                        </label>
                        <input
                            type="number"
                            name="prioritas"
                            id="prioritas"
                            value="{{ $selectedPrioritas }}"
                            min="1"
                            max="999"
                            class="form-control @error('prioritas') is-invalid @enderror"
                            required
                        >
                        <div class="form-text small">Peringkat prioritas (1 = paling mendesak) di Form 2.3 / 1.3.</div>
                    </div>

                    <div class="col-md-8">
                        <label for="kelompok_sasaran" class="form-label small fw-semibold">
                            <i class="bi bi-people text-primary me-1"></i> Kelompok Sasaran <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="kelompok_sasaran"
                            id="kelompok_sasaran"
                            value="{{ $selectedSasaran }}"
                            maxlength="180"
                            class="form-control @error('kelompok_sasaran') is-invalid @enderror"
                            placeholder="Contoh: Warga RT 01 RW 01 / Kader Posyandu / Pelaku UMKM"
                            required
                        >
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat_lokasi" class="form-label small fw-semibold">
                        <i class="bi bi-signpost-split text-primary me-1"></i> Alamat Lengkap / Lokasi Kegiatan <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        name="alamat_lokasi"
                        id="alamat_lokasi"
                        value="{{ $selectedAlamat }}"
                        maxlength="255"
                        class="form-control @error('alamat_lokasi') is-invalid @enderror"
                        placeholder="Contoh: Jl. LA Sucipto Gg. Melati RT 01 RW 01 Kel. Pandanwangi"
                        required
                    >
                </div>

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="keterangan" class="form-label small fw-semibold">
                            <i class="bi bi-card-text text-primary me-1"></i> Keterangan Tambahan (Opsional)
                        </label>
                        <textarea
                            name="keterangan"
                            id="keterangan"
                            rows="2"
                            maxlength="1000"
                            class="form-control @error('keterangan') is-invalid @enderror"
                            placeholder="Catatan teknis, kesiapan lahan/PSU, atau informasi pendukung..."
                        >{{ $selectedKeterangan }}</textarea>
                    </div>

                    <div class="col-md-5">
                        <label for="lampiran_foto" class="form-label small fw-semibold">
                            <i class="bi bi-camera text-primary me-1"></i> Foto Lokasi / Lampiran (Opsional)
                        </label>
                        <input
                            type="file"
                            name="lampiran_foto"
                            id="lampiran_foto"
                            accept=".jpg,.jpeg,.png,.webp,.pdf"
                            class="form-control @error('lampiran_foto') is-invalid @enderror"
                        >
                        <div class="form-text small">Format JPG/PNG/WEBP/PDF maksimal 3 MB.</div>
                        @if(!empty($usulan?->lampiran_foto))
                            <div class="mt-1 small">
                                <a href="{{ \App\Services\SettingService::resolvePublicImageUrl($usulan->lampiran_foto) }}" target="_blank" rel="noopener noreferrer">
                                    <i class="bi bi-paperclip"></i> Lihat lampiran tersimpan
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
                @if(!empty($cancelUrl))
                    <a href="{{ $cancelUrl }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                @else
                    <span class="small text-muted">Pastikan data sesuai hasil musyawarah RT / Rembug RW.</span>
                @endif

                <button type="submit" class="btn btn-rw-primary px-4">
                    <i class="bi bi-send-check me-1"></i> {{ $submitLabel ?? 'Simpan Usulan Kegiatan' }}
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
@php
    $paguData = $paguSummary ?? \App\Models\Usulan::paguSummaryPayload((int) $selectedTahun, $usulan?->id);
@endphp
<script>
document.addEventListener('DOMContentLoaded', () => {
    const kamusData = @json($kamusItems);
    const paguSummary = @json($paguData);
    const initialKamusId = @json((string) $selectedKamusId);
    const initialPd = @json((string) $selectedPd);

    const jenisEl = document.getElementById('jenis_usulan');
    const pdEl = document.getElementById('perangkat_daerah_select');
    const pdHelper = document.getElementById('pd-helper-text');
    const uraianEl = document.getElementById('uraian_search');
    const dropdownEl = document.getElementById('uraian_dropdown');
    const kamusIdEl = document.getElementById('kamus_usulan_id');
    const definisiEl = document.getElementById('kamus_definisi');
    const metaBadgeEl = document.getElementById('kamus-meta-badge');
    const satuanEl = document.getElementById('kamus_satuan');
    const hargaEl = document.getElementById('kamus_harga_display');
    const volumeEl = document.getElementById('volume_input');
    const subtotalEl = document.getElementById('subtotal_display');
    const paguBoxEl = document.getElementById('pagu-info-box');
    const paguTitleEl = document.getElementById('pagu-info-title');
    const paguRemainingEl = document.getElementById('pagu-info-remaining');
    const paguDetailEl = document.getElementById('pagu-info-detail');
    const rtSelectEl = document.getElementById('rt_id');
    const masalahEl = document.getElementById('permasalahan');
    const masalahCountEl = document.getElementById('permasalahan-count');
    const alamatEl = document.getElementById('alamat_lokasi');
    const clearBtn = document.getElementById('btn-clear-kamus');

    if (!jenisEl || !pdEl || !uraianEl) return;

    let selectedItem = kamusData.find(item => String(item.id) === initialKamusId) || null;

    const formatRupiah = (amount) => {
        const num = Number(amount || 0);
        return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(num);
    };

    const updateStepBars = () => {
        const step1Ok = jenisEl.value !== '' && document.getElementById('rt_id').value !== '';
        const step2Ok = kamusIdEl.value !== '' && Number(volumeEl.value) > 0 && masalahEl.value.trim().length >= 5;
        const step3Ok = document.getElementById('kelompok_sasaran').value.trim() !== '' && alamatEl.value.trim() !== '';

        document.querySelector('[data-step-bar="1"]').className = 'rounded-pill ' + (step1Ok ? 'bg-success' : 'bg-primary');
        document.querySelector('[data-step-bar="2"]').className = 'rounded-pill ' + (step2Ok ? 'bg-success' : (step1Ok ? 'bg-primary' : 'bg-secondary-subtle'));
        document.querySelector('[data-step-bar="3"]').className = 'rounded-pill ' + (step3Ok ? 'bg-success' : (step2Ok ? 'bg-primary' : 'bg-secondary-subtle'));
    };

    const getPaguContext = () => {
        const jenis = jenisEl.value;
        if (!jenis) return null;

        const harga = selectedItem ? Number(selectedItem.harga) : 0;
        const vol = Math.max(0, Number(volumeEl.value || 0));
        const subtotal = Math.round(harga * vol * 100) / 100;

        if (jenis === 'rtb') {
            const limit = Number(paguSummary?.rtb?.limit || 50000000);
            const rtId = String(rtSelectEl?.value || '');
            const used = rtId ? Number(paguSummary?.rtb?.used_by_rt?.[rtId] || 0) : 0;
            return {
                jenis,
                scopeLabel: rtId ? 'RT Berkelas (RT Terpilih)' : 'RT Berkelas (per RT)',
                limit,
                used,
                remaining: Math.max(0, limit - used),
                subtotal,
                projected: used + subtotal,
                exceeded: (used + subtotal) > limit,
                rtSelected: rtId !== '',
            };
        }

        const limit = Number(paguSummary?.musrenbang?.limit || 63000000);
        const used = Number(paguSummary?.musrenbang?.used || 0);
        return {
            jenis,
            scopeLabel: 'Musrenbang (Total RW 01)',
            limit,
            used,
            remaining: Math.max(0, limit - used),
            subtotal,
            projected: used + subtotal,
            exceeded: (used + subtotal) > limit,
            rtSelected: true,
        };
    };

    const updatePaguBox = () => {
        const ctx = getPaguContext();
        if (!ctx) {
            paguBoxEl.classList.add('d-none');
            subtotalEl.className = 'form-control bg-success-subtle text-success fw-bold';
            return;
        }

        paguBoxEl.classList.remove('d-none');
        paguTitleEl.textContent = `Batas Pagu ${ctx.scopeLabel}: ${formatRupiah(ctx.limit)}`;

        if (ctx.exceeded) {
            paguBoxEl.className = 'alert alert-danger border small py-2 px-3 mb-3';
            paguRemainingEl.className = 'fw-bold text-danger';
            paguRemainingEl.textContent = `Sisa Pagu: ${formatRupiah(ctx.remaining)}`;
            paguDetailEl.textContent = `Melebihi batas! Usulan aktif ${formatRupiah(ctx.used)} + usulan ini ${formatRupiah(ctx.subtotal)} = ${formatRupiah(ctx.projected)} (maksimal ${formatRupiah(ctx.limit)}). Kurangi volume atau pilih kegiatan lain.`;
            subtotalEl.className = 'form-control bg-danger-subtle text-danger fw-bold';
        } else {
            paguBoxEl.className = 'alert alert-light border small py-2 px-3 mb-3';
            paguRemainingEl.className = 'fw-bold text-success';
            paguRemainingEl.textContent = `Sisa Pagu: ${formatRupiah(ctx.remaining)}`;
            paguDetailEl.textContent = ctx.jenis === 'rtb' && !ctx.rtSelected
                ? 'Pilih Wilayah RT Pengusul untuk melihat pemakaian pagu RT tersebut.'
                : `Terpakai aktif: ${formatRupiah(ctx.used)} • Proyeksi setelah simpan: ${formatRupiah(ctx.projected)} / ${formatRupiah(ctx.limit)}.`;
            subtotalEl.className = 'form-control bg-success-subtle text-success fw-bold';
        }
    };

    const updateSubtotal = () => {
        const harga = selectedItem ? Number(selectedItem.harga) : 0;
        const vol = Math.max(0, Number(volumeEl.value || 0));
        subtotalEl.value = formatRupiah(harga * vol);
        updatePaguBox();
        updateStepBars();
    };

    const applyKamusItem = (item) => {
        selectedItem = item;
        if (!item) {
            kamusIdEl.value = '';
            definisiEl.value = '';
            metaBadgeEl.classList.add('d-none');
            metaBadgeEl.textContent = '';
            satuanEl.value = '—';
            hargaEl.value = '—';
            updateSubtotal();
            return;
        }

        kamusIdEl.value = item.id;
        uraianEl.value = item.uraian;
        definisiEl.value = item.definisi || '-';
        satuanEl.value = item.satuan || '-';
        hargaEl.value = formatRupiah(item.harga);
        metaBadgeEl.classList.remove('d-none');
        metaBadgeEl.textContent = `${item.lampiran} • Tema ${item.tema_no || '-'}: ${item.tema_kamus} • Kode Sub Kegiatan: ${item.sub_kegiatan}`;
        updateSubtotal();
    };

    const getByJenis = () => {
        const jenis = jenisEl.value;
        if (!jenis) return [];
        return kamusData.filter(item => item.jenis_usulan === jenis);
    };

    const populatePerangkatDaerah = (preferredPd = '') => {
        const byJenis = getByJenis();
        const uniquePds = [...new Set(byJenis.map(item => item.pd))].sort((a, b) => a.localeCompare(b, 'id'));

        pdEl.innerHTML = '<option value="">-- Pilih Perangkat Daerah --</option>';
        uniquePds.forEach(pd => {
            const opt = document.createElement('option');
            opt.value = pd;
            opt.textContent = pd;
            if (pd === preferredPd) opt.selected = true;
            pdEl.appendChild(opt);
        });

        const hasJenis = jenisEl.value !== '';
        pdEl.disabled = !hasJenis;
        uraianEl.disabled = !hasJenis;
        pdHelper.innerHTML = hasJenis
            ? `<i class="bi bi-check-circle text-success me-1"></i> Ditemukan ${uniquePds.length} Perangkat Daerah (${byJenis.length} item kamus tersedia).`
            : '<i class="bi bi-info-circle me-1"></i> Pilih jenis usulan terlebih dahulu.';
    };

    const renderDropdown = (filterText = '') => {
        const byJenis = getByJenis();
        const selectedPd = pdEl.value;
        const q = filterText.trim().toLowerCase();

        const matches = byJenis.filter(item => {
            if (selectedPd && item.pd !== selectedPd) return false;
            if (!q) return true;
            return item.uraian.toLowerCase().includes(q)
                || (item.sub_kegiatan || '').toLowerCase().includes(q)
                || (item.pd || '').toLowerCase().includes(q);
        }).slice(0, 40);

        dropdownEl.innerHTML = '';

        if (matches.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'list-group-item small text-muted';
            empty.textContent = 'Tidak ditemukan uraian kamus yang sesuai filter.';
            dropdownEl.appendChild(empty);
            dropdownEl.classList.remove('d-none');
            return;
        }

        matches.forEach(item => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'list-group-item list-group-item-action py-2 text-start';

            const titleDiv = document.createElement('div');
            titleDiv.className = 'fw-semibold small text-dark';
            titleDiv.textContent = `#${item.no_urut} — ${item.uraian}`;

            const badgeRow = document.createElement('div');
            badgeRow.className = 'd-flex flex-wrap gap-2 mt-1';

            const pdBadge = document.createElement('span');
            pdBadge.className = 'badge bg-primary-subtle text-primary';
            pdBadge.textContent = item.pd;

            const priceBadge = document.createElement('span');
            priceBadge.className = 'badge bg-light text-dark border';
            priceBadge.textContent = `${formatRupiah(item.harga)} / ${item.satuan}`;

            badgeRow.appendChild(pdBadge);
            badgeRow.appendChild(priceBadge);
            btn.appendChild(titleDiv);
            btn.appendChild(badgeRow);

            btn.addEventListener('click', () => {
                if (pdEl.value !== item.pd) {
                    pdEl.value = item.pd;
                }
                applyKamusItem(item);
                dropdownEl.classList.add('d-none');
            });
            dropdownEl.appendChild(btn);
        });

        dropdownEl.classList.remove('d-none');
    };

    jenisEl.addEventListener('change', () => {
        applyKamusItem(null);
        uraianEl.value = '';
        populatePerangkatDaerah('');
        dropdownEl.classList.add('d-none');
        updateStepBars();
    });

    pdEl.addEventListener('change', () => {
        if (selectedItem && pdEl.value && selectedItem.pd !== pdEl.value) {
            applyKamusItem(null);
            uraianEl.value = '';
        }
        renderDropdown('');
        updateStepBars();
    });

    uraianEl.addEventListener('focus', () => {
        if (jenisEl.value) {
            renderDropdown(uraianEl.value === selectedItem?.uraian ? '' : uraianEl.value);
        }
    });

    uraianEl.addEventListener('input', () => {
        if (selectedItem && uraianEl.value.trim() !== selectedItem.uraian) {
            kamusIdEl.value = '';
        }
        renderDropdown(uraianEl.value);
    });

    clearBtn.addEventListener('click', () => {
        uraianEl.value = '';
        applyKamusItem(null);
        if (jenisEl.value) renderDropdown('');
        uraianEl.focus();
    });

    document.addEventListener('click', (e) => {
        if (!uraianEl.contains(e.target) && !dropdownEl.contains(e.target) && !clearBtn.contains(e.target)) {
            dropdownEl.classList.add('d-none');
        }
    });

    volumeEl.addEventListener('input', updateSubtotal);
    masalahEl.addEventListener('input', () => {
        masalahCountEl.textContent = String(masalahEl.value.length);
        updateStepBars();
    });
    document.getElementById('rt_id').addEventListener('change', () => {
        updatePaguBox();
        updateStepBars();
    });
    document.getElementById('kelompok_sasaran').addEventListener('input', updateStepBars);
    alamatEl.addEventListener('input', updateStepBars);

    document.getElementById('form-usulan-kegiatan').addEventListener('submit', (e) => {
        if (!kamusIdEl.value) {
            e.preventDefault();
            alert('Silakan pilih salah satu Uraian Usulan dari daftar Kamus Usulan terlebih dahulu.');
            uraianEl.focus();
            renderDropdown(uraianEl.value);
            return;
        }

        const paguCtx = getPaguContext();
        if (paguCtx && paguCtx.exceeded) {
            e.preventDefault();
            alert(`Nominal usulan (${formatRupiah(paguCtx.projected)}) melebihi batas maksimal ${paguCtx.scopeLabel} sebesar ${formatRupiah(paguCtx.limit)}. Sisa pagu tersedia: ${formatRupiah(paguCtx.remaining)}.`);
            volumeEl.focus();
        }
    });

    // Inisialisasi state awal (mode edit atau setelah validation error)
    masalahCountEl.textContent = String(masalahEl.value.length);
    populatePerangkatDaerah(selectedItem ? selectedItem.pd : initialPd);
    if (selectedItem) {
        applyKamusItem(selectedItem);
    } else {
        updateSubtotal();
    }
    updateStepBars();
});
</script>
@endpush
