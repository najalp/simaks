{{-- resources/views/admin/tenaga_pendukung/_edit_identity_akun.blade.php --}}
<div class="col-md-12 mt-4">
    <h6 class="fw-bold text-primary mb-1 border-bottom pb-2"><i class="fas fa-lock me-2"></i>5. Pengaturan Akun Login</h6>
</div>

<div class="col-md-8">
    <label class="fw-bold mb-1">Email (Aktif) <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0">@</span>
        <input type="email" name="email" class="form-control border-start-0" value="{{ old('email', $tenagaPendukung->user->email ?? '') }}" required {{ $isReadonly ? 'disabled' : '' }}>
    </div>
</div>

<div class="col-md-4">
    <label class="fw-bold mb-1">Status Tenaga Pendukung</label>
    <select name="status" class="form-select" {{ $isReadonly ? 'disabled' : '' }}>
        <option value="aktif" {{ old('status', $tenagaPendukung->status) == 'aktif' ? 'selected' : '' }}>Aktif (Bertugas)</option>
        <option value="nonaktif" {{ old('status', $tenagaPendukung->status) == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
    </select>
</div>

@if(!$isReadonly)
<div class="col-md-12 mt-2">
    <div class="alert alert-warning py-2 small mb-0 border-0">
        <i class="fas fa-info-circle me-1"></i> Biarkan kolom password kosong jika Anda tidak ingin mengubah password akun.
    </div>
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Password Baru</label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0"><i class="fas fa-key"></i></span>
        <input type="password" name="password" id="pass_edit" class="form-control border-start-0" placeholder="Kosongkan jika tidak diubah">
        <span class="input-group-text bg-white" onclick="togglePassword('pass_edit', 'icon_pass_edit')" style="cursor: pointer;">
            <i class="fas fa-eye text-muted" id="icon_pass_edit"></i>
        </span>
    </div>
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Konfirmasi Password</label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0"><i class="fas fa-check-circle"></i></span>
        <input type="password" name="password_confirmation" id="conf_edit" class="form-control border-start-0" placeholder="Kosongkan jika tidak diubah">
        <span class="input-group-text bg-white" onclick="togglePassword('conf_edit', 'icon_conf_edit')" style="cursor: pointer;">
            <i class="fas fa-eye text-muted" id="icon_conf_edit"></i>
        </span>
    </div>
</div>
@endif