<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Nama Usaha *</label>
        <input type="text" name="nama_usaha" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" class="form-control @error('nama_usaha') is-invalid @enderror" required>
        @error('nama_usaha') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Nama Pemilik *</label>
        <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $umkm->nama_pemilik) }}" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Kategori *</label>
        <select name="kategori" class="form-select" required>
            @foreach(\App\Models\Umkm::KATEGORI_LABELS as $k => $lbl)
                <option value="{{ $k }}" @selected(old('kategori', $umkm->kategori) === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Wilayah RT</label>
        <select name="rt_id" class="form-select">
            <option value="">Umum RW 01</option>
            @foreach($daftarRt as $rt)
                <option value="{{ $rt->id }}" @selected(old('rt_id', $umkm->rt_id) == $rt->id)>{{ $rt->nama_rt }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">No. WhatsApp (628xxx) *</label>
        <input type="text" name="whatsapp" value="{{ old('whatsapp', $umkm->whatsapp) }}" class="form-control" placeholder="6281234567890" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Produk / Layanan Unggulan</label>
        <input type="text" name="produk_unggulan" value="{{ old('produk_unggulan', $umkm->produk_unggulan) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Jam Operasional</label>
        <input type="text" name="jam_operasional" value="{{ old('jam_operasional', $umkm->jam_operasional) }}" class="form-control" placeholder="Contoh: Setiap hari, 08.00 - 20.00 WIB">
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Alamat Usaha *</label>
        <input type="text" name="alamat" value="{{ old('alamat', $umkm->alamat) }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Foto Produk / Tempat Usaha</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
        <label class="form-label small fw-semibold">Deskripsi Usaha *</label>
        <textarea name="deskripsi" rows="3" class="form-control" required>{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
    </div>
    <div class="col-md-6">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_featured" id="umkmFeatured" value="1" @checked(old('is_featured', $umkm->is_featured))>
            <label class="form-check-label small fw-semibold" for="umkmFeatured">Tampilkan di Highlight Beranda</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" id="umkmActive" value="1" @checked(old('is_active', $umkm->is_active))>
            <label class="form-check-label small fw-semibold" for="umkmActive">Status Usaha Aktif</label>
        </div>
    </div>
</div>
