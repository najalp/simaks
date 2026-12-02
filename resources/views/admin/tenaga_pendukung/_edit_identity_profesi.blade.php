{{-- resources/views/admin/tenaga_pendukung/_edit_identity_profesi.blade.php --}}
<div class="col-md-12 mt-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
        <h6 class="fw-bold text-dark mb-0"><i class="fas fa-briefcase me-2 text-success"></i>3. Data Profesi & Cabor Binaan</h6>
        @if(!$isReadonly)
            <button type="button" class="btn btn-sm btn-primary fw-bold shadow-sm" id="btn-add-cabor" {{ $isAllCabor ? 'style=display:none;' : '' }}>
                <i class="fas fa-plus me-1"></i> Tambah Cabor / Nomor
            </button>
        @endif
    </div>
</div>

<div class="col-md-12">
    <label class="fw-bold mb-1">Peran / Posisi Utama <span class="text-danger">*</span></label>
    <select name="peran" class="form-select border-2 border-primary fw-bold" required {{ $isReadonly ? 'disabled' : '' }}>
        <option value="">-- Pilih Peran / Posisi --</option>
        @php $currentTim = null; @endphp
        @foreach($masterPerans as $peran)
            @if($currentTim !== $peran->kategori_tim)
                @if($currentTim !== null) </optgroup> @endif
                <optgroup label="{{ $peran->kategori_tim }}">
                @php $currentTim = $peran->kategori_tim; @endphp
            @endif
            <option value="{{ $peran->nama_peran }}" {{ old('peran', $tenagaPendukung->peran) == $peran->nama_peran ? 'selected' : '' }}>
                {{ $peran->nama_peran }}
            </option>
        @endforeach
        @if($currentTim !== null) </optgroup> @endif
    </select>
</div>

<div class="col-md-12 mt-3">
    <div class="form-check form-switch p-3 bg-light rounded border border-success border-opacity-25 shadow-sm d-flex align-items-center">
        <input class="form-check-input ms-0 me-3 mt-0" type="checkbox" id="is_all_cabor" name="is_all_cabor" value="1" style="width: 40px; height: 20px; cursor: pointer;" 
            {{ $isAllCabor ? 'checked' : '' }}
            {{ $isReadonly ? 'disabled' : '' }}>
        <label class="form-check-label fw-bold text-success mb-0 mt-1" for="is_all_cabor" style="cursor: pointer;">
            <i class="fas fa-globe me-1"></i> Tenaga Pendukung Umum (Terdata di Seluruh Pengurus Besar & Cabor)
        </label>
    </div>
</div>

<div class="col-md-12 position-relative mt-2" id="keolahragaan-container-wrapper">
    <div id="cabor-overlay" class="disabled-overlay rounded" style="{{ $isAllCabor ? 'display:block;' : 'display:none;' }}">
        <div class="d-flex align-items-center justify-content-center h-100">
            <span class="badge bg-success px-4 py-2 fs-6 shadow-sm"><i class="fas fa-check-circle me-2"></i>Berlaku untuk Semua Cabor</span>
        </div>
    </div>

    <div id="keolahragaan-container" style="min-height: 100px;">
        @php 
            $caborCount = $tenagaPendukung->cabors->count();
            $nomorCount = $tenagaPendukung->nomors ? $tenagaPendukung->nomors->count() : 0;
            $spesialisCount = $tenagaPendukung->spesialisasis ? $tenagaPendukung->spesialisasis->count() : 0;
            
            $maxRows = max(1, max($caborCount, $nomorCount, $spesialisCount));

            if($isAllCabor) { $maxRows = 1; }
        @endphp

        @for ($i = 0; $i < $maxRows; $i++)
            @php
                $caborId = isset($tenagaPendukung->cabors[$i]) && !$isAllCabor ? $tenagaPendukung->cabors[$i]->id : '';
                $nomorId = isset($tenagaPendukung->nomors[$i]) && !$isAllCabor ? $tenagaPendukung->nomors[$i]->id : '';
                $nomorNama = isset($tenagaPendukung->nomors[$i]) && !$isAllCabor ? $tenagaPendukung->nomors[$i]->no_cabor : '-- Pilih Nomor --';
                $spesialisId = isset($tenagaPendukung->spesialisasis[$i]) && !$isAllCabor ? $tenagaPendukung->spesialisasis[$i]->id : '';
                $spesialisNama = isset($tenagaPendukung->spesialisasis[$i]) && !$isAllCabor ? $tenagaPendukung->spesialisasis[$i]->spesialis : '-- Pilih Spesialisasi --';
            @endphp

            <div class="keolahragaan-item bg-white p-3 rounded border border-secondary mb-3 position-relative shadow-sm">
                @if(!$isReadonly && $i > 0)
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-2 me-2 btn-remove-item" title="Hapus Baris Ini">
                        <i class="fas fa-times"></i>
                    </button>
                @endif

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="fw-bold mb-1" style="font-size: 13px;">Cabang Olahraga <span class="text-danger">*</span></label>
                        <select name="cabor_id[]" class="form-select select2-cabor" {{ $isReadonly ? 'disabled' : '' }}>
                            <option value="" disabled {{ empty($caborId) ? 'selected' : '' }}>-- Cari PB / Cabor --</option>
                            @foreach($cabors as $cb)
                                <option value="{{ $cb->id }}" {{ $caborId == $cb->id ? 'selected' : '' }}>
                                    [{{ $cb->pengurusPb->nama_singkat ?? 'TanPA PB' }}] - {{ $cb->nama_cabor }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="fw-bold mb-1" style="font-size: 13px;">Nomor Cabor <span class="text-muted fw-normal">(Opsional)</span></label>
                        <select name="cabor_nomor_id[]" class="form-select select-nomor" {{ $isReadonly ? 'disabled' : '' }}>
                            @if(!empty($nomorId))
                                <option value="{{ $nomorId }}" selected>{{ $nomorNama }}</option>
                            @else
                                <option value="">-- Pilih Cabor Dulu --</option>
                            @endif
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="fw-bold mb-1" style="font-size: 13px;">Spesialisasi <span class="text-muted fw-normal">(Opsional)</span></label>
                        <select name="cabor_spesialis_id[]" class="form-select select-spesialis" {{ $isReadonly ? 'disabled' : '' }}>
                            @if(!empty($spesialisId))
                                <option value="{{ $spesialisId }}" selected>{{ $spesialisNama }}</option>
                            @else
                                <option value="">-- Pilih Nomor Dulu --</option>
                            @endif
                        </select>
                    </div>
                </div>
            </div>
        @endfor
    </div>
</div>