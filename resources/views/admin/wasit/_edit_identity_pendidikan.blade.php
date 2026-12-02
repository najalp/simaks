{{-- resources/views/admin/wasit/_edit_identity_pendidikan.blade.php --}}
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
<div class="col-md-4 mt-3">
    <label class="fw-bold mb-1">Upload Pas Foto Baru (JPG/PNG)</label>
    <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png">
    <small class="text-muted" style="font-size:10px;">Abaikan jika tidak ingin mengubah foto profil.</small>
</div>

<div class="col-md-4 mt-3">
    <label class="fw-bold mb-1">Scan KTP Asli (PDF/JPG)</label>
    <input type="file" name="file_ktp" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
    @if(isset($wasit) && $wasit->file_ktp)
        <div class="mt-1 small"><a href="{{ asset('storage/'.$wasit->file_ktp) }}" target="_blank" class="text-primary"><i class="fas fa-eye"></i> Lihat Dokumen Saat Ini</a></div>
    @endif
    <small class="text-muted" style="font-size:10px;">Abaikan jika tidak ingin mengubah KTP.</small>
</div>

<div class="col-md-4 mt-3">
    <label class="fw-bold mb-1">Scan Ijazah Terakhir (PDF/JPG)</label>
    <input type="file" name="file_ijazah" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
    @if(isset($wasit) && $wasit->file_ijazah)
        <div class="mt-1 small"><a href="{{ asset('storage/'.$wasit->file_ijazah) }}" target="_blank" class="text-primary"><i class="fas fa-eye"></i> Lihat Dokumen Saat Ini</a></div>
    @endif
    <small class="text-muted" style="font-size:10px;">Abaikan jika tidak ingin mengubah Ijazah.</small>
</div>
@endif