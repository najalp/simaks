{{-- resources/views/admin/kompetitor/_edit_documents.blade.php --}}

@php
    $isReadonly = isset($readonly) && $readonly;
@endphp

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-header bg-white border-bottom py-3">
        <div class="d-flex align-items-center">
            <div class="bg-info-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-file-alt text-white fa-lg"></i>
            </div>
            <h5 class="fw-bold mb-0 text-dark">
                {{ $isReadonly ? 'Dokumen Tersimpan' : 'Kelengkapan Dokumen Kompetitor' }}
            </h5>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            
            @if(!$isReadonly)
            <div class="col-md-4 border-end">
                <h6 class="fw-bold text-primary mb-3"><i class="fas fa-upload me-2"></i>Upload Dokumen Baru</h6>
                
                <form action="{{ route('admin.kompetitor.document.store', $kompetitor->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Jenis Dokumen</label>
                        <select name="jenis" class="form-select" id="jenis_dokumen" required onchange="checkJenisLainnya(this)">
                            <option value="" disabled selected>-- Pilih Jenis --</option>
                            <option value="KTP">KTP / KIA</option>
                            <option value="KK">Kartu Keluarga (KK)</option>
                            <option value="Akta Kelahiran">Akta Kelahiran</option>
                            <option value="Ijazah">Ijazah Terakhir</option>
                            <option value="Sertifikat">Sertifikat Prestasi</option>
                            <option value="Pas Foto">Pas Foto</option>
                            <option value="BPJS">BPJS Kesehatan/Ketenagakerjaan</option>
                            <option value="Lainnya">Lainnya...</option>
                        </select>
                    </div>

                    <div class="mb-3 d-none" id="input_jenis_lainnya">
                        <input type="text" name="jenis_lainnya" class="form-control" placeholder="Tulis nama dokumen...">
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">File (PDF/JPG/PNG)</label>
                        <input type="file" name="file" class="form-control" required accept=".pdf,.jpg,.jpeg,.png,.webp">
                        <small class="text-muted" style="font-size: 10px;">Maksimal 4MB</small>
                    </div>

                    <button type="submit" class="btn btn-info w-100 text-white shadow-sm">
                        <i class="fas fa-cloud-upload-alt me-1"></i> Upload Dokumen
                    </button>
                </form>
            </div>
            @endif

            <div class="{{ $isReadonly ? 'col-md-12' : 'col-md-8' }}">
                <h6 class="fw-bold text-dark mb-3">
                    <i class="fas fa-folder-open me-2"></i>Daftar Dokumen Tersimpan
                </h6>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th>Jenis Dokumen</th>
                                <th width="20%" class="text-center">Lihat</th>
                                @if(!$isReadonly)
                                    <th width="15%" class="text-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kompetitor->dokumen as $doc)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="fw-bold text-dark">{{ $doc->jenis }}</span>
                                        <br>
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i> {{ $doc->created_at->format('d M Y, H:i') }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="btn btn-xs btn-outline-primary shadow-sm">
                                            <i class="fas fa-eye me-1"></i> Preview
                                        </a>
                                    </td>
                                    @if(!$isReadonly)
                                    <td class="text-center">
                                        <form action="{{ route('admin.kompetitor.document.destroy', $doc->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus dokumen ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger shadow-sm" data-bs-toggle="tooltip" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isReadonly ? '3' : '4' }}" class="text-center py-4 text-muted fst-italic">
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
<script>
    function checkJenisLainnya(select) {
        const inputLain = document.getElementById('input_jenis_lainnya');
        if (select.value === 'Lainnya') {
            inputLain.classList.remove('d-none');
            inputLain.querySelector('input').required = true;
        } else {
            inputLain.classList.add('d-none');
            inputLain.querySelector('input').required = false;
            inputLain.querySelector('input').value = '';
        }
    }
</script>
@endif