{{-- resources/views/admin/tenaga_pendukung/_edit_identity_personal.blade.php --}}
<div class="col-md-12">
    <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-id-card me-2 text-info"></i>1. Informasi Personal</h6>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">Nama Lengkap (dengan Gelar) <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
        <input type="text" name="nama_lengkap" class="form-control border-start-0" value="{{ old('nama_lengkap', $tenagaPendukung->nama_lengkap) }}" required {{ $isReadonly ? 'disabled' : '' }}>
    </div>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">NIK (KTP)</label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-card text-muted"></i></span>
        <input type="number" name="nik" class="form-control border-start-0" value="{{ old('nik', $tenagaPendukung->nik) }}" {{ $isReadonly ? 'disabled' : '' }}>
    </div>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">Jenis Kelamin <span class="text-danger">*</span></label>
    <select name="gender" class="form-select" required {{ $isReadonly ? 'disabled' : '' }}>
        <option value="" disabled>-- Pilih Gender --</option>
        <option value="putra" {{ old('gender', $tenagaPendukung->gender) == 'putra' ? 'selected' : '' }}>Putra</option>
        <option value="putri" {{ old('gender', $tenagaPendukung->gender) == 'putri' ? 'selected' : '' }}>Putri</option>
    </select>
</div>

<div class="col-md-3">
    <label class="fw-bold mb-1">Tempat Lahir <span class="text-danger">*</span></label>
    <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $tenagaPendukung->tempat_lahir) }}" required {{ $isReadonly ? 'disabled' : '' }}>
</div>

<div class="col-md-3">
    <label class="fw-bold mb-1">Tanggal Lahir <span class="text-danger">*</span></label>
    <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $tenagaPendukung->tanggal_lahir ? \Carbon\Carbon::parse($tenagaPendukung->tanggal_lahir)->format('Y-m-d') : '') }}" required {{ $isReadonly ? 'disabled' : '' }}>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">Agama</label>
    <select name="agama" class="form-select" {{ $isReadonly ? 'disabled' : '' }}>
        <option value="">-- Pilih Agama --</option>
        @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
            <option value="{{ $agama }}" {{ old('agama', $tenagaPendukung->agama) == $agama ? 'selected' : '' }}>{{ $agama }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-6">
    <label class="fw-bold mb-1">No. HP / WhatsApp <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-light border-end-0"><i class="fab fa-whatsapp text-success"></i></span>
        <input type="text" name="nomor_hp" class="form-control border-start-0" value="{{ old('nomor_hp', $tenagaPendukung->nomor_hp) }}" required {{ $isReadonly ? 'disabled' : '' }}>
    </div>
</div>