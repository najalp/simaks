{{-- resources/views/admin/tenaga_pendukung/_create_identity_pendidikan.blade.php --}}
<div class="col-md-12 mt-4">
    <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-graduation-cap me-2 text-info"></i>4. Pendidikan & Sertifikasi</h6>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">Pendidikan Terakhir</label>
    <select name="pendidikan_terakhir" class="form-select">
        <option value="">-- Pilih Pendidikan --</option>
        @foreach(['SD/Sederajat', 'SMP/Sederajat', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3', 'Lainnya'] as $pdd)
            <option value="{{ $pdd }}" {{ old('pendidikan_terakhir') == $pdd ? 'selected' : '' }}>{{ $pdd }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">Sertifikasi / Keahlian Khusus</label>
    <input type="text" name="sertifikasi" class="form-control" value="{{ old('sertifikasi') }}" placeholder="Contoh: Sertifikasi Fisioterapi Olahraga">
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Scan KTP (PDF/JPG) <small class="text-muted">(Max 3MB)</small></label>
    <input type="file" name="file_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Scan Ijazah Terakhir (PDF/JPG) <small class="text-muted">(Max 3MB)</small></label>
    <input type="file" name="file_ijazah" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
</div>