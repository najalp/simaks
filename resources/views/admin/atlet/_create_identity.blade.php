{{-- resources/views/admin/atlet/_create_identity.blade.php --}}
<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-body">
        
        <div class="d-flex align-items-center mb-4">
            <div class="bg-primary-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user-plus text-white fa-lg"></i>
            </div>
            <h5 class="card-title fw-bold text-primary mb-0">Formulir Pendaftaran Atlet Baru</h5>
        </div>

        @if(session('error'))
            <div class="alert alert-danger shadow-sm border-0 mb-4">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            </div>
        @endif

        <div class="row g-4">
            
            <div class="col-md-12">
                <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-id-card me-2 text-info"></i>1. Informasi Personal</h6>
            </div>

            <div class="col-md-12">
                <label class="fw-bold mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap" class="form-control border-2 @error('nama_lengkap') is-invalid border-danger @enderror" value="{{ old('nama_lengkap') }}" required placeholder="Sesuai KTP/Akte">
                @error('nama_lengkap') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">NIK (KTP/KIA)</label>
                <input type="number" name="nik" class="form-control border-2 @error('nik') is-invalid border-danger @enderror" value="{{ old('nik') }}" placeholder="16 digit NIK (Opsional)">
                @error('nik') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="fw-bold mb-1">Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="gender" class="form-select border-2 @error('gender') is-invalid border-danger @enderror" required>
                    <option value="" disabled selected>-- Pilih Gender --</option>
                    <option value="putra" {{ old('gender') == 'putra' ? 'selected' : '' }}>Putra</option>
                    <option value="putri" {{ old('gender') == 'putri' ? 'selected' : '' }}>Putri</option>
                </select>
                @error('gender') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control border-2" value="{{ old('tempat_lahir') }}" placeholder="Kota kelahiran">
            </div>
            <div class="col-md-6">
                <label class="fw-bold mb-1">Tanggal Lahir <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_lahir" class="form-control border-2 @error('tanggal_lahir') is-invalid border-danger @enderror" value="{{ old('tanggal_lahir') }}" required>
                @error('tanggal_lahir') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">Tinggi Badan</label>
                <div class="input-group">
                    <input type="number" name="tinggi_badan" class="form-control border-2" value="{{ old('tinggi_badan') }}" placeholder="Opsional">
                    <span class="input-group-text bg-light border-2">cm</span>
                </div>
            </div>
            <div class="col-md-6">
                <label class="fw-bold mb-1">Berat Badan</label>
                <div class="input-group">
                    <input type="number" name="berat_badan" class="form-control border-2" value="{{ old('berat_badan') }}" placeholder="Opsional">
                    <span class="input-group-text bg-light border-2">kg</span>
                </div>
            </div>

            <div class="col-md-12 mt-2">
                <label class="fw-bold mb-1">Agama</label>
                <select name="agama" class="form-select border-2">
                    <option value="">-- Pilih Agama --</option>
                    <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                    <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen Protestan</option>
                    <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                    <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                    <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                    <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                </select>
            </div>

            <div class="col-md-12 mt-4">
                <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-map-marker-alt me-2 text-warning"></i>2. Kontak & Alamat Domisili (Tempat Tinggal Saat Ini)</h6>
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">Email Resmi <span class="text-danger">*</span></label>
                <div class="input-group has-validation">
                    <span class="input-group-text border-2"><i class="fa fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control border-2 @error('email') is-invalid border-danger @enderror" placeholder="atlet@dispora.com" required value="{{ old('email') }}">
                    @error('email') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">No. HP / WhatsApp <span class="text-danger">*</span></label>
                <div class="input-group has-validation">
                    <span class="input-group-text border-2"><i class="fa fa-phone"></i></span>
                    <input type="text" name="no_hp" class="form-control border-2 @error('no_hp') is-invalid border-danger @enderror" value="{{ old('no_hp') }}" placeholder="08..." required>
                    @error('no_hp') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-12 mt-3">
                <label class="fw-bold mb-1">Alamat Domisili Lengkap <span class="text-danger">*</span></label>
                <textarea name="alamat_detail" class="form-control border-2 @error('alamat_detail') is-invalid border-danger @enderror" rows="2" placeholder="Jalan/RT/RW Domisili" required>{{ old('alamat_detail') }}</textarea>
                @error('alamat_detail') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="fw-bold mb-1">Provinsi Domisili <span class="text-danger">*</span></label>
                <select name="provinsi_kode" id="province_id" class="form-select border-2 @error('provinsi_kode') is-invalid border-danger @enderror" required>
                    <option value="">-- Pilih Provinsi --</option>
                    @if(isset($provinces))
                        @foreach($provinces as $prov)
                            <option value="{{ $prov->kode }}" {{ old('provinsi_kode') == $prov->kode ? 'selected' : '' }}>{{ $prov->nama }}</option>
                        @endforeach
                    @endif
                </select>
                @error('provinsi_kode') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-3">
                <label class="fw-bold mb-1">Kab/Kota Domisili <span class="text-danger">*</span></label>
                <select name="kabupaten_kode" id="regency_id" class="form-select border-2 @error('kabupaten_kode') is-invalid border-danger @enderror" required disabled>
                    <option value="">-- Pilih Kab/Kota --</option>
                </select>
                @error('kabupaten_kode') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-3">
                <label class="fw-bold mb-1">Kec. Domisili <span class="text-danger">*</span></label>
                <select name="kecamatan_kode" id="district_id" class="form-select border-2 @error('kecamatan_kode') is-invalid border-danger @enderror" required disabled>
                    <option value="">-- Pilih Kecamatan --</option>
                </select>
                @error('kecamatan_kode') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-3">
                <label class="fw-bold mb-1">Desa/Kel. Domisili <span class="text-danger">*</span></label>
                <select name="desa_kode" id="village_id" class="form-select border-2 @error('desa_kode') is-invalid border-danger @enderror" required disabled>
                    <option value="">-- Pilih Desa --</option>
                </select>
                @error('desa_kode') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-12 mt-4">
                <div class="form-check form-switch p-3 bg-light rounded border border-primary border-opacity-25 shadow-sm d-flex align-items-center">
                    <input class="form-check-input ms-0 me-3 mt-0" type="checkbox" id="sama_dengan_domisili" name="is_ktp_sama" value="1" style="width: 40px; height: 20px; cursor: pointer;" {{ old('is_ktp_sama', '1') == '1' ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold text-primary mb-0 mt-1" for="sama_dengan_domisili" style="cursor: pointer;">
                        <i class="fas fa-check-double me-1"></i> Alamat Sesuai KTP sama dengan Alamat Domisili
                    </label>
                </div>
            </div>

            <div class="col-md-12" id="form_alamat_ktp" style="display: none;">
                <div class="row g-3 p-3 border rounded bg-white shadow-sm mt-1">
                    <div class="col-md-12">
                        <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-id-badge me-2 text-info"></i>Alamat Asal Sesuai KTP</h6>
                    </div>
                    
                    <div class="col-md-12">
                        <label class="fw-bold mb-1">Alamat KTP Lengkap <span class="text-danger">*</span></label>
                        <textarea name="ktp_alamat_detail" class="form-control border-2 @error('ktp_alamat_detail') is-invalid border-danger @enderror" rows="2" placeholder="Alamat sesuai yang tertera di KTP asal">{{ old('ktp_alamat_detail') }}</textarea>
                        @error('ktp_alamat_detail') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="fw-bold mb-1">Provinsi KTP <span class="text-danger">*</span></label>
                        <select name="ktp_provinsi_kode" id="ktp_province_id" class="form-select border-2 @error('ktp_provinsi_kode') is-invalid border-danger @enderror">
                            <option value="">-- Pilih Provinsi --</option>
                            @if(isset($provinces))
                                @foreach($provinces as $prov)
                                    <option value="{{ $prov->kode }}" {{ old('ktp_provinsi_kode') == $prov->kode ? 'selected' : '' }}>{{ $prov->nama }}</option>
                                @endforeach
                            @endif
                        </select>
                        @error('ktp_provinsi_kode') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="col-md-3">
                        <label class="fw-bold mb-1">Kab/Kota KTP <span class="text-danger">*</span></label>
                        <select name="ktp_kabupaten_kode" id="ktp_regency_id" class="form-select border-2 @error('ktp_kabupaten_kode') is-invalid border-danger @enderror" disabled>
                            <option value="">-- Pilih Kab/Kota --</option>
                        </select>
                        @error('ktp_kabupaten_kode') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="col-md-3">
                        <label class="fw-bold mb-1">Kecamatan KTP <span class="text-danger">*</span></label>
                        <select name="ktp_kecamatan_kode" id="ktp_district_id" class="form-select border-2 @error('ktp_kecamatan_kode') is-invalid border-danger @enderror" disabled>
                            <option value="">-- Pilih Kecamatan --</option>
                        </select>
                        @error('ktp_kecamatan_kode') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="col-md-3">
                        <label class="fw-bold mb-1">Desa/Kel. KTP <span class="text-danger">*</span></label>
                        <select name="ktp_desa_kode" id="ktp_village_id" class="form-select border-2 @error('ktp_desa_kode') is-invalid border-danger @enderror" disabled>
                            <option value="">-- Pilih Desa --</option>
                        </select>
                        @error('ktp_desa_kode') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>


            <div class="col-md-12 mt-4">
                <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-user-graduate me-2 text-primary"></i>3. Data Keluarga & Pendidikan <span class="badge bg-light text-muted ms-2 fw-normal">Opsional</span></h6>
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">Nama Ayah</label>
                <input type="text" name="nama_ayah" class="form-control border-2" value="{{ old('nama_ayah') }}" placeholder="Nama Ayah Kandung">
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">Nama Ibu</label>
                <input type="text" name="nama_ibu" class="form-control border-2" value="{{ old('nama_ibu') }}" placeholder="Nama Ibu Kandung">
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">Asal Sekolah</label>
                <input type="text" name="asal_sekolah" class="form-control border-2" value="{{ old('asal_sekolah') }}" placeholder="Contoh: SMAN 1 Banjarmasin">
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">Nomor Induk Siswa Nasional (NISN)</label>
                <input type="number" name="nisn" class="form-control border-2" value="{{ old('nisn') }}" placeholder="Masukkan 10 Digit NISN">
            </div>

            <div class="col-md-12 mt-4">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h6 class="fw-bold text-dark mb-0"><i class="fas fa-medal me-2 text-success"></i>4. Data Keolahragaan & Pelatih</h6>
                    <button type="button" class="btn btn-sm btn-primary fw-bold shadow-sm" id="btn-add-keolahragaan">
                        <i class="fas fa-plus me-1"></i> Tambah Cabor / Nomor
                    </button>
                </div>
            </div>

            @error('cabor_id')
                <div class="col-md-12 mt-0">
                    <div class="alert alert-danger py-2 mb-2" style="font-size: 13px;">
                        <i class="fas fa-exclamation-circle me-1"></i> Anda wajib memilih minimal 1 Cabang Olahraga!
                    </div>
                </div>
            @enderror

            <div class="col-md-12" id="keolahragaan-container">
                <div class="keolahragaan-item bg-light p-3 rounded border-2 mb-3 position-relative">
                    
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-2 me-2 btn-remove-item" style="display: none;" title="Hapus Baris Ini">
                        <i class="fas fa-times"></i>
                    </button>

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="fw-bold mb-1" style="font-size: 13px;">Cabor <span class="text-danger">*</span></label>
                            <select name="cabor_id[]" class="form-select border-primary fw-bold select-cabor" required>
                                <option value="" disabled selected>-- Pilih Cabor --</option>
                                @foreach($cabors as $cb)
                                    <option value="{{ $cb->id }}">{{ $cb->nama_cabor }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold mb-1" style="font-size: 13px;">Nomor Tanding</label>
                            <select name="cabor_nomor_id[]" class="form-select border-2 select-nomor" disabled>
                                <option value="">-- Tunggu Cabor --</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold mb-1" style="font-size: 13px;">Spesialisasi</label>
                            <select name="cabor_spesialis_id[]" class="form-select border-2 select-spesialis" disabled>
                                <option value="">-- Tunggu Nomor --</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold mb-1" style="font-size: 13px;">Pelatih <span class="text-muted fw-normal">(Opsional)</span></label>
                            <select name="pelatih_id[]" class="form-select border-2 select-pelatih" disabled>
                                <option value="">-- Tunggu Cabor --</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mt-1">
                <label class="fw-bold mb-1">Kategori Atlet</label>
                <select name="kategori_atlet_id" class="form-select border-2">
                    <option value="">-- Tidak Ada Kategori --</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" {{ old('kategori_atlet_id') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mt-1">
                <label class="fw-bold mb-1">Asal Pembinaan <span class="badge bg-light text-muted ms-1 fw-normal">Opsional</span></label>
                <select name="asal_pembinaan" class="form-select border-2">
                    <option value="">-- Pilih Tipe --</option>
                    <option value="PPLP/SPOBNAS" {{ old('asal_pembinaan') == 'PPLP/SPOBNAS' ? 'selected' : '' }}>PPLP/SPOBNAS</option>
                    <option value="PPLPD" {{ old('asal_pembinaan') == 'PPLPD' ? 'selected' : '' }}>PPLPD</option>
                    <option value="SLOMPN" {{ old('asal_pembinaan') == 'SLOMPN' ? 'selected' : '' }}>SLOMPN</option>
                    <option value="SKODY" {{ old('asal_pembinaan') == 'SKODY' ? 'selected' : '' }}>SKODY</option>
                    <option value="CYATC" {{ old('asal_pembinaan') == 'CYATC' ? 'selected' : '' }}>CYATC</option>
                    <option value="SKO" {{ old('asal_pembinaan') == 'SKO' ? 'selected' : '' }}>SKO</option>
                    <option value="Klub" {{ old('asal_pembinaan') == 'Klub' ? 'selected' : '' }}>Klub / Perkumpulan</option>
                    <option value="Mandiri" {{ old('asal_pembinaan') == 'Mandiri' ? 'selected' : '' }}>Mandiri</option>
                    <option value="Lainnya" {{ old('asal_pembinaan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            <div class="col-md-4 mt-1">
                <label class="fw-bold mb-1">Nama Tempat Pembinaan</label>
                <input type="text" name="nama_pembinaan" class="form-control border-2" value="{{ old('nama_pembinaan') }}" placeholder="Contoh: PB Djarum">
            </div>

            <div class="col-md-12 mt-4">
                <h6 class="fw-bold text-dark mb-1 border-bottom pb-2">
                    <i class="fas fa-heartbeat me-2 text-danger"></i>5. Data Jaminan Sosial (BPJS) 
                    <span class="badge bg-light text-muted ms-2 fw-normal">Opsional</span>
                </h6>
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">No. BPJS Kesehatan</label>
                <input type="number" name="bpjs_kesehatan" class="form-control border-2" value="{{ old('bpjs_kesehatan') }}" placeholder="Masukkan Nomor BPJS Kesehatan">
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">No. BPJS Ketenagakerjaan</label>
                <input type="number" name="bpjs_ketenagakerjaan" class="form-control border-2" value="{{ old('bpjs_ketenagakerjaan') }}" placeholder="Masukkan Nomor BPJS Ketenagakerjaan">
            </div>

            <div class="col-md-12 mt-4">
                <h6 class="fw-bold text-dark mb-1 border-bottom pb-2"><i class="fas fa-lock me-2 text-secondary"></i>6. Pengaturan Akun Login</h6>
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">Password</label>
                <div class="input-group has-validation">
                    <span class="input-group-text border-2"><i class="fa fa-key"></i></span>
                    <input type="password" name="password" id="pass_create" class="form-control border-2 @error('password') is-invalid border-danger @enderror" placeholder="Default: Tgl Lahir (DDMMYY)">
                    <span class="input-group-text bg-white border-2" onclick="togglePassword('pass_create', 'icon_pass')" style="cursor: pointer;">
                        <i class="fas fa-eye text-muted" id="icon_pass"></i>
                    </span>
                    @error('password') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                </div>
                <small class="text-muted" style="font-size: 11px;">Biarkan kosong jika ingin menggunakan password default.</small>
            </div>

            <div class="col-md-6">
                <label class="fw-bold mb-1">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text border-2"><i class="fa fa-check-circle"></i></span>
                    <input type="password" name="password_confirmation" id="conf_create" class="form-control border-2" placeholder="Ulangi password">
                    <span class="input-group-text bg-white border-2" onclick="togglePassword('conf_create', 'icon_conf')" style="cursor: pointer;">
                        <i class="fas fa-eye text-muted" id="icon_conf"></i>
                    </span>
                </div>
            </div>

        </div>
    </div>
</div>