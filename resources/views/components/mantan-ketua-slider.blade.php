@props(['items'])

@if($items->isNotEmpty())
    <div id="mantanKetuaSection" class="rw-former-slider-wrapper" data-former-slider>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="rw-section-badge mb-2">
                    <i class="bi bi-award-fill"></i> Jejak Pengabdian
                </span>
                <h2 class="rw-section-title h3 mb-0">Mantan Ketua RW 01 yang Pernah Menjabat</h2>
            </div>

            <div class="d-flex align-items-center gap-2">
                <button type="button"
                        class="btn btn-rw-outline btn-sm rounded-circle p-0 d-inline-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px;"
                        data-slider-prev
                        aria-label="Mantan Ketua RW sebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button"
                        class="btn btn-rw-outline btn-sm rounded-circle p-0 d-inline-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px;"
                        data-slider-next
                        aria-label="Mantan Ketua RW berikutnya">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>

        <div class="rw-former-slider-track" data-slider-track>
            @foreach($items as $mantan)
                <article class="rw-former-slide-card rw-card rw-card-hover overflow-hidden d-flex flex-column">
                    <div class="position-relative">
                        <img src="{{ $mantan->foto_url }}"
                             alt="{{ $mantan->nama }}"
                             class="w-100 object-fit-cover"
                             style="height: 230px;">
                        <span class="badge bg-dark bg-opacity-75 text-white position-absolute bottom-0 start-0 m-3 px-3 py-2 rounded-pill">
                            <i class="bi bi-calendar-range me-1 text-info"></i>
                            Masa Bakti {{ $mantan->periode }}
                        </span>
                    </div>

                    <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                        <h3 class="h6 fw-bold text-dark mb-1">{{ $mantan->nama }}</h3>
                        <small class="text-success fw-semibold d-block mb-2">{{ $mantan->jabatan }} RW 01</small>
                        @if($mantan->bio_singkat)
                            <p class="small text-muted mb-0 flex-grow-1">{{ $mantan->bio_singkat }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
@endif
