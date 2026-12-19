<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label small fw-semibold">Judul Foto Kegiatan *</label>
        <input type="text" name="judul" value="{{ old('judul', $galeri->judul) }}" class="form-control @error('judul') is-invalid @enderror" required>
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Kategori *</label>
        <select name="kategori" class="form-select" required>
            @foreach(\App\Models\Galeri::KATEGORI_LABELS as $k => $lbl)
                <option value="{{ $k }}" @selected(old('kategori', $galeri->kategori) === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Tanggal Kegiatan</label>
        <input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', optional($galeri->tanggal_kegiatan)->format('Y-m-d')) }}" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Lokasi</label>
        <input type="text" name="lokasi" value="{{ old('lokasi', $galeri->lokasi) }}" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">File Foto {{ $galeri->exists ? '(Opsional)' : '*' }}</label>
        <input type="file" name="file_path" class="form-control @error('file_path') is-invalid @enderror" accept="image/*" {{ $galeri->exists ? '' : 'required' }}>
        @error('file_path') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label small fw-semibold">Deskripsi Kegiatan</label>
        <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
    </div>
    <div class="col-md-6">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_featured" id="galeriFeatured" value="1" @checked(old('is_featured', $galeri->is_featured))>
            <label class="form-check-label small fw-semibold" for="galeriFeatured">Tampilkan pada Preview Beranda</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_published" id="galeriPublished" value="1" @checked(old('is_published', $galeri->is_published))>
            <label class="form-check-label small fw-semibold" for="galeriPublished">Publikasikan ke Warga</label>
        </div>
    </div>
</div>
