{{-- resources/views/admin/pelatih/_edit_identity_akun.blade.php --}}
<div class="col-md-12 mt-4">
    <h6 class="fw-bold text-primary mb-1 border-bottom pb-2"><i class="fas fa-lock me-2"></i>4. Pengaturan Akun Login</h6>
    <div class="alert alert-warning py-2 small mb-3 border-0 bg-warning-gradient text-dark">
        <i class="fas fa-info-circle me-1"></i> Kosongkan password jika tidak ingin mengubahnya.
    </div>
</div>

<div class="col-md-12">
    <label class="fw-bold mb-1">Email (Aktif) <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0">@</span>
        <input type="email" name="email" class="form-control border-start-0" value="{{ old('email', $pelatih->email) }}" required>
    </div>
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Password Baru</label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0"><i class="fas fa-key"></i></span>
        <input type="password" name="password" id="pass_edit" class="form-control border-start-0" placeholder="Biarkan kosong jika tetap">
        <span class="input-group-text bg-white" onclick="togglePassword('pass_edit', 'icon_pass')" style="cursor: pointer;">
            <i class="fas fa-eye text-muted" id="icon_pass"></i>
        </span>
    </div>
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Konfirmasi Password Baru</label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0"><i class="fas fa-check-circle"></i></span>
        <input type="password" name="password_confirmation" id="conf_edit" class="form-control border-start-0" placeholder="Ulangi password baru">
        <span class="input-group-text bg-white" onclick="togglePassword('conf_edit', 'icon_conf')" style="cursor: pointer;">
            <i class="fas fa-eye text-muted" id="icon_conf"></i>
        </span>
    </div>
</div>