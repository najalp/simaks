{{-- resources/views/admin/pelatih/_create_identity_pendidikan.blade.php --}}
<div class="col-md-12 mt-4">
    <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-graduation-cap me-2 text-info"></i>4. Pendidikan & Sertifikasi Dokumen</h6>
</div>

<div class="col-md-12">
    <label class="fw-bold mb-1">Pendidikan Terakhir <span class="text-danger">*</span></label>
    <select name="pendidikan_terakhir" class="form-select" required>
        <option value="">-- Pilih Pendidikan --</option>
        <option value="SD/Sederajat" {{ old('pendidikan_terakhir') == 'SD/Sederajat' ? 'selected' : '' }}>SD / Sederajat</option>
        <option value="SMP/Sederajat" {{ old('pendidikan_terakhir') == 'SMP/Sederajat' ? 'selected' : '' }}>SMP / Sederajat</option>
        <option value="SMA/SMK" {{ old('pendidikan_terakhir') == 'SMA/SMK' ? 'selected' : '' }}>SMA / Sederajat</option>
        <option value="D3" {{ old('pendidikan_terakhir') == 'D3' ? 'selected' : '' }}>D3</option>
        <option value="S1" {{ old('pendidikan_terakhir') == 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
        <option value="S2" {{ old('pendidikan_terakhir') == 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
        <option value="S3" {{ old('pendidikan_terakhir') == 'S3' ? 'selected' : '' }}>S3 (Doktor)</option>
    </select>
</div>

<div class="col-md-4 mt-3">
    <label class="fw-bold mb-1">Unggah Pas Foto (JPG/PNG) <small class="text-muted">(Max 2MB)</small></label>
    <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png">
</div>

<div class="col-md-4 mt-3">
    <label class="fw-bold mb-1">Scan KTP Asli (PDF/JPG) <small class="text-muted">(Max 2MB)</small></label>
    <input type="file" name="file_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
</div>

<div class="col-md-4 mt-3">
    <label class="fw-bold mb-1">Scan Ijazah Terakhir (PDF/JPG) <small class="text-muted">(Max 2MB)</small></label>
    <input type="file" name="file_ijazah" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
</div>