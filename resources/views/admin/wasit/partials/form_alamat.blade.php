{{-- resources/views/admin/wasit/partials/form_alamat.blade.php --}}

@php
    $get = fn($k) => old($k, isset($wasit) ? $wasit->$k : null);
@endphp

<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-light fw-bold">
        <i class="fa fa-map-marked-alt me-2"></i> Alamat Rumah
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-3 mb-3">
                <label for="provinsi" class="form-label">Provinsi</label>
                <select id="provinsi" name="provinsi_kode"
                        class="form-select @error('provinsi_kode') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Provinsi --</option>
                </select>
                @error('provinsi_kode')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="kabupaten" class="form-label">Kabupaten/Kota</label>
                <select id="kabupaten" name="kabupaten_kode"
                        class="form-select @error('kabupaten_kode') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Kabupaten/Kota --</option>
                </select>
                @error('kabupaten_kode')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="kecamatan" class="form-label">Kecamatan</label>
                <select id="kecamatan" name="kecamatan_kode"
                        class="form-select @error('kecamatan_kode') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Kecamatan --</option>
                </select>
                @error('kecamatan_kode')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="desa" class="form-label">Desa/Kelurahan</label>
                <select id="desa" name="desa_kode"
                        class="form-select @error('desa_kode') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Desa/Kelurahan --</option>
                </select>
                @error('desa_kode')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="mb-3">
            <label for="alamat_detail" class="form-label">Alamat Detail Rumah</label>
            <textarea id="alamat_detail" name="alamat_detail" rows="3"
                      class="form-control @error('alamat_detail') is-invalid @enderror"
                      placeholder="Masukkan alamat lengkap rumah (jalan, gang, nomor rumah, dll)" required>{{ 
                $get('alamat_detail') 
            }}</textarea>
            @error('alamat_detail')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    </div>
</div>
