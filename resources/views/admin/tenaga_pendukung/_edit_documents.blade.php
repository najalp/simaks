{{-- resources/views/admin/tenaga_pendukung/_edit_documents.blade.php --}}

@php
    $isReadonly = isset($readonly) && $readonly;
@endphp

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-header bg-white border-bottom py-3">
        <div class="d-flex align-items-center">
            <div class="bg-info-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-file-contract text-white fa-lg"></i>
            </div>
            <h5 class="fw-bold mb-0 text-dark">Dokumen & Sertifikasi</h5>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            
            @if(!$isReadonly)
            <div class="col-md-4 border-end">
                <h6 class="fw-bold text-primary mb-3"><i class="fas fa-plus-circle me-2"></i>Upload Dokumen Baru</h6>
                
                <form action="{{ route('admin.tenaga-pendukung.dokumen.store', $tenagaPendukung->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-2">
                        <label class="fw-bold small mb-1">Tipe Dokumen</label>
                        <select name="tipe_dokumen" class="form-select form-select-sm" required>
                            <option value="">-- Pilih --</option>
                            <option value="Sertifikat Keahlian">Sertifikat Keahlian</option>
                            <option value="Lisensi">Lisensi</option>
                            <option value="SK Penugasan">SK Penugasan</option>
                            <option value="Piagam Penghargaan">Piagam Penghargaan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="fw-bold small mb-1">Nama Dokumen</label>
                        <input type="text" name="nama_dokumen" class="form-control form-control-sm" placeholder="Contoh: Sertifikat Masseur Level 1" required>
                    </div>

                    <div class="mb-2">
                        <label class="fw-bold small mb-1">Penyelenggara / Penerbit</label>
                        <input type="text" name="penyelenggara" class="form-control form-control-sm" placeholder="Instansi penerbit" required>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="fw-bold small mb-1">Nomor Dokumen</label>
                            <input type="text" name="nomor_dokumen" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="fw-bold small mb-1">Level (Opsional)</label>
                            <select name="level" class="form-select form-select-sm">
                                <option value="">-</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Provinsi">Provinsi</option>
                                <option value="Kabupaten">Kabupaten</option>
                                <option value="Internasional">Internasional</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Tanggal Terbit</label>
                        <input type="date" name="tanggal_terbit" class="form-control form-control-sm">
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">File (PDF/Gambar)</label>
                        <input type="file" name="file_path" class="form-control form-control-sm" required accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted" style="font-size: 10px;">Maksimal 5MB</small>
                    </div>

                    <button type="submit" class="btn btn-info w-100 text-white shadow-sm btn-sm fw-bold">
                        <i class="fas fa-cloud-upload-alt me-1"></i> Simpan Dokumen
                    </button>
                </form>
            </div>
            @endif

            <div class="{{ $isReadonly ? 'col-md-12' : 'col-md-8' }}">
                <h6 class="fw-bold text-dark mb-3">
                    <i class="fas fa-folder-open me-2"></i>Daftar Dokumen Tersimpan
                </h6>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0 small">
                        <thead class="bg-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Detail Dokumen</th>
                                <th width="20%">Info Teknis</th>
                                <th width="15%" class="text-center">File</th>
                                @if(!$isReadonly)
                                    <th width="15%" class="text-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tenagaPendukung->dokumen as $doc)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="fw-bold text-primary">{{ $doc->nama_dokumen }}</span>
                                        <br>
                                        <span class="badge bg-light text-dark border">{{ $doc->tipe_dokumen }}</span>
                                        @if($doc->level)
                                            <span class="badge bg-secondary">{{ $doc->level }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-muted mb-1">
                                            <i class="fas fa-building me-1"></i> {{ $doc->penyelenggara }}
                                        </div>
                                        @if($doc->tanggal_terbit)
                                            <div class="text-muted">
                                                <i class="fas fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($doc->tanggal_terbit)->format('d M Y') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="btn btn-xs btn-outline-info">
                                            <i class="fas fa-eye me-1"></i> Lihat
                                        </a>
                                    </td>
                                    
                                    @if(!$isReadonly)
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-warning" 
                                            onclick="editDokumen({{ json_encode($doc) }})"
                                            data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-pencil-alt"></i>
                                        </button>

                                        <form action="{{ route('admin.tenaga-pendukung.dokumen.destroy', [$tenagaPendukung->id, $doc->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus dokumen ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger" data-bs-toggle="tooltip" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isReadonly ? '4' : '5' }}" class="text-center py-4 text-muted fst-italic">
                                        <i class="fas fa-file-excel fa-2x mb-2 opacity-50"></i><br>
                                        Belum ada dokumen yang diupload.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if(!$isReadonly)
<div class="modal fade" id="modalEditDokumen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-edit me-2"></i>Edit Dokumen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditDokumen" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="fw-bold small">Tipe Dokumen</label>
                        <select name="tipe_dokumen" id="edit_tipe" class="form-select form-select-sm" required>
                            <option value="Sertifikat Keahlian">Sertifikat Keahlian</option>
                            <option value="Lisensi">Lisensi</option>
                            <option value="SK Penugasan">SK Penugasan</option>
                            <option value="Piagam Penghargaan">Piagam Penghargaan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="fw-bold small">Nama Dokumen</label>
                        <input type="text" name="nama_dokumen" id="edit_nama" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="fw-bold small">Penyelenggara</label>
                        <input type="text" name="penyelenggara" id="edit_penyelenggara" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="fw-bold small">Nomor Dokumen</label>
                            <input type="text" name="nomor_dokumen" id="edit_nomor" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="fw-bold small">Level</label>
                            <select name="level" id="edit_level" class="form-select form-select-sm">
                                <option value="">-</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Provinsi">Provinsi</option>
                                <option value="Kabupaten">Kabupaten</option>
                                <option value="Internasional">Internasional</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small">Tanggal Terbit</label>
                        <input type="date" name="tanggal_terbit" id="edit_tanggal" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small">Ganti File (Opsional)</label>
                        <input type="file" name="file_path" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted" style="font-size: 10px;">Biarkan kosong jika tidak ingin mengganti file.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning btn-sm fw-bold">Update Dokumen</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function editDokumen(data) {
        let url = "{{ route('admin.tenaga-pendukung.dokumen.update', [$tenagaPendukung->id, ':id']) }}";
        url = url.replace(':id', data.id);
        document.getElementById('formEditDokumen').action = url;

        document.getElementById('edit_tipe').value = data.tipe_dokumen;
        document.getElementById('edit_nama').value = data.nama_dokumen;
        document.getElementById('edit_penyelenggara').value = data.penyelenggara;
        document.getElementById('edit_nomor').value = data.nomor_dokumen;
        document.getElementById('edit_level').value = data.level;
        
        if(data.tanggal_terbit) {
            let date = new Date(data.tanggal_terbit);
            let formatted = date.toISOString().split('T')[0];
            document.getElementById('edit_tanggal').value = formatted;
        } else {
            document.getElementById('edit_tanggal').value = '';
        }

        var myModal = new bootstrap.Modal(document.getElementById('modalEditDokumen'));
        myModal.show();
    }
</script>
@endif