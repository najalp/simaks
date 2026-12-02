{{-- resources/views/admin/wasit/_modal_dokumen.blade.php --}}
<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-file-upload me-2"></i>Tambah Dokumen Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.wasit.dokumen.store', $wasit->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jenis Dokumen <span class="text-danger">*</span></label>
                            <select name="tipe_dokumen" class="form-select" required>
                                <option value="sertifikat">Sertifikat Wasit</option>
                                <option value="lisensi">Lisensi Perwasitan</option>
                                <option value="profesi">Sertifikat Profesi</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Level/Tingkat <span class="text-muted">(Opsional)</span></label>
                            <input type="text" name="level" class="form-control" placeholder="Contoh: C Nasional, Daerah">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Nama Dokumen <span class="text-danger">*</span></label>
                            <input type="text" name="nama_dokumen" class="form-control" required placeholder="Contoh: Sertifikat Wasit Nasional C">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Penyelenggara <span class="text-danger">*</span></label>
                            <input type="text" name="penyelenggara" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nomor Dokumen</label>
                            <input type="text" name="nomor_dokumen" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Tanggal Terbit</label>
                            <input type="date" name="tanggal_terbit" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">TMT (Mulai Berlaku)</label>
                            <input type="date" name="tmt" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Berlaku Sampai</label>
                            <input type="date" name="tanggal_berakhir" class="form-control">
                            <small class="text-muted d-block mt-1" style="font-size: 11px;">Kosongkan jika seumur hidup</small>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Upload File (PDF/JPG) <span class="text-danger">*</span></label>
                            <input type="file" name="file_path" class="form-control" required accept=".pdf,.jpg,.jpeg,.png">
                            <div class="form-text">Format: PDF/JPG/PNG. Maksimal 5MB.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold"><i class="fas fa-save me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editDokumenModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-edit me-2"></i>Edit Dokumen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditDokumen" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jenis Dokumen <span class="text-danger">*</span></label>
                            <select name="tipe_dokumen" id="edit_tipe_dokumen" class="form-select" required>
                                <option value="sertifikat">Sertifikat Wasit</option>
                                <option value="lisensi">Lisensi Kepelatihan</option>
                                <option value="profesi">Sertifikat Profesi</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Level/Tingkat</label>
                            <input type="text" name="level" id="edit_level" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Nama Dokumen <span class="text-danger">*</span></label>
                            <input type="text" name="nama_dokumen" id="edit_nama_dokumen" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Penyelenggara <span class="text-danger">*</span></label>
                            <input type="text" name="penyelenggara" id="edit_penyelenggara" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nomor Dokumen</label>
                            <input type="text" name="nomor_dokumen" id="edit_nomor_dokumen" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Tanggal Terbit</label>
                            <input type="date" name="tanggal_terbit" id="edit_tanggal_terbit" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">TMT</label>
                            <input type="date" name="tmt" id="edit_tmt" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Berlaku Sampai</label>
                            <input type="date" name="tanggal_berakhir" id="edit_tanggal_berakhir" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Ganti File (Opsional)</label>
                            <input type="file" name="file_path" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            <div class="form-text">Biarkan kosong jika tidak ingin mengubah file.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold text-dark"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function editDokumen(data) {
        let url = "{{ route('admin.wasit.dokumen.update', ['wasit' => $wasit->id, 'dokumen' => ':id']) }}";
        url = url.replace(':id', data.id);
        document.getElementById('formEditDokumen').action = url;

        document.getElementById('edit_tipe_dokumen').value = data.tipe_dokumen;
        document.getElementById('edit_level').value = data.level;
        document.getElementById('edit_nama_dokumen').value = data.nama_dokumen;
        document.getElementById('edit_penyelenggara').value = data.penyelenggara;
        document.getElementById('edit_nomor_dokumen').value = data.nomor_dokumen;
        
        if(data.tanggal_terbit) document.getElementById('edit_tanggal_terbit').value = data.tanggal_terbit.split('T')[0];
        else document.getElementById('edit_tanggal_terbit').value = '';

        if(data.tmt) document.getElementById('edit_tmt').value = data.tmt.split('T')[0];
        else document.getElementById('edit_tmt').value = '';

        if(data.tanggal_berakhir) document.getElementById('edit_tanggal_berakhir').value = data.tanggal_berakhir.split('T')[0];
        else document.getElementById('edit_tanggal_berakhir').value = '';

        // Tampilkan Modal
        var myModal = new bootstrap.Modal(document.getElementById('editDokumenModal'));
        myModal.show();
    }
</script>