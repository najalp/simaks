{{-- resources/views/admin/wasit/_edit_identity_profesi.blade.php --}}
@php
    $isReadonly = isset($readonly) && $readonly;
    
    $masterLisensiId = '';
    $namaLisensiSpesifik = '';
    
    if (isset($wasit) && $wasit->cabors && $wasit->cabors->count() > 0) {
        $pivotData = $wasit->cabors->first()->pivot;
        $masterLisensiId = $pivotData ? $pivotData->master_lisensi_id : '';
        $namaLisensiSpesifik = $pivotData ? $pivotData->nama_lisensi_spesifik : '';
    }

    $keolahragaanRows = [];
    $handledNomorIds = [];
    $handledCaborIds = [];

    if (isset($wasit)) {
        if ($wasit->spesialisasis) {
            foreach($wasit->spesialisasis as $sp) {
                $nomor = $sp->nomor;
                $cabor = $nomor ? $nomor->cabor : null;
                if ($cabor) {
                    $keolahragaanRows[] = [
                        'cabor_id' => $cabor->id,
                        'nomor_id' => $nomor->id,
                        'spesialis_id' => $sp->id,
                    ];
                    $handledNomorIds[] = $nomor->id;
                    $handledCaborIds[] = $cabor->id;
                }
            }
        }

        if ($wasit->nomors) {
            foreach($wasit->nomors as $nm) {
                if (!in_array($nm->id, $handledNomorIds)) {
                    $cabor = $nm->cabor;
                    if ($cabor) {
                        $keolahragaanRows[] = [
                            'cabor_id' => $cabor->id,
                            'nomor_id' => $nm->id,
                            'spesialis_id' => '',
                        ];
                        $handledCaborIds[] = $cabor->id;
                    }
                }
            }
        }

        if ($wasit->cabors) {
            foreach($wasit->cabors as $cb) {
                if (!in_array($cb->id, $handledCaborIds)) {
                    $keolahragaanRows[] = [
                        'cabor_id' => $cb->id,
                        'nomor_id' => '',
                        'spesialis_id' => '',
                    ];
                }
            }
        }
    }

    if (empty($keolahragaanRows)) {
        $keolahragaanRows[] = ['cabor_id' => '', 'nomor_id' => '', 'spesialis_id' => ''];
    }
@endphp

<div class="col-md-12 mt-4">
    <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-whistle me-2 text-success"></i>3. Data Profesi & Cabor Binaan</h6>
</div>

<div class="col-md-12 mb-2 mt-2">
    <span class="badge bg-warning text-dark px-3 py-2 fs-6 shadow-sm"><i class="fas fa-certificate me-1"></i> Lisensi Wasit / Juri (Opsional)</span>
</div>

<div class="col-md-6 mb-3">
    <label class="fw-bold mb-1 text-muted" style="font-size: 13px;">Tingkat & Level Universal (Master)</label>
    <select name="master_lisensi_id" class="form-select border-warning" {{ $isReadonly ? 'disabled' : '' }}>
        <option value="">-- Belum Memiliki Lisensi / Pilih Level --</option>
        @if(isset($masterLisensis))
            @php $currentSkala = null; @endphp
            @foreach($masterLisensis as $lisensi)
                @if($currentSkala !== $lisensi->tingkat_skala)
                    @if($currentSkala !== null) </optgroup> @endif
                    <optgroup label="Tingkat {{ $lisensi->tingkat_skala }}">
                    @php $currentSkala = $lisensi->tingkat_skala; @endphp
                @endif
                <option value="{{ $lisensi->id }}" {{ (old('master_lisensi_id', $masterLisensiId) == $lisensi->id) ? 'selected' : '' }}>
                    {{ $lisensi->jenjang_level }}
                </option>
            @endforeach
            @if($currentSkala !== null) </optgroup> @endif
        @endif
    </select>
</div>

<div class="col-md-6 mb-4">
    <label class="fw-bold mb-1 text-muted" style="font-size: 13px;">Nama Lisensi Spesifik</label>
    <input type="text" name="nama_lisensi_spesifik" class="form-control border-warning" 
           placeholder="Contoh: Lisensi C1 PSSI..." 
           value="{{ old('nama_lisensi_spesifik', $namaLisensiSpesifik) }}" 
           {{ $isReadonly ? 'disabled' : '' }}>
</div>

<div class="col-md-6 mb-3">
    <label class="fw-bold mb-1 text-muted" style="font-size: 13px;">Status Keaktifan Sebagai Wasit <span class="text-danger">*</span></label>
    <select name="status_aktif" class="form-select border-warning" required {{ $isReadonly ? 'disabled' : '' }}>
        <option value="aktif" {{ old('status_aktif', $wasit->status_aktif ?? 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif Memimpin Pertandingan</option>
        <option value="nonaktif" {{ old('status_aktif', $wasit->status_aktif ?? '') == 'nonaktif' ? 'selected' : '' }}>Sedang Non-Aktif / Pensiun</option>
    </select>
</div>

<div class="col-md-6 mb-3">
    <label class="fw-bold mb-1 text-muted" style="font-size: 13px;">Pengalaman (Tahun) <span class="text-danger">*</span></label>
    <div class="input-group">
        <input type="number" name="pengalaman_tahun" class="form-control border-warning" value="{{ old('pengalaman_tahun', $wasit->pengalaman_tahun ?? '0') }}" required min="0" {{ $isReadonly ? 'disabled' : '' }}>
        <span class="input-group-text bg-light">Tahun</span>
    </div>
</div>

<div class="col-12"><hr class="my-2 border-secondary opacity-25"></div>

<div class="col-md-12 mt-2 mb-2 d-flex justify-content-between align-items-center">
    <span class="fw-bold text-primary" style="font-size: 15px;"><i class="fas fa-running me-1"></i> Daftar Cabang Olahraga Binaan</span>
    @if(!$isReadonly)
        <button type="button" class="btn btn-sm btn-primary fw-bold shadow-sm" id="btn-add-cabor">
            <i class="fas fa-plus me-1"></i> Tambah Cabor / Nomor
        </button>
    @endif
</div>

<div class="col-md-12 position-relative" id="keolahragaan-container-wrapper">
    <div id="keolahragaan-container" style="min-height: 100px;">
        
        @foreach ($keolahragaanRows as $index => $row)
            <div class="keolahragaan-item bg-light p-3 rounded border border-secondary mb-3 position-relative shadow-sm">
                @if(!$isReadonly && $index > 0)
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-2 me-2 btn-remove-item" title="Hapus Baris Ini">
                        <i class="fas fa-times"></i>
                    </button>
                @endif

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="fw-bold mb-1" style="font-size: 13px;">Cabang Olahraga <span class="text-danger">*</span></label>
                        <select name="cabor_id[]" class="form-select select2-cabor" required {{ $isReadonly ? 'disabled' : '' }}>
                            <option value="" disabled {{ empty($row['cabor_id']) ? 'selected' : '' }}>-- Cari PB / Cabor --</option>
                            @foreach($cabors as $cb)
                                <option value="{{ $cb->id }}" {{ (old('cabor_id.'.$index, $row['cabor_id']) == $cb->id) ? 'selected' : '' }}>
                                    [{{ $cb->pengurusPb->nama_singkat ?? 'TanPA PB' }}] - {{ $cb->nama_cabor }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="fw-bold mb-1" style="font-size: 13px;">Nomor Cabor</label>
                        <select name="cabor_nomor_id[]" class="form-select select-nomor" data-selected="{{ $row['nomor_id'] }}" {{ $isReadonly ? 'disabled' : '' }}>
                            @if(!empty($row['nomor_id']))
                                <option value="{{ $row['nomor_id'] }}" selected>Memuat...</option>
                            @else
                                <option value="">-- Pilih Cabor Dulu --</option>
                            @endif
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="fw-bold mb-1" style="font-size: 13px;">Spesialisasi</label>
                        <select name="cabor_spesialis_id[]" class="form-select select-spesialis" data-selected="{{ $row['spesialis_id'] }}" {{ $isReadonly ? 'disabled' : '' }}>
                            @if(!empty($row['spesialis_id']))
                                <option value="{{ $row['spesialis_id'] }}" selected>Memuat...</option>
                            @else
                                <option value="">-- Pilih Nomor Dulu --</option>
                            @endif
                        </select>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</div>