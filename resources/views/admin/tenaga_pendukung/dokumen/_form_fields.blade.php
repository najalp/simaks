{{-- resources/views/admin/tenaga_pendukung/dokumen/_form_fields.blade.php --}}

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Tipe Dokumen</label>
        <select id="tipe_dokumen" name="tipe_dokumen" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="sertifikat">Sertifikat</option>
            <option value="lisensi">Lisensi</option>
            <option value="profesi">Profesi / Kompetensi</option>
            <option value="pelatihan">Pelatihan</option>
            <option value="lainnya">Lainnya</option>
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Level / Kategori</label>
        <input type="text" id="level" name="level"
            class="form-control"
            placeholder="Contoh: Nasional, Provinsi, Internasional">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Nama Dokumen</label>
    <input type="text" id="nama_dokumen" name="nama_dokumen"
        class="form-control" required
        placeholder="Masukkan nama dokumen">
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Penyelenggara</label>
        <input type="text" id="penyelenggara" name="penyelenggara"
            class="form-control" required
            placeholder="Contoh: Kemenpora, KONI, dll">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Nomor Dokumen</label>
        <input type="text" id="nomor_dokumen" name="nomor_dokumen"
            class="form-control"
            placeholder="Isi nomor dokumen (opsional)">
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Tanggal Terbit</label>
        <input type="date" id="tanggal_terbit" name="tanggal_terbit" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">TMT</label>
        <input type="date" id="tmt" name="tmt" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Berlaku Sampai</label>
        <input type="date" id="tanggal_berakhir" name="tanggal_berakhir" class="form-control">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">File Bukti (Max 5MB)</label>
    <input type="file" name="file_path" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
    
    @if(isset($isEdit) && $isEdit)
        <div class="form-text text-info">
            Biarkan kosong jika tidak ingin mengubah file.
        </div>
    @endif
</div>
