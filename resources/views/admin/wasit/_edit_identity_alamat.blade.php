{{-- resources/views/admin/wasit/_edit_identity_alamat.blade.php --}}
<div class="col-md-12 mt-4">
    <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-map-marker-alt me-2 text-warning"></i>2. Alamat Domisili & KTP</h6>
</div>

<div class="col-md-12">
    <label class="fw-bold mb-1">Alamat Domisili Lengkap (Jalan/RT/RW) <span class="text-danger">*</span></label>
    <textarea name="alamat_detail" class="form-control" rows="2" required placeholder="Contoh: Jalan Mawar No. 10, RT 01 RW 02" {{ $isReadonly ?? false ? 'readonly' : '' }}>{{ old('alamat_detail', $wasit->alamat_detail ?? '') }}</textarea>
</div>

<div class="col-md-3">
    <label class="fw-bold mb-1">Provinsi Domisili <span class="text-danger">*</span></label>
    <select name="provinsi_kode" id="provinsi_kode" class="form-select select2" required {{ $isReadonly ?? false ? 'disabled' : '' }}>
        <option value="">-- Pilih Provinsi --</option>
        @foreach($provinces as $prov)
            <option value="{{ $prov->kode }}" {{ old('provinsi_kode', $wasit->provinsi_kode ?? '') == $prov->kode ? 'selected' : '' }}>
                {{ $prov->nama }}
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-3">
    <label class="fw-bold mb-1">Kab/Kota Domisili <span class="text-danger">*</span></label>
    <select name="kabupaten_kode" id="kabupaten_kode" class="form-select select2" required {{ $isReadonly ?? false ? 'disabled' : '' }}>
        <option value="">-- Pilih Provinsi Dulu --</option>
    </select>
</div>

<div class="col-md-3">
    <label class="fw-bold mb-1">Kecamatan Domisili <span class="text-danger">*</span></label>
    <select name="kecamatan_kode" id="kecamatan_kode" class="form-select select2" required {{ $isReadonly ?? false ? 'disabled' : '' }}>
        <option value="">-- Pilih Kab/Kota Dulu --</option>
    </select>
</div>

<div class="col-md-3">
    <label class="fw-bold mb-1">Desa/Kel. Domisili <span class="text-danger">*</span></label>
    <select name="desa_kode" id="desa_kode" class="form-select select2" required {{ $isReadonly ?? false ? 'disabled' : '' }}>
        <option value="">-- Pilih Kecamatan Dulu --</option>
    </select>
</div>

@if(!($isReadonly ?? false))
<div class="col-md-12 mt-4">
    <div class="form-check form-switch p-3 bg-light rounded border border-primary border-opacity-25 shadow-sm d-flex align-items-center">
        {{-- Di form edit, kita cek apakah alamat KTP sama persis dengan Domisili --}}
        @php
            $isKtpSama = ($wasit->provinsi_kode == $wasit->ktp_provinsi_kode && 
                          $wasit->kabupaten_kode == $wasit->ktp_kabupaten_kode && 
                          $wasit->kecamatan_kode == $wasit->ktp_kecamatan_kode && 
                          $wasit->desa_kode == $wasit->ktp_desa_kode && 
                          $wasit->alamat_detail == $wasit->ktp_alamat_detail);
        @endphp
        <input class="form-check-input ms-0 me-3 mt-0" type="checkbox" id="is_ktp_sama" name="is_ktp_sama" value="1" style="width: 40px; height: 20px; cursor: pointer;" 
            {{ old('is_ktp_sama', $isKtpSama ? '1' : '0') == '1' ? 'checked' : '' }}>
        <label class="form-check-label fw-bold text-primary mb-0 mt-1" for="is_ktp_sama" style="cursor: pointer;">
            <i class="fas fa-check-double me-1"></i> Alamat Sesuai KTP sama dengan Alamat Domisili
        </label>
    </div>
</div>
@endif

<div class="col-md-12" id="ktp_block" style="display: none;">
    <div class="row g-3 p-3 border rounded bg-white shadow-sm mt-1">
        <div class="col-md-12">
            <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-id-badge me-2 text-info"></i>Alamat Sesuai KTP</h6>
        </div>
        
        <div class="col-md-12">
            <label class="fw-bold mb-1">Alamat KTP Lengkap <span class="text-danger req-ktp">*</span></label>
            <textarea name="ktp_alamat_detail" id="ktp_alamat_detail" class="form-control" rows="2" placeholder="Alamat sesuai yang tertera di KTP" {{ $isReadonly ?? false ? 'readonly' : '' }}>{{ old('ktp_alamat_detail', $wasit->ktp_alamat_detail ?? '') }}</textarea>
        </div>

        <div class="col-md-3">
            <label class="fw-bold mb-1">Provinsi KTP <span class="text-danger req-ktp">*</span></label>
            <select name="ktp_provinsi_kode" id="ktp_provinsi_kode" class="form-select select2" {{ $isReadonly ?? false ? 'disabled' : '' }}>
                <option value="">-- Pilih Provinsi --</option>
                @foreach($provinces as $prov)
                    <option value="{{ $prov->kode }}" {{ old('ktp_provinsi_kode', $wasit->ktp_provinsi_kode ?? '') == $prov->kode ? 'selected' : '' }}>{{ $prov->nama }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="col-md-3">
            <label class="fw-bold mb-1">Kab/Kota KTP <span class="text-danger req-ktp">*</span></label>
            <select name="ktp_kabupaten_kode" id="ktp_kabupaten_kode" class="form-select select2" {{ $isReadonly ?? false ? 'disabled' : '' }}>
                <option value="">-- Pilih Provinsi Dulu --</option>
            </select>
        </div>
        
        <div class="col-md-3">
            <label class="fw-bold mb-1">Kecamatan KTP <span class="text-danger req-ktp">*</span></label>
            <select name="ktp_kecamatan_kode" id="ktp_kecamatan_kode" class="form-select select2" {{ $isReadonly ?? false ? 'disabled' : '' }}>
                <option value="">-- Pilih Kab/Kota Dulu --</option>
            </select>
        </div>
        
        <div class="col-md-3">
            <label class="fw-bold mb-1">Desa/Kel. KTP <span class="text-danger req-ktp">*</span></label>
            <select name="ktp_desa_kode" id="ktp_desa_kode" class="form-select select2" {{ $isReadonly ?? false ? 'disabled' : '' }}>
                <option value="">-- Pilih Kecamatan Dulu --</option>
            </select>
        </div>
    </div>
</div>