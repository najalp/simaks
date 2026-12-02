{{-- resources/views/admin/tenaga_pendukung/_peran.blade.php --}}

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="card-title fw-bold text-dark mb-0">Master Data Peran Pendukung</h4>
                <p class="text-muted small mb-0 mt-1">Kelola kategori Tim (Medis, Performa, dll) dan peran staf di dalamnya.</p>
            </div>
            
            <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPeran">
                <i class="fa fa-plus me-1"></i> Tambah Peran
            </button>
        </div>
    </div>
    
    <div class="card-body px-0 pb-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th style="width: 5%" class="text-center">No</th>
                        <th style="width: 25%" class="ps-4">Kategori Tim</th>
                        <th style="width: 35%">Nama Peran (Jabatan)</th>
                        <th style="width: 15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($masterPerans ?? [] as $index => $item)
                        <tr>
                            <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                            <td class="ps-4 fw-bold text-dark">{{ $item->kategori_tim }}</td>
                            <td>
                                <span class="badge bg-primary-gradient px-3 py-2" style="font-size: 13px;">{{ $item->nama_peran }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button class="btn btn-sm btn-warning shadow-sm" data-bs-toggle="tooltip" title="Edit Peran"
                                            onclick="editMasterPeran({{ $item->id }}, '{{ $item->kategori_tim }}', '{{ $item->nama_peran }}')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.master-peran-pendukung.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus peran ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger shadow-sm" data-bs-toggle="tooltip" title="Hapus Peran">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                                <h6>Belum ada data master peran pendukung.</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahPeran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.master-peran-pendukung.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white" style="border-radius: 8px 8px 0 0;">
                    <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Master Peran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light">
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Kategori Tim <span class="text-danger">*</span></label>
                        <select name="kategori_tim" class="form-select shadow-sm" required>
                            <option value="">-- Pilih Kategori Tim --</option>
                            <option value="Tim Medis dan Kesehatan">Tim Medis dan Kesehatan</option>
                            <option value="Tim Performa dan Fisik">Tim Performa dan Fisik</option>
                            <option value="Tim Teknik dan Analisis">Tim Teknik dan Analisis</option>
                            <option value="Tim Psikologi dan Dukungan">Tim Psikologi dan Dukungan</option>
                            <option value="Manajemen dan Operasional">Manajemen dan Operasional</option>
                        </select>
                        <div class="form-text small">Pilih kelompok/divisi tempat peran ini berada.</div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Nama Peran / Jabatan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_peran" class="form-control shadow-sm" placeholder="Contoh: Ahli Gizi Olahraga..." required>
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

<div class="modal fade" id="modalEditPeran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form id="formEditPeran" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning text-dark" style="border-radius: 8px 8px 0 0;">
                    <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Master Peran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light">
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Kategori Tim <span class="text-danger">*</span></label>
                        <select name="kategori_tim" id="edit_kategori_tim" class="form-select shadow-sm" required>
                            <option value="Tim Medis dan Kesehatan">Tim Medis dan Kesehatan</option>
                            <option value="Tim Performa dan Fisik">Tim Performa dan Fisik</option>
                            <option value="Tim Teknik dan Analisis">Tim Teknik dan Analisis</option>
                            <option value="Tim Psikologi dan Dukungan">Tim Psikologi dan Dukungan</option>
                            <option value="Manajemen dan Operasional">Manajemen dan Operasional</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Nama Peran / Jabatan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_peran" id="edit_nama_peran" class="form-control shadow-sm" required>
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
    function editMasterPeran(id, kategori, nama) {
        const url = "{{ url('admin/master-peran-pendukung') }}/" + id;
        document.getElementById('formEditPeran').action = url;
        
        document.getElementById('edit_kategori_tim').value = kategori;
        document.getElementById('edit_nama_peran').value = nama;
        
        var modalEdit = new bootstrap.Modal(document.getElementById('modalEditPeran'));
        modalEdit.show();
    }
</script>