{{-- resources/views/admin/wasit/_lisensi.blade.php --}}
<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="card-title fw-bold text-dark mb-0">Master Standar Lisensi Wasit</h4>
                <p class="text-muted small mb-0 mt-1">Kelola standar tingkat dan skala lisensi wasit secara universal.</p>
            </div>
            <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahLisensi">
                <i class="fa fa-plus me-1"></i> Tambah Master Lisensi
            </button>
        </div>
    </div>
    
    <div class="card-body px-0 pb-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th style="width: 5%" class="text-center">No</th>
                        <th style="width: 20%" class="ps-4">Skala Yurisdiksi</th>
                        <th style="width: 30%">Jenjang Kualifikasi (Level)</th>
                        <th style="width: 30%">Keterangan Standar</th>
                        <th style="width: 15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($masterLisensis as $index => $item)
                        <tr>
                            <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                            <td class="ps-4 fw-bold text-dark">
                                @if($item->tingkat_skala == 'Internasional')
                                    <span class="badge bg-danger-gradient shadow-sm"><i class="fas fa-globe-americas me-1"></i>Internasional</span>
                                @elseif($item->tingkat_skala == 'Nasional')
                                    <span class="badge bg-warning-gradient text-dark shadow-sm"><i class="fas fa-flag me-1"></i>Nasional</span>
                                @else
                                    <span class="badge bg-info-gradient shadow-sm"><i class="fas fa-map-marker-alt me-1"></i>Daerah</span>
                                @endif
                            </td>
                            <td>
                                <strong class="text-primary">{{ $item->jenjang_level }}</strong>
                            </td>
                            <td class="small text-muted">{{ $item->keterangan ?? '-' }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button class="btn btn-sm btn-warning shadow-sm" title="Edit Lisensi"
                                            onclick="editMasterLisensiWasit({{ $item->id }}, '{{ $item->tingkat_skala }}', '{{ $item->jenjang_level }}', '{{ $item->keterangan }}')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.master-lisensi-wasit.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data master lisensi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger shadow-sm" title="Hapus Lisensi">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                                <h6>Belum ada master data lisensi yang ditambahkan.</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahLisensi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.master-lisensi-wasit.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white" style="border-radius: 8px 8px 0 0;">
                    <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Master Lisensi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light">
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Skala Yurisdiksi <span class="text-danger">*</span></label>
                        <select name="tingkat_skala" class="form-select shadow-sm" required>
                            <option value="">-- Pilih Skala Lisensi --</option>
                            <option value="Daerah">Daerah (Kab/Kota/Provinsi)</option>
                            <option value="Nasional">Nasional (Indonesia)</option>
                            <option value="Internasional">Internasional / Kontinental</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Jenjang Kualifikasi / Level Universal <span class="text-danger">*</span></label>
                        <input type="text" name="jenjang_level" class="form-control shadow-sm" placeholder="Contoh: Lisensi C1 PSSI" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Keterangan / Standar Kepemimpinan</label>
                        <textarea name="keterangan" class="form-control shadow-sm" rows="2" placeholder="Contoh: Dapat memimpin Liga Nasional..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-white">
                    <button type="button" class="btn btn-secondary shadow-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold shadow-sm"><i class="fas fa-save me-1"></i> Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditLisensiWasit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form id="formEditLisensiWasit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning text-dark" style="border-radius: 8px 8px 0 0;">
                    <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Master Lisensi Wasit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light">
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Skala Yurisdiksi <span class="text-danger">*</span></label>
                        <select name="tingkat_skala" id="edit_tingkat_skala_wasit" class="form-select shadow-sm" required>
                            <option value="Daerah">Daerah (Kab/Kota/Provinsi)</option>
                            <option value="Nasional">Nasional (Indonesia)</option>
                            <option value="Internasional">Internasional / Kontinental</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Jenjang Kualifikasi / Level Universal <span class="text-danger">*</span></label>
                        <input type="text" name="jenjang_level" id="edit_jenjang_level_wasit" class="form-control shadow-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Keterangan / Standar Kepemimpinan</label>
                        <textarea name="keterangan" id="edit_keterangan_wasit" class="form-control shadow-sm" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-white">
                    <button type="button" class="btn btn-secondary shadow-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold text-dark shadow-sm"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function editMasterLisensiWasit(id, skala, jenjang, keterangan) {
        const url = "{{ url('admin/master-lisensi-wasit') }}/" + id;
        document.getElementById('formEditLisensiWasit').action = url;
        
        document.getElementById('edit_tingkat_skala_wasit').value = skala;
        document.getElementById('edit_jenjang_level_wasit').value = jenjang;
        document.getElementById('edit_keterangan_wasit').value = (keterangan !== '-') ? keterangan : '';
        
        var modalEdit = new bootstrap.Modal(document.getElementById('modalEditLisensiWasit'));
        modalEdit.show();
    }
</script>