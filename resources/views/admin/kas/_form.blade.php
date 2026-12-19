<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Tanggal Transaksi *</label>
        <input type="date" name="tanggal_transaksi" value="{{ old('tanggal_transaksi', optional($kas->tanggal_transaksi)->format('Y-m-d')) }}" class="form-control @error('tanggal_transaksi') is-invalid @enderror" required>
        @error('tanggal_transaksi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Jenis Transaksi *</label>
        <select name="jenis" class="form-select" required>
            <option value="pemasukan" @selected(old('jenis', $kas->jenis) === 'pemasukan')>Pemasukan (+)</option>
            <option value="pengeluaran" @selected(old('jenis', $kas->jenis) === 'pengeluaran')>Pengeluaran (-)</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold">Nominal (Rp) *</label>
        <input type="number" step="100" min="100" name="nominal" value="{{ old('nominal', $kas->nominal ? (int) $kas->nominal : '') }}" class="form-control @error('nominal') is-invalid @enderror" required>
        @error('nominal') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Kategori *</label>
        <input type="text" name="kategori" value="{{ old('kategori', $kas->kategori) }}" class="form-control" placeholder="Contoh: Iuran Kolektif RT, Operasional Kebersihan" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Sumber / Tujuan (Kolektif, Non-Personal)</label>
        <input type="text" name="sumber_atau_tujuan" value="{{ old('sumber_atau_tujuan', $kas->sumber_atau_tujuan) }}" class="form-control" placeholder="Contoh: Setoran Kolektif RT 01-05 / Vendor">
    </div>
    <div class="col-12">
        <label class="form-label small fw-semibold">Uraian Transaksi *</label>
        <input type="text" name="uraian" value="{{ old('uraian', $kas->uraian) }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Bukti Kuitansi / Nota (Opsional)</label>
        <input type="file" name="bukti_transaksi" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="is_verified" id="kasVerified" value="1" @checked(old('is_verified', $kas->is_verified))>
            <label class="form-check-label small fw-semibold" for="kasVerified">Tampilkan di Halaman Transparansi Publik</label>
        </div>
    </div>
    <div class="col-12">
        <label class="form-label small fw-semibold">Catatan Tambahan</label>
        <textarea name="catatan" rows="2" class="form-control">{{ old('catatan', $kas->catatan) }}</textarea>
    </div>
</div>
