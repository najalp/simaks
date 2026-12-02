{{-- resources/views/admin/pelatih/_edit_documents.blade.php --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius: 8px;">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold text-dark mb-0"><i class="fas fa-file-contract me-2 text-primary"></i>Dokumen Pendukung Pelatih</h5>
        <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="fas fa-plus me-1"></i> Tambah Dokumen
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Nama Dokumen</th>
                        <th>Jenis & Level</th>
                        <th>Nomor & Tanggal</th>
                        <th>Masa Berlaku</th>
                        <th class="text-center">File</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelatih->dokumen as $dok)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $dok->nama_dokumen }}</div>
                                <div class="small text-muted"><i class="fas fa-building me-1"></i>{{ $dok->penyelenggara }}</div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $dok->tipe_dokumen == 'sertifikat' ? 'success' : ($dok->tipe_dokumen == 'lisensi' ? 'warning' : 'info') }} mb-1">
                                    {{ ucfirst($dok->tipe_dokumen) }}
                                </span>
                                @if($dok->level)
                                    <div class="small text-muted">Lvl: {{ $dok->level }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="small text-dark fw-bold">{{ $dok->nomor_dokumen ?? '-' }}</div>
                                <div class="small text-muted">{{ $dok->tanggal_terbit ? $dok->tanggal_terbit->format('d M Y') : '-' }}</div>
                            </td>
                            <td>
                                @if($dok->tanggal_berakhir)
                                    @if($dok->tanggal_berakhir < now())
                                        <span class="badge bg-danger">Expired</span>
                                        <div class="small text-danger fw-bold mt-1">{{ $dok->tanggal_berakhir->format('d M Y') }}</div>
                                    @else
                                        <span class="badge bg-success">Aktif</span>
                                        <div class="small text-muted mt-1">{{ $dok->tanggal_berakhir->format('d M Y') }}</div>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">Seumur Hidup</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ asset('storage/'.$dok->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Lihat File">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-warning" onclick='editDokumen(@json($dok))' data-bs-toggle="tooltip" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.pelatih.dokumen.destroy', ['pelatih' => $pelatih->id, 'dokumen' => $dok->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus dokumen ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="mb-3">
                                    <div class="avatar avatar-xl">
                                        <span class="avatar-title rounded-circle border border-white bg-light text-muted">
                                            <i class="fas fa-folder-open fa-2x"></i>
                                        </span>
                                    </div>
                                </div>
                                <h6 class="fw-bold">Belum ada dokumen</h6>
                                <p class="small mb-0">Silakan tambahkan sertifikat, lisensi, atau dokumen pendukung lainnya.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-file-upload me-2"></i>Tambah Dokumen Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.pelatih.dokumen.store', $pelatih->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jenis Dokumen <span class="text-danger">*</span></label>
                            <select name="tipe_dokumen" class="form-select" required>
                                <option value="sertifikat">Sertifikat Pelatih</option>
                                <option value="lisensi">Lisensi Kepelatihan</option>
                                <option value="profesi">Sertifikat Profesi</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Level/Tingkat <span class="text-muted">(Opsional)</span></label>
                            <input type="text" name="level" class="form-control" placeholder="Contoh: Nasional, Daerah, Level 1">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Nama Dokumen <span class="text-danger">*</span></label>
                            <input type="text" name="nama_dokumen" class="form-control" required placeholder="Contoh: Sertifikat Pelatih Fisik Level 1">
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
                                <option value="sertifikat">Sertifikat Pelatih</option>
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
        let url = "{{ route('admin.pelatih.dokumen.update', ['pelatih' => $pelatih->id, 'dokumen' => ':id']) }}";
        url = url.replace(':id', data.id);
        document.getElementById('formEditDokumen').action = url;

        document.getElementById('edit_tipe_dokumen').value = data.tipe_dokumen;
        document.getElementById('edit_level').value = data.level;
        document.getElementById('edit_nama_dokumen').value = data.nama_dokumen;
        document.getElementById('edit_penyelenggara').value = data.penyelenggara;
        document.getElementById('edit_nomor_dokumen').value = data.nomor_dokumen;
        
        if(data.tanggal_terbit) document.getElementById('edit_tanggal_terbit').value = data.tanggal_terbit.split('T')[0];
        if(data.tmt) document.getElementById('edit_tmt').value = data.tmt.split('T')[0];
        if(data.tanggal_berakhir) document.getElementById('edit_tanggal_berakhir').value = data.tanggal_berakhir.split('T')[0];
        else document.getElementById('edit_tanggal_berakhir').value = '';

        var myModal = new bootstrap.Modal(document.getElementById('editDokumenModal'));
        myModal.show();
    }
</script>