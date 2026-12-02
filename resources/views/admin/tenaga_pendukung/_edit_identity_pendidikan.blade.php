{{-- resources/views/admin/tenaga_pendukung/_edit_identity_pendidikan.blade.php --}}
<div class="col-md-12 mt-4">
    <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-graduation-cap me-2 text-info"></i>4. Pendidikan & Sertifikasi</h6>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">Pendidikan Terakhir</label>
    <select name="pendidikan_terakhir" class="form-select" {{ $isReadonly ? 'disabled' : '' }}>
        <option value="">-- Pilih Pendidikan --</option>
        @foreach(['SD/Sederajat', 'SMP/Sederajat', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3', 'Lainnya'] as $pdd)
            <option value="{{ $pdd }}" {{ old('pendidikan_terakhir', $tenagaPendukung->pendidikan_terakhir) == $pdd ? 'selected' : '' }}>{{ $pdd }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">Sertifikasi / Keahlian Khusus</label>
    <input type="text" name="sertifikasi" class="form-control" value="{{ old('sertifikasi', $tenagaPendukung->sertifikasi) }}" {{ $isReadonly ? 'disabled' : '' }}>
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Scan KTP (PDF/JPG)</label>
    @if(!$isReadonly)
        <input type="file" name="file_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
    @endif
    @if($tenagaPendukung->file_ktp)
        <a href="{{ asset('storage/' . $tenagaPendukung->file_ktp) }}" target="_blank" class="d-block mt-2 small text-primary">
            <i class="fas fa-file-download"></i> Lihat File KTP Tersimpan
        </a>
    @endif
</div>

<div class="col-md-6 mt-3">
    <label class="fw-bold mb-1">Scan Ijazah Terakhir (PDF/JPG)</label>
    @if(!$isReadonly)
        <input type="file" name="file_ijazah" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
    @endif
    @if($tenagaPendukung->file_ijazah)
        <a href="{{ asset('storage/' . $tenagaPendukung->file_ijazah) }}" target="_blank" class="d-block mt-2 small text-primary">
            <i class="fas fa-file-download"></i> Lihat File Ijazah Tersimpan
        </a>
    @endif
</div>