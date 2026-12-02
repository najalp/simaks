{{-- resources/views/admin/tenaga_pendukung/_create_identity_profesi.blade.php --}}
<div class="col-md-12 mt-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
        <h6 class="fw-bold text-dark mb-0"><i class="fas fa-briefcase me-2 text-success"></i>3. Data Profesi & Cabor Binaan</h6>
        <button type="button" class="btn btn-sm btn-primary fw-bold shadow-sm" id="btn-add-cabor" {{ old('is_all_cabor') == '1' ? 'style="display:none;"' : '' }}>
            <i class="fas fa-plus me-1"></i> Tambah Cabor / Nomor
        </button>
    </div>
</div>

<div class="col-md-12">
    <label class="fw-bold mb-1">Peran / Posisi Utama <span class="text-danger">*</span></label>
    <select name="peran" class="form-select border-2 border-primary fw-bold" required>
        <option value="">-- Pilih Peran / Posisi --</option>
        @php $currentTim = null; @endphp
        @foreach($masterPerans as $peran)
            @if($currentTim !== $peran->kategori_tim)
                @if($currentTim !== null) </optgroup> @endif
                <optgroup label="{{ $peran->kategori_tim }}">
                @php $currentTim = $peran->kategori_tim; @endphp
            @endif
            <option value="{{ $peran->nama_peran }}" {{ old('peran') == $peran->nama_peran ? 'selected' : '' }}>
                {{ $peran->nama_peran }}
            </option>
        @endforeach
        @if($currentTim !== null) </optgroup> @endif
    </select>
</div>

<div class="col-md-12 mt-3">
    <div class="form-check form-switch p-3 bg-light rounded border border-success border-opacity-25 shadow-sm d-flex align-items-center">
        <input class="form-check-input ms-0 me-3 mt-0" type="checkbox" id="is_all_cabor" name="is_all_cabor" value="1" style="width: 40px; height: 20px; cursor: pointer;" 
            {{ old('is_all_cabor') == '1' ? 'checked' : '' }}>
        <label class="form-check-label fw-bold text-success mb-0 mt-1" for="is_all_cabor" style="cursor: pointer;">
            <i class="fas fa-globe me-1"></i> Tenaga Pendukung Umum (Terdata di Seluruh Pengurus Besar & Cabor)
        </label>
    </div>
</div>

<div class="col-md-12 position-relative mt-2" id="keolahragaan-container-wrapper">
    
    <div id="cabor-overlay" class="disabled-overlay rounded" style="{{ old('is_all_cabor') == '1' ? 'display:block;' : 'display:none;' }}">
        <div class="d-flex align-items-center justify-content-center h-100">
            <span class="badge bg-success px-4 py-2 fs-6 shadow-sm"><i class="fas fa-check-circle me-2"></i>Berlaku untuk Semua Cabor</span>
        </div>
    </div>

    <div id="keolahragaan-container" style="min-height: 100px;">
        <div class="keolahragaan-item bg-white p-3 rounded border border-secondary mb-3 position-relative shadow-sm">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="fw-bold mb-1" style="font-size: 13px;">Cabang Olahraga <span class="text-danger">*</span></label>
                    <select name="cabor_id[]" class="form-select select2-cabor" {{ old('is_all_cabor') != '1' ? 'required' : '' }}>
                        <option value="" disabled selected>-- Cari PB / Cabor --</option>
                        @foreach($cabors as $cb)
                            <option value="{{ $cb->id }}">
                                [{{ $cb->pengurusPb->nama_singkat ?? 'TanPA PB' }}] - {{ $cb->nama_cabor }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="fw-bold mb-1" style="font-size: 13px;">Nomor Cabor <span class="text-muted fw-normal">(Opsional)</span></label>
                    <select name="cabor_nomor_id[]" class="form-select select-nomor">
                        <option value="">-- Pilih Cabor Dulu --</option>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="fw-bold mb-1" style="font-size: 13px;">Spesialisasi <span class="text-muted fw-normal">(Opsional)</span></label>
                    <select name="cabor_spesialis_id[]" class="form-select select-spesialis">
                        <option value="">-- Pilih Nomor Dulu --</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>