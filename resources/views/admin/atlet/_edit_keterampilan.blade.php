{{-- resources/views/admin/atlet/_edit_keterampilan.blade.php --}}

@php
    $isReadonly = isset($readonly) ? $readonly : auth()->user()->hasRole('atlet'); 
@endphp

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-header bg-white border-bottom py-3">
        <div class="d-flex align-items-center">
            <div class="bg-primary p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-bullseye text-white fa-lg"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-dark">Data Tes Keterampilan Cabor</h5>
                <div class="small text-muted mt-1">Kelola riwayat nilai tes keterampilan spesifik sesuai cabang olahraga atlet.</div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            
            @if(!$isReadonly)
            <div class="col-md-4 border-end pe-4 mb-4 mb-md-0">
                <h6 class="fw-bold text-primary mb-3"><i class="fas fa-plus-circle me-2"></i>Buat Periode Tes Baru</h6>
                
                <form action="{{ Route::has('admin.atlet.keterampilan.storePeriode') ? route('admin.atlet.keterampilan.storePeriode', $atlet->id) : '#' }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Tanggal Tes <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_tes" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Keterangan / Catatan</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Contoh: Tes Evaluasi Keterampilan Kuartal I..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 text-white shadow-sm fw-bold">
                        <i class="fas fa-save me-1"></i> Buat Periode Tes
                    </button>
                </form>
            </div>
            @endif

            <div class="{{ $isReadonly ? 'col-md-12' : 'col-md-8' }} ps-md-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-history me-2"></i>Riwayat Tes Keterampilan Cabor</h6>
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0 small">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Tanggal Tes</th>
                                <th>Keterangan</th>
                                <th class="text-center" width="35%">{{ $isReadonly ? 'Aksi' : 'Aksi' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($atlet->keterampilanPeriode) && count($atlet->keterampilanPeriode) > 0)
                                @foreach($atlet->keterampilanPeriode as $periode)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($periode->tanggal_tes)->translatedFormat('d F Y') }}</span>
                                        </td>
                                        <td>
                                            {{ $periode->catatan ?? '-' }}
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                
                                                <a href="{{ Route::has('admin.atlet.keterampilan.showPeriode') ? route('admin.atlet.keterampilan.showPeriode', [$atlet->id, $periode->id]) : '#' }}" 
                                                   class="btn btn-xs {{ $isReadonly ? 'btn-info text-white' : 'btn-primary' }} shadow-sm"
                                                   title="{{ $isReadonly ? 'Lihat Rapor' : 'Input Nilai' }}">
                                                    @if($isReadonly)
                                                        <i class="fas fa-eye"></i> Lihat Rapor
                                                    @else
                                                        <i class="fas fa-clipboard-list"></i> Nilai
                                                    @endif
                                                </a>
    
                                                @if(!$isReadonly)
                                                <button type="button" class="btn btn-xs btn-warning shadow-sm text-dark" 
                                                        onclick="editPeriodeKeterampilan({{ $periode->id }}, '{{ $periode->tanggal_tes }}', '{{ addslashes($periode->catatan) }}')"
                                                        title="Edit Data Periode">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>

                                                <form action="{{ Route::has('admin.atlet.keterampilan.destroyPeriode') ? route('admin.atlet.keterampilan.destroyPeriode', [$atlet->id, $periode->id]) : '#' }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus periode tes keterampilan ini? Seluruh nilai di dalamnya akan ikut terhapus!');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-xs btn-danger shadow-sm" title="Hapus Periode">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                                @endif
                                                
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted fst-italic">
                                        <div class="mb-3 opacity-25">
                                            <i class="fas fa-clipboard-list fa-3x"></i>
                                        </div>
                                        Belum ada riwayat tes keterampilan untuk atlet ini.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

@if(!$isReadonly)
<div class="modal fade" id="modalEditPeriodeKeterampilan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form id="formEditPeriodeKeterampilan" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning text-dark" style="border-radius: 8px 8px 0 0;">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-edit me-2"></i>Edit Periode Tes Keterampilan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light">
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Tanggal Pelaksanaan Tes <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_tes" id="edit_tanggal_tes_keterampilan" class="form-control shadow-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Keterangan / Catatan</label>
                        <textarea name="catatan" id="edit_catatan_keterampilan" class="form-control shadow-sm" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-white">
                    <button type="button" class="btn btn-secondary px-4 shadow-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning px-4 shadow-sm fw-bold text-dark">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function editPeriodeKeterampilan(id, tanggal, catatan) {
        const url = "{{ url('admin/atlet/' . $atlet->id . '/keterampilan/periode') }}/" + id;
        document.getElementById('formEditPeriodeKeterampilan').action = url;
        document.getElementById('edit_tanggal_tes_keterampilan').value = tanggal;
        document.getElementById('edit_catatan_keterampilan').value = (catatan && catatan !== 'null') ? catatan : '';
        var modalEdit = new bootstrap.Modal(document.getElementById('modalEditPeriodeKeterampilan'));
        modalEdit.show();
    }
</script>
@endif