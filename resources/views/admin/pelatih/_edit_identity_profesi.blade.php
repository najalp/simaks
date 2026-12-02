{{-- resources/views/admin/pelatih/_edit_identity_profesi.blade.php --}}
@php
    $isReadonly = isset($readonly) && $readonly;
    
    $masterLisensiId = '';
    $namaLisensiSpesifik = '';
    
    if (isset($pelatih) && $pelatih->cabors && $pelatih->cabors->count() > 0) {
        $firstCabor = $pelatih->cabors->first();
        if ($firstCabor && $firstCabor->pivot) {
            $masterLisensiId = $firstCabor->pivot->master_lisensi_id ?? '';
            $namaLisensiSpesifik = $firstCabor->pivot->nama_lisensi_spesifik ?? '';
        }
    }
@endphp

<div class="col-md-12 mt-4">
    <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-medal me-2 text-success"></i>3. Data Profesi & Cabor Binaan</h6>
</div>

<div class="col-md-12 mb-2 mt-2">
    <span class="badge bg-warning text-dark px-3 py-2 fs-6 shadow-sm"><i class="fas fa-certificate me-1"></i> Lisensi Kepelatihan (Opsional)</span>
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
           placeholder="Contoh: Lisensi B AFC, Level 1 BWF..." 
           value="{{ old('nama_lisensi_spesifik', $namaLisensiSpesifik) }}" 
           {{ $isReadonly ? 'disabled' : '' }}>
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
        @php 
            $barisCount = 0;
            if (isset($pelatih)) {
                if ($pelatih->spesialisasis && $pelatih->spesialisasis->count() > 0) {
                    $barisCount = $pelatih->spesialisasis->count();
                } elseif ($pelatih->nomors && $pelatih->nomors->count() > 0) {
                    $barisCount = $pelatih->nomors->count();
                } elseif ($pelatih->cabors && $pelatih->cabors->count() > 0) {
                    $barisCount = $pelatih->cabors->count();
                }
            }
            $maxRows = max(1, $barisCount);
        @endphp

        @for ($i = 0; $i < $maxRows; $i++)
            @php
                $caborId = '';
                $nomorId = '';
                $nomorNama = '-- Pilih Nomor --';
                $spesialisId = '';
                $spesialisNama = '-- Pilih Spesialisasi --';

                if (isset($pelatih) && $pelatih->spesialisasis && isset($pelatih->spesialisasis[$i])) {
                    $spesialisData = $pelatih->spesialisasis[$i];
                    $spesialisId = $spesialisData->id;
                    $spesialisNama = $spesialisData->spesialis;
                    
                    $spMaster = \App\Models\CaborSpesialis::find($spesialisId);
                    if ($spMaster) {
                        // Cari relasi ke tabel Nomor
                        $fkNomor = $spMaster->cabor_nomor_id ?? $spMaster->nomor_id ?? null;
                        if ($fkNomor) {
                            // Tembak Master Tabel Nomor
                            $nmMaster = \App\Models\CaborNomor::find($fkNomor);
                            if ($nmMaster) {
                                $nomorId = $nmMaster->id;
                                $nomorNama = $nmMaster->no_cabor ?? $nmMaster->nama_nomor ?? '-- Data Nomor --';
                                $caborId = $nmMaster->cabor_id;
                            }
                        }
                    }
                } 
                elseif (isset($pelatih) && $pelatih->nomors && isset($pelatih->nomors[$i])) {
                    $nomorData = $pelatih->nomors[$i];
                    $nomorId = $nomorData->id;
                    $nomorNama = $nomorData->no_cabor ?? $nomorData->nama_nomor ?? '-- Data Nomor --';
                    
                    $nmMaster = \App\Models\CaborNomor::find($nomorId);
                    if ($nmMaster) {
                        $caborId = $nmMaster->cabor_id;
                    }
                }
                elseif (isset($pelatih) && $pelatih->cabors && isset($pelatih->cabors[$i])) {
                    $caborId = $pelatih->cabors[$i]->id;
                }
            @endphp

            <div class="keolahragaan-item bg-light p-3 rounded border border-secondary mb-3 position-relative shadow-sm">
                @if(!$isReadonly && $i > 0)
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-2 me-2 btn-remove-item" title="Hapus Baris Ini">
                        <i class="fas fa-times"></i>
                    </button>
                @endif

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="fw-bold mb-1" style="font-size: 13px;">Cabang Olahraga <span class="text-danger">*</span></label>
                        <select name="cabor_id[]" class="form-select select2-cabor" required {{ $isReadonly ? 'disabled' : '' }}>
                            <option value="" disabled {{ empty($caborId) ? 'selected' : '' }}>-- Cari PB / Cabor --</option>
                            @foreach($cabors as $cb)
                                <option value="{{ $cb->id }}" {{ (old('cabor_id.'.$i, $caborId) == $cb->id) ? 'selected' : '' }}>
                                    [{{ $cb->pengurusPb->nama_singkat ?? 'TanPA PB' }}] - {{ $cb->nama_cabor }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="fw-bold mb-1" style="font-size: 13px;">Nomor Cabor <span class="text-danger">*</span></label>
                        <select name="cabor_nomor_id[]" class="form-select select-nomor" required {{ $isReadonly ? 'disabled' : '' }}>
                            @if(!empty($nomorId))
                                <option value="{{ $nomorId }}" selected>{{ $nomorNama }}</option>
                            @else
                                <option value="">-- Pilih Cabor Dulu --</option>
                            @endif
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="fw-bold mb-1" style="font-size: 13px;">Spesialisasi <span class="text-danger">*</span></label>
                        <select name="cabor_spesialis_id[]" class="form-select select-spesialis" required {{ $isReadonly ? 'disabled' : '' }}>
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