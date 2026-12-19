@extends('layouts.app')

@section('title', 'Kontak Sekretariat - ' . ($settings['site_name'] ?? 'Portal Resmi RW 01'))

@section('content')
<div class="container py-5">
    <span class="rw-section-badge mb-2"><i class="bi bi-telephone-fill"></i> Hubungi Kami</span>
    <h1 class="rw-section-title h2 mb-4">Kontak Sekretariat RW 01</h1>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="rw-card p-4 h-100 d-grid gap-3">
                <div>
                    <small class="text-muted fw-semibold d-block">Alamat Sekretariat</small>
                    <div class="fw-semibold">{{ $settings['alamat_sekretariat'] ?? '-' }}</div>
                </div>
                <div>
                    <small class="text-muted fw-semibold d-block">Jam Operasional</small>
                    <div class="fw-semibold">{{ $settings['jam_operasional'] ?? '-' }}</div>
                </div>
                <div>
                    <small class="text-muted fw-semibold d-block">Email Resmi</small>
                    <a href="mailto:{{ $settings['email_resmi'] ?? '' }}" class="fw-semibold text-decoration-none">{{ $settings['email_resmi'] ?? '-' }}</a>
                </div>
                @if(!empty($settings['whatsapp_layanan']))
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $settings['whatsapp_layanan']) }}" target="_blank" rel="noopener noreferrer" class="btn btn-success fw-semibold">
                        <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp Layanan RW 01
                    </a>
                @endif
                <div>
                    <small class="text-muted fw-semibold d-block mb-2">Media Sosial Resmi</small>
                    <div class="d-flex flex-wrap gap-2">
                        @if(!empty($settings['instagram_url']))
                            <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-instagram me-1"></i> Instagram
                            </a>
                        @endif
                        @if(!empty($settings['facebook_url']))
                            <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-facebook me-1"></i> Facebook
                            </a>
                        @endif
                        @if(!empty($settings['youtube_url']))
                            <a href="{{ $settings['youtube_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-youtube me-1"></i> YouTube
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="rw-card p-3 h-100">
                <x-google-map
                    :embed-raw="$settings['google_maps_embed'] ?? null"
                    :direct-raw="$settings['google_maps_url'] ?? null"
                    title="Peta Lokasi Balai RW 01 Kel. Pandanwangi"
                />
            </div>
        </div>
    </div>
</div>
@endsection
