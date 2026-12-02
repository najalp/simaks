{{-- resources/views/admin/event/cabor/_modal_edit.blade.php --}}
<div class="modal fade" id="modalEditCabor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fas fa-edit me-2"></i> Edit Data Nomor & Spesialis
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditCabor" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <input type="hidden" name="event_id" value="{{ $event->id }}">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Cabang Olahraga</label>
                        <select id="editCaborSelect" class="form-select bg-light" disabled>
                            @foreach($cabors as $cabor)
                                <option value="{{ $cabor->id }}">{{ $cabor->nama_cabor }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="cabor_id" id="editCaborIdHidden">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Nomor Tanding</label>
                        <select name="cabor_nomor_id" id="editNomorSelect" class="form-select bg-light" disabled>
                        </select>
                        <input type="hidden" name="cabor_nomor_id" id="editNomorIdHidden">
                        <div class="form-text text-muted" style="font-size: 10px;">
                            *Untuk mengubah Cabor/Nomor, silakan hapus dan input ulang.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted text-uppercase d-block">Spesialisasi</label>
                        <div class="form-text text-muted mb-2" style="font-size: 11px;">* Centang spesialisasi baru (Edit)</div>
                        
                        <div class="card bg-light border-0">
                            <div class="card-body p-2" id="editSpesialisContainer" style="max-height: 200px; overflow-y: auto;">
                                <div class="text-center py-2"><div class="spinner-border spinner-border-sm text-warning"></div> Memuat data...</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning fw-bold shadow-sm text-dark">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>