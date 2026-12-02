{{-- resources/views/admin/pengurus-pb/_edit_legal.blade.php --}}
<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-body">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-success-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-map-marked-alt text-white fa-lg"></i>
            </div>
            <h5 class="card-title fw-bold text-success mb-0">Legalitas & Domisili</h5>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <label class="fw-bold mb-1">Nomor SK Pengukuhan</label>
                <input type="text" name="nomor_sk" class="form-control" 
                       value="{{ old('nomor_sk', $pengurusPb->nomor_sk) }}" 
                       style="border-radius: 6px;">
            </div>
            <div class="col-md-6">
                <label class="fw-bold mb-1">Tanggal SK</label>
                <input type="date" name="tanggal_sk" class="form-control" 
                       value="{{ old('tanggal_sk', $pengurusPb->tanggal_sk) }}" 
                       style="border-radius: 6px;">
            </div>
            
            <div class="col-md-3">
                <label class="fw-bold mb-1">Masa Bakti Mulai</label>
                <div class="input-group">
                    <span class="input-group-text">Thn</span>
                    <input type="number" name="masa_bakti_mulai" class="form-control" 
                           value="{{ old('masa_bakti_mulai', $pengurusPb->masa_bakti_mulai) }}" 
                           placeholder="2024" min="2000">
                </div>
            </div>
            <div class="col-md-3">
                <label class="fw-bold mb-1">Masa Bakti Selesai</label>
                <div class="input-group">
                    <span class="input-group-text">Thn</span>
                    <input type="number" name="masa_bakti_selesai" class="form-control" 
                           value="{{ old('masa_bakti_selesai', $pengurusPb->masa_bakti_selesai) }}" 
                           placeholder="2028" min="2000">
                </div>
            </div>
            <div class="col-md-6">
                <label class="fw-bold mb-1">Upload File SK (PDF)</label>
                <input type="file" name="file_sk" class="form-control" accept="application/pdf" style="border-radius: 6px;">
                @if($pengurusPb->file_sk)
                    <div class="mt-2">
                        <a href="{{ asset('storage/'.$pengurusPb->file_sk) }}" target="_blank" class="badge badge-info">
                            <i class="fas fa-download me-1"></i> Lihat SK Saat Ini
                        </a>
                        <small class="text-muted ms-2">Upload baru untuk mengganti</small>
                    </div>
                @else
                    <small class="text-muted">Format: PDF, Max: 5MB</small>
                @endif
            </div>

            <div class="col-md-12"><hr class="my-2"></div>
            
            <div class="col-md-12">
                <h6 class="fw-bold text-success mb-3"><i class="fas fa-map-pin me-2"></i>Alamat Sekretariat Lengkap</h6>
            </div>

            <div class="col-md-12">
                <label class="fw-bold mb-1">Jalan / Komplek / RT & RW</label>
                <textarea name="alamat_sekretariat" class="form-control" rows="2" style="border-radius: 6px;">{{ old('alamat_sekretariat', $pengurusPb->alamat_sekretariat) }}</textarea>
            </div>

            <div class="col-md-3">
                <label class="fw-bold mb-1">Provinsi</label>
                <select name="province_id" id="province_id" class="form-select select2">
                    <option value="">-- Pilih Provinsi --</option>
                    @foreach($provinces as $prov)
                        <option value="{{ $prov->kode }}" {{ $prov->kode == $pengurusPb->province_id ? 'selected' : '' }}>
                            {{ $prov->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="fw-bold mb-1">Kabupaten/Kota</label>
                <select name="regency_id" id="regency_id" class="form-select select2" disabled>
                    <option value="">-- Pilih Kab/Kota --</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="fw-bold mb-1">Kecamatan</label>
                <select name="district_id" id="district_id" class="form-select select2" disabled>
                    <option value="">-- Pilih Kecamatan --</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="fw-bold mb-1">Desa/Kelurahan</label>
                <select name="village_id" id="village_id" class="form-select select2" disabled>
                    <option value="">-- Pilih Desa --</option>
                </select>
            </div>

        </div>
    </div>
</div>