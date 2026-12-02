{{-- resources/views/admin/pelatih/_edit_identity_pendidikan.blade.php --}}
<div class="col-md-12 mt-4">
    <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-graduation-cap me-2 text-info"></i>4. Pendidikan & Sertifikasi</h6>
</div>

<div class="col-md-12">
    <label class="fw-bold mb-1">Pendidikan Terakhir <span class="text-danger">*</span></label>
    <select name="pendidikan_terakhir" class="form-select" required>
        <option value="">-- Pilih Pendidikan --</option>
        @php $pend = old('pendidikan_terakhir', $pelatih->pendidikan_terakhir); @endphp
        <option value="SD/Sederajat" {{ $pend == 'SD/Sederajat' ? 'selected' : '' }}>SD / Sederajat</option>
        <option value="SMP/Sederajat" {{ $pend == 'SMP/Sederajat' ? 'selected' : '' }}>SMP / Sederajat</option>
        <option value="SMA/SMK" {{ $pend == 'SMA/SMK' ? 'selected' : '' }}>SMA / Sederajat</option>
        <option value="D3" {{ $pend == 'D3' ? 'selected' : '' }}>D3</option>
        <option value="S1" {{ $pend == 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
        <option value="S2" {{ $pend == 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
        <option value="S3" {{ $pend == 'S3' ? 'selected' : '' }}>S3 (Doktor)</option>
    </select>
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Update KTP (PDF/JPG) <small class="text-muted">(Max 2MB)</small></label>
    <input type="file" name="file_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
    @if($pelatih->file_ktp)
        <div class="mt-1 small">
            <a href="{{ asset('storage/'.$pelatih->file_ktp) }}" target="_blank" class="text-primary text-decoration-none">
                <i class="fas fa-eye me-1"></i> Lihat File Saat Ini
            </a>
        </div>
    @endif
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Update Ijazah (PDF/JPG) <small class="text-muted">(Max 2MB)</small></label>
    <input type="file" name="file_ijazah" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
    @if($pelatih->file_ijazah)
        <div class="mt-1 small">
            <a href="{{ asset('storage/'.$pelatih->file_ijazah) }}" target="_blank" class="text-primary text-decoration-none">
                <i class="fas fa-eye me-1"></i> Lihat File Saat Ini
            </a>
        </div>
    @endif
</div>