{{-- resources/views/admin/pelatih/_create_identity_alamat.blade.php --}}
<div class="col-md-12 mt-4">
    <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-map-marker-alt me-2 text-warning"></i>2. Alamat Domisili & KTP</h6>
</div>

<div class="col-md-12">
    <label class="fw-bold mb-1">Alamat Domisili Lengkap (Jalan/RT/RW) <span class="text-danger">*</span></label>
    <textarea name="alamat_detail" class="form-control" rows="2" required placeholder="Contoh: Jalan Mawar No. 10, RT 01 RW 02">{{ old('alamat_detail') }}</textarea>
</div>

<div class="col-md-3">
    <label class="fw-bold mb-1">Provinsi Domisili <span class="text-danger">*</span></label>
    <select name="provinsi_kode" id="province_id" class="form-select" required>
        <option value="">-- Pilih Provinsi --</option>
        @foreach($provinces as $prov)
            <option value="{{ $prov->kode }}" {{ old('provinsi_kode') == $prov->kode ? 'selected' : '' }}>
                {{ $prov->nama }}
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-3">
    <label class="fw-bold mb-1">Kab/Kota Domisili <span class="text-danger">*</span></label>
    <select name="kabupaten_kode" id="regency_id" class="form-select" disabled required>
        <option value="">-- Pilih Provinsi Dulu --</option>
    </select>
</div>

<div class="col-md-3">
    <label class="fw-bold mb-1">Kecamatan Domisili <span class="text-danger">*</span></label>
    <select name="kecamatan_kode" id="district_id" class="form-select" disabled required>
        <option value="">-- Pilih Kab/Kota Dulu --</option>
    </select>
</div>

<div class="col-md-3">
    <label class="fw-bold mb-1">Desa/Kel. Domisili <span class="text-danger">*</span></label>
    <select name="desa_kode" id="village_id" class="form-select" disabled required>
        <option value="">-- Pilih Kecamatan Dulu --</option>
    </select>
</div>

<div class="col-md-12 mt-4">
    <div class="form-check form-switch p-3 bg-light rounded border border-primary border-opacity-25 shadow-sm d-flex align-items-center">
        <input class="form-check-input ms-0 me-3 mt-0" type="checkbox" id="sama_dengan_domisili" name="is_ktp_sama" value="1" style="width: 40px; height: 20px; cursor: pointer;" 
            {{ old('is_ktp_sama', '1') == '1' ? 'checked' : '' }}>
        <label class="form-check-label fw-bold text-primary mb-0 mt-1" for="sama_dengan_domisili" style="cursor: pointer;">
            <i class="fas fa-check-double me-1"></i> Alamat Sesuai KTP sama dengan Alamat Domisili
        </label>
    </div>
</div>

<div class="col-md-12" id="form_alamat_ktp" style="display: none;">
    <div class="row g-3 p-3 border rounded bg-white shadow-sm mt-1">
        <div class="col-md-12">
            <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-id-badge me-2 text-info"></i>Alamat Sesuai KTP</h6>
        </div>
        
        <div class="col-md-12">
            <label class="fw-bold mb-1">Alamat KTP Lengkap <span class="text-danger">*</span></label>
            <textarea name="ktp_alamat_detail" class="form-control" rows="2" placeholder="Alamat sesuai yang tertera di KTP">{{ old('ktp_alamat_detail') }}</textarea>
        </div>

        <div class="col-md-3">
            <label class="fw-bold mb-1">Provinsi KTP <span class="text-danger">*</span></label>
            <select name="ktp_provinsi_kode" id="ktp_province_id" class="form-select">
                <option value="">-- Pilih Provinsi --</option>
                @foreach($provinces as $prov)
                    <option value="{{ $prov->kode }}" {{ old('ktp_provinsi_kode') == $prov->kode ? 'selected' : '' }}>{{ $prov->nama }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="col-md-3">
            <label class="fw-bold mb-1">Kab/Kota KTP <span class="text-danger">*</span></label>
            <select name="ktp_kabupaten_kode" id="ktp_regency_id" class="form-select" disabled>
                <option value="">-- Pilih Provinsi Dulu --</option>
            </select>
        </div>
        
        <div class="col-md-3">
            <label class="fw-bold mb-1">Kecamatan KTP <span class="text-danger">*</span></label>
            <select name="ktp_kecamatan_kode" id="ktp_district_id" class="form-select" disabled>
                <option value="">-- Pilih Kab/Kota Dulu --</option>
            </select>
        </div>
        
        <div class="col-md-3">
            <label class="fw-bold mb-1">Desa/Kel. KTP <span class="text-danger">*</span></label>
            <select name="ktp_desa_kode" id="ktp_village_id" class="form-select" disabled>
                <option value="">-- Pilih Kecamatan Dulu --</option>
            </select>
        </div>
    </div>
</div>