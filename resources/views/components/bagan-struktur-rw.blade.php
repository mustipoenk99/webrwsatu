@props([
    'ketua' => null,
    'wakil' => null,
    'inti' => collect(),
    'seksi' => collect(),
    'daftarRt' => collect(),
    'pengurusRtMap' => collect(),
    'periode' => '2024 - 2029',
])

<div id="bagan-struktur" class="rw-card p-4 p-lg-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <span class="rw-section-badge mb-2">
                <i class="bi bi-diagram-3-fill"></i> Struktur Organisasi
            </span>
            <h2 class="rw-section-title h3 mb-1">Bagan Struktur KeRWan RW 01</h2>
            <p class="small text-muted mb-0">Periode Bakti {{ $periode }} &bull; Susunan Pengurus RW, Seksi Bidang, dan Wilayah RT</p>
        </div>

        <button type="button" onclick="window.print()" class="btn btn-rw-outline btn-sm d-print-none align-self-start">
            <i class="bi bi-printer me-1"></i> Cetak Bagan
        </button>
    </div>

    <div class="rw-org-chart py-2">
        {{-- TINGKAT 1: KETUA RW 01 --}}
        @if($ketua)
            <div class="text-center">
                <div class="rw-org-node rw-org-node-leader shadow">
                    @if($ketua->foto)
                        <img src="{{ $ketua->foto_url }}" alt="{{ $ketua->nama }}" width="64" height="64" class="rounded-circle object-fit-cover border border-2 border-white mb-2">
                    @else
                        <div class="rounded-circle bg-white bg-opacity-25 text-white fw-bold d-inline-flex align-items-center justify-content-center mb-2" style="width: 56px; height: 56px;">
                            {{ Str::upper(Str::substr($ketua->nama, 0, 2)) }}
                        </div>
                    @endif
                    <div class="small text-uppercase fw-semibold text-white text-opacity-75">{{ $ketua->jabatan }}</div>
                    <h3 class="h6 fw-bold mb-1 text-white">{{ $ketua->nama }}</h3>
                    <span class="badge bg-white bg-opacity-25 text-white fw-normal">Periode {{ $ketua->periode }}</span>
                </div>
            </div>
        @endif

        {{-- TINGKAT 2A: WAKIL KETUA RW 01 (jika ada) --}}
        @if($wakil)
            <div class="rw-org-stem"></div>
            <div class="text-center">
                <div class="rw-org-node rw-org-node-deputy">
                    @if($wakil->foto)
                        <img src="{{ $wakil->foto_url }}" alt="{{ $wakil->nama }}" width="52" height="52" class="rounded-circle object-fit-cover border mb-2">
                    @else
                        <div class="rw-brand-badge mx-auto mb-2" style="width: 44px; height: 44px; font-size: 0.85rem;">
                            {{ Str::upper(Str::substr($wakil->nama, 0, 2)) }}
                        </div>
                    @endif
                    <div class="small fw-semibold text-primary">{{ $wakil->jabatan }}</div>
                    <h3 class="h6 fw-bold mb-0 text-dark">{{ $wakil->nama }}</h3>
                </div>
            </div>
        @endif

        {{-- TINGKAT 2B: SEKRETARIS, BENDAHARA & PENGURUS INTI --}}
        @if($inti->isNotEmpty())
            <div class="rw-org-stem"></div>
            <div class="text-center mb-2">
                <span class="rw-org-tier-label">Pengurus Harian RW 01</span>
            </div>
            <div class="rw-org-branch">
                @foreach($inti as $p)
                    <div class="rw-org-branch-item">
                        <div class="rw-org-node rw-org-node-staff h-100">
                            @if($p->foto)
                                <img src="{{ $p->foto_url }}" alt="{{ $p->nama }}" width="48" height="48" class="rounded-circle object-fit-cover border mb-2">
                            @else
                                <div class="rw-brand-badge mx-auto mb-2" style="width: 42px; height: 42px; font-size: 0.82rem;">
                                    {{ Str::upper(Str::substr($p->nama, 0, 2)) }}
                                </div>
                            @endif
                            <div class="small fw-semibold text-success">{{ $p->jabatan }}</div>
                            <div class="fw-bold text-dark small mt-1">{{ $p->nama }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- TINGKAT 3: KOORDINATOR SEKSI / BIDANG --}}
        @if($seksi->isNotEmpty())
            <div class="rw-org-stem"></div>
            <div class="text-center mb-2">
                <span class="rw-org-tier-label">Koordinator Seksi &amp; Bidang</span>
            </div>
            <div class="rw-org-branch">
                @foreach($seksi as $s)
                    <div class="rw-org-branch-item">
                        <div class="rw-org-node rw-org-node-seksi h-100">
                            @if($s->foto)
                                <img src="{{ $s->foto_url }}" alt="{{ $s->nama }}" width="44" height="44" class="rounded-circle object-fit-cover border mb-2">
                            @else
                                <div class="rounded-circle bg-info-subtle text-info-emphasis fw-bold d-inline-flex align-items-center justify-content-center mb-2" style="width: 38px; height: 38px; font-size: 0.8rem;">
                                    {{ Str::upper(Str::substr($s->nama, 0, 2)) }}
                                </div>
                            @endif
                            <div class="small fw-semibold text-primary">{{ $s->jabatan }}</div>
                            <div class="fw-bold text-dark small mt-1">{{ $s->nama }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- TINGKAT 4: WILAYAH RUKUN TETANGGA (KETUA RT 01 - RT 05) --}}
        @if($daftarRt->isNotEmpty())
            <div class="rw-org-stem"></div>
            <div class="text-center mb-2">
                <span class="rw-org-tier-label">Koordinator Wilayah Rukun Tetangga (RT)</span>
            </div>
            <div class="rw-org-branch">
                @foreach($daftarRt as $rt)
                    @php
                        $pengurusRt = $pengurusRtMap->get($rt->id);
                        $namaKetuaRt = $pengurusRt?->nama ?: ($rt->ketua_rt_nama ?: 'Belum ditetapkan');
                    @endphp
                    <div class="rw-org-branch-item rw-org-branch-item-rt">
                        <div class="rw-org-node rw-org-node-rt h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-success-subtle text-success fw-bold">{{ $rt->nama_rt }}</span>
                                <small class="text-muted" style="font-size: 0.72rem;">{{ $rt->jumlah_kk }} KK</small>
                            </div>
                            <div class="small text-muted">Ketua RT</div>
                            <div class="fw-bold text-dark small">{{ $namaKetuaRt }}</div>
                            <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                {{ number_format($rt->jumlah_jiwa) }} Jiwa
                            </small>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
