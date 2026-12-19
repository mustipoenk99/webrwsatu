<div class="row g-3">
    <div class="col-md-3">
        <label class="form-label small fw-semibold">Nomor RT *</label>
        <input type="text" name="nomor_rt" value="{{ old('nomor_rt', $rt->nomor_rt) }}" class="form-control @error('nomor_rt') is-invalid @enderror" placeholder="01" required>
        @error('nomor_rt') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-5">
        <label class="form-label small fw-semibold">Nama Tampilan RT *</label>
        <input type="text" name="nama_rt" value="{{ old('nama_rt', $rt->nama_rt) }}" class="form-control" placeholder="RT 01 / RW 01" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Nama Ketua RT</label>
        <input type="text" name="ketua_rt_nama" value="{{ old('ketua_rt_nama', $rt->ketua_rt_nama) }}" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Telepon Ketua RT</label>
        <input type="text" name="ketua_rt_telepon" value="{{ old('ketua_rt_telepon', $rt->ketua_rt_telepon) }}" class="form-control">
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold">Jumlah KK *</label>
        <input type="number" min="0" name="jumlah_kk" value="{{ old('jumlah_kk', $rt->jumlah_kk) }}" class="form-control" required>
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold">Jumlah Jiwa *</label>
        <input type="number" min="0" name="jumlah_jiwa" value="{{ old('jumlah_jiwa', $rt->jumlah_jiwa) }}" class="form-control" required>
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold">Laki-laki *</label>
        <input type="number" min="0" name="jumlah_laki" value="{{ old('jumlah_laki', $rt->jumlah_laki) }}" class="form-control" required>
    </div>
    <div class="col-md-2">
        <label class="form-label small fw-semibold">Perempuan *</label>
        <input type="number" min="0" name="jumlah_perempuan" value="{{ old('jumlah_perempuan', $rt->jumlah_perempuan) }}" class="form-control" required>
    </div>
    <div class="col-12">
        <label class="form-label small fw-semibold">Alamat Sekretariat RT</label>
        <textarea name="alamat_sekretariat" rows="2" class="form-control">{{ old('alamat_sekretariat', $rt->alamat_sekretariat) }}</textarea>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" id="rtActive" value="1" @checked(old('is_active', $rt->is_active))>
            <label class="form-check-label small fw-semibold" for="rtActive">RT Aktif</label>
        </div>
    </div>
</div>
