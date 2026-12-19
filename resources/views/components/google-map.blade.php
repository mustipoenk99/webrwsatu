@props([
    'embedRaw' => null,
    'directRaw' => null,
    'title' => 'Peta Lokasi Balai RW 01 Kel. Pandanwangi',
])

@php
    $embedUrl = \App\Services\SettingService::resolveMapsEmbedUrl($embedRaw)
        ?? \App\Services\SettingService::resolveMapsEmbedUrl($directRaw);
    $directUrl = \App\Services\SettingService::resolveMapsDirectUrl($directRaw)
        ?? \App\Services\SettingService::resolveMapsDirectUrl($embedRaw);
@endphp

@if($embedUrl)
    <div class="ratio ratio-16x9 rounded-3 overflow-hidden border">
        <iframe src="{{ $embedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="{{ $title }}"></iframe>
    </div>
@endif

@if($directUrl)
    <div class="mt-2 d-flex justify-content-end">
        <a href="{{ $directUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-rw-outline">
            <i class="bi bi-geo-alt-fill me-1"></i> Buka di Google Maps
        </a>
    </div>
@endif
