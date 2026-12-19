<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Nama Lengkap *</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Username (Opsional)</label>
        <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control @error('username') is-invalid @enderror">
        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Alamat Email *</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">No. Telepon / WA</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Peran (Role) *</label>
        <select name="role_id" class="form-select @error('role_id') is-invalid @enderror" required>
            @foreach($roles as $r)
                <option value="{{ $r->id }}" @selected(old('role_id', $user->role_id) == $r->id)>{{ $r->name }}</option>
            @endforeach
        </select>
        @error('role_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Wilayah RT (Wajib untuk Ketua RT)</label>
        <select name="rt_id" class="form-select @error('rt_id') is-invalid @enderror">
            <option value="">-- Tidak terikat RT --</option>
            @foreach($daftarRt as $rt)
                <option value="{{ $rt->id }}" @selected(old('rt_id', $user->rt_id) == $rt->id)>{{ $rt->nama_rt }}</option>
            @endforeach
        </select>
        @error('rt_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Kata Sandi {{ $user->exists ? '(Kosongkan jika tidak diubah)' : '*' }}</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ $user->exists ? '' : 'required' }}>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
        <input type="password" name="password_confirmation" class="form-control" {{ $user->exists ? '' : 'required' }}>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" id="userActive" value="1" @checked(old('is_active', $user->is_active))>
            <label class="form-check-label small fw-semibold" for="userActive">Akun Aktif</label>
        </div>
    </div>
</div>
