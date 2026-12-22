@php
    $musrenLimit = (float) ($paguSummary['musrenbang']['limit'] ?? 63000000);
    $musrenUsed = (float) ($paguSummary['musrenbang']['used'] ?? 0);
    $musrenRem = max(0.0, $musrenLimit - $musrenUsed);
    $musrenPct = $musrenLimit > 0 ? min(100, round(($musrenUsed / $musrenLimit) * 100, 1)) : 0;

    $rtbLimit = (float) ($paguSummary['rtb']['limit'] ?? 50000000);
    $rtbUsedByRt = $paguSummary['rtb']['used_by_rt'] ?? [];
    $activeRtId = isset($focusRtId) && $focusRtId ? (int) $focusRtId : null;
    $activeRtUsed = $activeRtId ? (float) ($rtbUsedByRt[$activeRtId] ?? 0) : null;
    $activeRtRem = $activeRtUsed !== null ? max(0.0, $rtbLimit - $activeRtUsed) : null;
    $activeRtPct = ($activeRtUsed !== null && $rtbLimit > 0) ? min(100, round(($activeRtUsed / $rtbLimit) * 100, 1)) : 0;
@endphp

@if(($mode ?? 'musrenbang') === 'musrenbang')
    <div class="mt-2">
        <div class="d-flex justify-content-between small mb-1">
            <span class="text-muted">Pagu Musrenbang RW: <strong>Rp {{ number_format($musrenLimit, 0, ',', '.') }}</strong></span>
            <span class="{{ $musrenRem <= 0 ? 'text-danger fw-bold' : 'text-success fw-semibold' }}">
                Sisa: Rp {{ number_format($musrenRem, 0, ',', '.') }}
            </span>
        </div>
        <div class="progress" style="height: 6px;">
            <div
                class="progress-bar {{ $musrenPct >= 95 ? 'bg-warning' : 'bg-primary' }}"
                role="progressbar"
                style="width: {{ $musrenPct }}%"
                aria-valuenow="{{ $musrenPct }}"
                aria-valuemin="0"
                aria-valuemax="100"
            ></div>
        </div>
    </div>
@else
    <div class="mt-2">
        @if($activeRtUsed !== null)
            <div class="d-flex justify-content-between small mb-1">
                <span class="text-muted">Pagu RTB RT Terpilih: <strong>Rp {{ number_format($rtbLimit, 0, ',', '.') }}</strong></span>
                <span class="{{ $activeRtRem <= 0 ? 'text-danger fw-bold' : 'text-success fw-semibold' }}">
                    Sisa: Rp {{ number_format($activeRtRem, 0, ',', '.') }}
                </span>
            </div>
            <div class="progress" style="height: 6px;">
                <div
                    class="progress-bar {{ $activeRtPct >= 95 ? 'bg-warning' : 'bg-success' }}"
                    role="progressbar"
                    style="width: {{ $activeRtPct }}%"
                    aria-valuenow="{{ $activeRtPct }}"
                    aria-valuemin="0"
                    aria-valuemax="100"
                ></div>
            </div>
        @else
            <div class="small text-muted mb-1">
                Batas Pagu Maksimal: <strong class="text-dark">Rp {{ number_format($rtbLimit, 0, ',', '.') }} / RT</strong>
            </div>
            @if(!empty($rtbUsedByRt) && isset($daftarRt))
                <div class="d-flex flex-wrap gap-1 mt-1">
                    @foreach($daftarRt as $rtItem)
                        @php
                            $uVal = (float) ($rtbUsedByRt[$rtItem->id] ?? 0);
                            $sisaVal = max(0.0, $rtbLimit - $uVal);
                        @endphp
                        @if($uVal > 0)
                            <span class="badge bg-light text-dark border" style="font-weight: 500;">
                                {{ $rtItem->nama_rt }}: Rp {{ number_format($uVal / 1000000, 1, ',', '.') }} jt
                                <span class="text-success">(sisa Rp {{ number_format($sisaVal / 1000000, 1, ',', '.') }} jt)</span>
                            </span>
                        @endif
                    @endforeach
                </div>
            @endif
        @endif
    </div>
@endif
