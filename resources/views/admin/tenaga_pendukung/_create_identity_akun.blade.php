{{-- resources/views/admin/tenaga_pendukung/_create_identity_akun.blade.php --}}
<div class="col-md-12 mt-4">
    <h6 class="fw-bold text-primary mb-1 border-bottom pb-2"><i class="fas fa-lock me-2"></i>5. Pengaturan Akun Login</h6>
</div>

<div class="col-md-8">
    <label class="fw-bold mb-1">Email (Aktif) <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0">@</span>
        <input type="email" name="email" class="form-control border-start-0" value="{{ old('email') }}" required placeholder="pendukung@email.com">
    </div>
</div>

<div class="col-md-4">
    <label class="fw-bold mb-1">Status Tenaga Pendukung</label>
    <select name="status" class="form-select">
        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif (Bertugas)</option>
        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
    </select>
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Password Baru <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0"><i class="fas fa-key"></i></span>
        <input type="password" name="password" id="pass_create" class="form-control border-start-0" required placeholder="Buat password baru (Min. 5 Karakter)">
        <span class="input-group-text bg-white" onclick="togglePassword('pass_create', 'icon_pass')" style="cursor: pointer;">
            <i class="fas fa-eye text-muted" id="icon_pass"></i>
        </span>
    </div>
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Konfirmasi Password <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0"><i class="fas fa-check-circle"></i></span>
        <input type="password" name="password_confirmation" id="conf_create" class="form-control border-start-0" required placeholder="Ulangi password">
        <span class="input-group-text bg-white" onclick="togglePassword('conf_create', 'icon_conf')" style="cursor: pointer;">
            <i class="fas fa-eye text-muted" id="icon_conf"></i>
        </span>
    </div>
</div>