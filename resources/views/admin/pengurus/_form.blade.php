<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Nama Lengkap *</label>
        <input type="text" name="nama" value="{{ old('nama', $pengurus->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Jabatan *</label>
        <input type="text" name="jabatan" value="{{ old('jabatan', $pengurus->jabatan) }}" class="form-control @error('jabatan') is-invalid @enderror" placeholder="Contoh: Sekretaris RW / Ketua RT 01" required>
        @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Tingkatan *</label>
        <select name="tingkatan" class="form-select" required>
            @foreach(\App\Models\Pengurus::TINGKATAN_LABELS as $k => $lbl)
                <option value="{{ $k }}" @selected(old('tingkatan', $pengurus->tingkatan) === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Wilayah RT (Opsional)</label>
        <select name="rt_id" class="form-select">
            <option value="">Pengurus Tingkat RW</option>
            @foreach($daftarRt as $rt)
                <option value="{{ $rt->id }}" @selected(old('rt_id', $pengurus->rt_id) == $rt->id)>{{ $rt->nama_rt }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold">Periode *</label>
        <input type="text" name="periode" value="{{ old('periode', $pengurus->periode) }}" class="form-control" required>
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold">Urutan *</label>
        <input type="number" name="urutan" value="{{ old('urutan', $pengurus->urutan) }}" class="form-control" min="0" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">No. Telepon / WhatsApp</label>
        <input type="text" name="telepon" value="{{ old('telepon', $pengurus->telepon) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Foto Profil</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
        <label class="form-label small fw-semibold">Bio / Catatan Singkat</label>
        <textarea name="bio_singkat" rows="2" class="form-control">{{ old('bio_singkat', $pengurus->bio_singkat) }}</textarea>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" id="pengurusActive" value="1" @checked(old('is_active', $pengurus->is_active))>
            <label class="form-check-label small fw-semibold" for="pengurusActive">Tampilkan sebagai pengurus aktif</label>
        </div>
    </div>
</div>
