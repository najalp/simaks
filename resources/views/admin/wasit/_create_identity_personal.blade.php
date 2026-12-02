{{-- resources/views/admin/wasit/_create_identity_personal.blade.php --}}
<div class="col-md-12">
    <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-id-card me-2 text-info"></i>1. Informasi Personal Dasar</h6>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">Nama Lengkap (dengan Gelar) <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
        <input type="text" name="nama_lengkap" class="form-control border-start-0" value="{{ old('nama_lengkap', $wasit->nama_lengkap ?? '') }}" required placeholder="Contoh: Budi Santoso, S.Pd" {{ $isReadonly ?? false ? 'readonly' : '' }}>
    </div>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">NIK (KTP) <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-card text-muted"></i></span>
        <input type="number" name="nik" class="form-control border-start-0" value="{{ old('nik', $wasit->nik ?? '') }}" required placeholder="16 Digit NIK" {{ $isReadonly ?? false ? 'readonly' : '' }}>
    </div>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">Jenis Kelamin <span class="text-danger">*</span></label>
    <select name="gender" class="form-select" required {{ $isReadonly ?? false ? 'disabled' : '' }}>
        <option value="" disabled {{ empty(old('gender', $wasit->gender ?? '')) ? 'selected' : '' }}>-- Pilih Gender --</option>
        <option value="putra" {{ old('gender', $wasit->gender ?? '') == 'putra' ? 'selected' : '' }}>Putra</option>
        <option value="putri" {{ old('gender', $wasit->gender ?? '') == 'putri' ? 'selected' : '' }}>Putri</option>
    </select>
</div>

<div class="col-md-3">
    <label class="fw-bold mb-1">Tempat Lahir <span class="text-danger">*</span></label>
    <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $wasit->tempat_lahir ?? '') }}" required {{ $isReadonly ?? false ? 'readonly' : '' }}>
</div>

<div class="col-md-3">
    <label class="fw-bold mb-1">Tanggal Lahir <span class="text-danger">*</span></label>
    <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', (isset($wasit->tanggal_lahir) && $wasit->tanggal_lahir) ? \Carbon\Carbon::parse($wasit->tanggal_lahir)->format('Y-m-d') : '') }}" required {{ $isReadonly ?? false ? 'readonly' : '' }}>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">Agama <span class="text-danger">*</span></label>
    <select name="agama" class="form-select" required {{ $isReadonly ?? false ? 'disabled' : '' }}>
        <option value="">-- Pilih Agama --</option>
        @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
            <option value="{{ $agama }}" {{ old('agama', $wasit->agama ?? '') == $agama ? 'selected' : '' }}>{{ $agama }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">No. HP / WhatsApp <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0"><i class="fab fa-whatsapp text-success"></i></span>
        <input type="text" name="no_hp" class="form-control border-start-0" value="{{ old('no_hp', $wasit->no_hp ?? '') }}" required placeholder="08..." {{ $isReadonly ?? false ? 'readonly' : '' }}>
    </div>
</div>