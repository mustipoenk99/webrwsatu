@extends('layouts.admin')
@section('title', 'Pengaturan Website - Panel Admin RW 01')
@section('page_title', 'Pengaturan Identitas & Konten Portal RW 01')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @php
        $groupLabels = [
            'identitas' => 'Identitas Portal & Hero Beranda',
            'sambutan' => 'Sambutan & Slide Foto Ketua RW 01',
            'profil_wilayah' => 'Profil Wilayah, Visi Misi & Peta Google Maps',
            'kontak' => 'Kontak Resmi & Jam Operasional',
            'sosial_media' => 'Tautan Media Sosial',
        ];
    @endphp

    <div class="d-grid gap-4">
        @foreach($groupedSettings as $group => $items)
            <div class="rw-card p-4">
                <h2 class="h6 fw-bold mb-3 pb-2 border-bottom text-success">
                    {{ $groupLabels[$group] ?? ucfirst($group) }}
                </h2>

                <div class="row g-3">
                    @foreach($items as $setting)
                        @if($setting->key === 'ketua_rw_slides')
                            @php
                                $slides = json_decode((string) $setting->value, true);
                                $slides = is_array($slides) ? $slides : [];
                            @endphp
                            <div class="col-12">
                                <label class="form-label small fw-semibold">{{ $setting->label }}</label>
                                <div class="row g-3 mb-3">
                                    @forelse($slides as $idx => $slide)
                                        <div class="col-sm-6 col-lg-4">
                                            <div class="border rounded-3 p-2 bg-light h-100 d-flex flex-column gap-2">
                                                <img src="{{ \App\Services\SettingService::resolvePublicImageUrl($slide['path'] ?? null) }}"
                                                     alt="Slide {{ $idx + 1 }}"
                                                     class="w-100 rounded-2 object-fit-cover"
                                                     style="height: 150px;">
                                                <input type="text"
                                                       name="ketua_rw_slide_captions[{{ $idx }}]"
                                                       value="{{ $slide['caption'] ?? '' }}"
                                                       class="form-control form-control-sm"
                                                       placeholder="Keterangan slide (opsional)">
                                                <div class="form-check">
                                                    <input class="form-check-input"
                                                           type="checkbox"
                                                           name="ketua_rw_delete_slides[]"
                                                           value="{{ $slide['path'] ?? '' }}"
                                                           id="delSlide{{ $idx }}">
                                                    <label class="form-check-label small text-danger" for="delSlide{{ $idx }}">
                                                        Hapus foto slide ini
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <div class="alert alert-light border small mb-0">Belum ada foto slide tambahan.</div>
                                        </div>
                                    @endforelse
                                </div>

                                <label for="ketua_rw_new_slides" class="form-label small fw-semibold">Tambah Foto Slide Baru (Bisa Pilih Banyak Foto)</label>
                                <input id="ketua_rw_new_slides"
                                       type="file"
                                       name="ketua_rw_new_slides[]"
                                       class="form-control @error('ketua_rw_new_slides.*') is-invalid @enderror"
                                       accept="image/*"
                                       multiple>
                                <small class="text-muted d-block mt-1">Format JPG, PNG, atau WebP (maks 2 MB per foto).</small>
                                @error('ketua_rw_new_slides.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        @else
                            <div class="{{ in_array($setting->type, ['textarea', 'richtext']) ? 'col-12' : 'col-md-6' }}">
                                <label class="form-label small fw-semibold">{{ $setting->label }}</label>

                                @if($setting->type === 'image')
                                    <input type="file" name="files[{{ $setting->key }}]" class="form-control @error('files.' . $setting->key) is-invalid @enderror" accept="image/*">
                                    @error('files.' . $setting->key) <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    @if($setting->value)
                                        <small class="text-muted d-block mt-1">Path aktif: <code>{{ $setting->value }}</code></small>
                                    @endif
                                @elseif(in_array($setting->type, ['textarea', 'richtext']))
                                    <textarea name="values[{{ $setting->key }}]" rows="3" class="form-control @error('values.' . $setting->key) is-invalid @enderror">{{ old('values.' . $setting->key, $setting->value) }}</textarea>
                                    @error('values.' . $setting->key) <div class="invalid-feedback">{{ $message }}</div> @enderror
                                @else
                                    <input type="{{ $setting->type === 'email' ? 'email' : ($setting->type === 'url' ? 'url' : 'text') }}"
                                           name="values[{{ $setting->key }}]"
                                           value="{{ old('values.' . $setting->key, $setting->value) }}"
                                           class="form-control @error('values.' . $setting->key) is-invalid @enderror">
                                    @error('values.' . $setting->key) <div class="invalid-feedback">{{ $message }}</div> @enderror
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <button type="submit" class="btn btn-rw-primary px-4 py-2 fw-semibold">
            <i class="bi bi-save me-1"></i> Simpan Semua Pengaturan
        </button>
    </div>
</form>
@endsection
