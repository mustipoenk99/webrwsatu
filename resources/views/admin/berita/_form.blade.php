<div class="row g-3">
    <div class="col-md-8">
        <label for="judul" class="form-label small fw-semibold">Judul Berita / Agenda *</label>
        <input id="judul" type="text" name="judul" value="{{ old('judul', $berita->judul) }}" class="form-control @error('judul') is-invalid @enderror" required>
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="kategori" class="form-label small fw-semibold">Kategori *</label>
        <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
            @foreach(\App\Models\Berita::KATEGORI_LABELS as $key => $label)
                <option value="{{ $key }}" @selected(old('kategori', $berita->kategori) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="ringkasan" class="form-label small fw-semibold">Ringkasan Singkat (Card Beranda)</label>
        <textarea id="ringkasan" name="ringkasan" rows="2" class="form-control @error('ringkasan') is-invalid @enderror" placeholder="Ringkasan 1–2 kalimat untuk tampilan kartu...">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
        @error('ringkasan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="konten" class="form-label small fw-semibold">Isi Artikel / Pengumuman *</label>
        <textarea id="konten" name="konten" rows="8" class="form-control @error('konten') is-invalid @enderror" required>{{ old('konten', $berita->konten) }}</textarea>
        @error('konten') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="tanggal_kegiatan" class="form-label small fw-semibold">Tanggal &amp; Jam Kegiatan (Jika Agenda)</label>
        <input id="tanggal_kegiatan" type="datetime-local" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', optional($berita->tanggal_kegiatan)->format('Y-m-d\TH:i')) }}" class="form-control @error('tanggal_kegiatan') is-invalid @enderror">
        @error('tanggal_kegiatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="lokasi_kegiatan" class="form-label small fw-semibold">Lokasi Kegiatan</label>
        <input id="lokasi_kegiatan" type="text" name="lokasi_kegiatan" value="{{ old('lokasi_kegiatan', $berita->lokasi_kegiatan) }}" class="form-control @error('lokasi_kegiatan') is-invalid @enderror" placeholder="Contoh: Balai Warga RW 01">
        @error('lokasi_kegiatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label small fw-semibold">Status Publikasi *</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach(\App\Models\Berita::STATUS_LABELS as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $berita->status) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="gambar" class="form-label small fw-semibold">Gambar Sampul (JPG/PNG/WebP, maks 2 MB)</label>
        <input id="gambar" type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror

        @if($berita->exists && $berita->gambar)
            <div class="mt-2">
                <img src="{{ $berita->gambar_url }}" alt="Preview gambar" class="rounded border" style="height: 80px;">
            </div>
        @endif
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" role="switch" id="is_pinned" name="is_pinned" value="1" @checked(old('is_pinned', $berita->is_pinned))>
            <label class="form-check-label small fw-semibold" for="is_pinned">
                Sematkan di posisi teratas Beranda (Pengumuman Penting)
            </label>
        </div>
    </div>
</div>
