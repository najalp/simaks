{{-- resources/views/admin/wasit/dokumen/_form_fields.blade.php --}}

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Tipe Dokumen <span class="text-danger">*</span></label>
        <select id="tipe_dokumen" name="tipe_dokumen" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="sertifikat" {{ old('tipe_dokumen', $dokumen->tipe_dokumen ?? '') == 'sertifikat' ? 'selected' : '' }}>Sertifikat</option>
            <option value="lisensi" {{ old('tipe_dokumen', $dokumen->tipe_dokumen ?? '') == 'lisensi' ? 'selected' : '' }}>Lisensi</option>
            <option value="profesi" {{ old('tipe_dokumen', $dokumen->tipe_dokumen ?? '') == 'profesi' ? 'selected' : '' }}>Profesi</option>
            <option value="lainnya" {{ old('tipe_dokumen', $dokumen->tipe_dokumen ?? '') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Level / Kategori</label>
        <input type="text"
               id="level"
               name="level"
               class="form-control"
               placeholder="Contoh: Nasional"
               value="{{ old('level', $dokumen->level ?? '') }}">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Nama Dokumen <span class="text-danger">*</span></label>
    <input type="text"
           id="nama_dokumen"
           name="nama_dokumen"
           class="form-control"
           value="{{ old('nama_dokumen', $dokumen->nama_dokumen ?? '') }}"
           required>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Penyelenggara <span class="text-danger">*</span></label>
        <input type="text"
               id="penyelenggara"
               name="penyelenggara"
               class="form-control"
               value="{{ old('penyelenggara', $dokumen->penyelenggara ?? '') }}"
               required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Nomor Dokumen</label>
        <input type="text"
               id="nomor_dokumen"
               name="nomor_dokumen"
               class="form-control"
               value="{{ old('nomor_dokumen', $dokumen->nomor_dokumen ?? '') }}">
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Tanggal Terbit</label>
        <input type="date"
               id="tanggal_terbit"
               name="tanggal_terbit"
               value="{{ old('tanggal_terbit', isset($dokumen->tanggal_terbit) ? $dokumen->tanggal_terbit->format('Y-m-d') : '') }}"
               class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">TMT</label>
        <input type="date"
               id="tmt"
               name="tmt"
               value="{{ old('tmt', isset($dokumen->tmt) ? $dokumen->tmt->format('Y-m-d') : '') }}"
               class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Berlaku Sampai</label>
        <input type="date"
               id="tanggal_berakhir"
               name="tanggal_berakhir"
               value="{{ old('tanggal_berakhir', isset($dokumen->tanggal_berakhir) ? $dokumen->tanggal_berakhir->format('Y-m-d') : '') }}"
               class="form-control">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">File Bukti (Max 5MB)</label>
    <input type="file"
           name="file_path"
           class="form-control"
           accept=".pdf,.jpg,.jpeg,.png">

    @if(isset($isEdit) && $isEdit && isset($dokumen))
        <div class="form-text text-info">
            Biarkan kosong jika tidak ingin mengubah file.<br>
            @if($dokumen->file_path)
                <a href="{{ asset('storage/'.$dokumen->file_path) }}" target="_blank">
                    <i class="fa fa-file-alt"></i> Lihat File Saat Ini
                </a>
            @endif
        </div>
    @endif
</div>
