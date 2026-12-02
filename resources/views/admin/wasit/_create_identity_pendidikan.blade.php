{{-- resources/views/admin/wasit/_create_identity_pendidikan.blade.php --}}
<div class="col-md-12 mt-4">
    <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-graduation-cap me-2 text-info"></i>4. Pendidikan & Sertifikasi Dokumen</h6>
</div>

<div class="col-md-12">
    <label class="fw-bold mb-1">Pendidikan Terakhir <span class="text-danger">*</span></label>
    <select name="pendidikan_terakhir" class="form-select" required {{ $isReadonly ?? false ? 'disabled' : '' }}>
        <option value="">-- Pilih Pendidikan --</option>
        @foreach(['SD/Sederajat', 'SMP/Sederajat', 'SMA/SMK', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3'] as $edu)
            <option value="{{ $edu }}" {{ old('pendidikan_terakhir', $wasit->pendidikan_terakhir ?? '') == $edu ? 'selected' : '' }}>{{ $edu }}</option>
        @endforeach
    </select>
</div>

@if(!($isReadonly ?? false))
<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Scan KTP Asli (PDF/JPG) <small class="text-muted">(Max 2MB)</small> <span class="text-danger">*</span></label>
    <input type="file" name="file_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Scan Ijazah Terakhir (PDF/JPG) <small class="text-muted">(Max 2MB)</small> <span class="text-danger">*</span></label>
    <input type="file" name="file_ijazah" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
</div>
@endif