{{-- resources/views/admin/event/cabor/_form_create.blade.php --}}
<form action="{{ route('admin.event.cabor.store') }}" method="POST">
    @csrf
    <input type="hidden" name="event_id" value="{{ $event->id }}">
    
    <div class="mb-3">
        <label class="form-label small fw-bold text-muted text-uppercase">Cabang Olahraga</label>
        <select name="cabor_id" id="caborSelect" class="form-select select2" required onchange="filterNomor()">
            <option value="">-- Pilih Cabor --</option>
            @foreach($cabors as $cabor)
                <option value="{{ $cabor->id }}">{{ $cabor->nama_cabor }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-bold text-muted text-uppercase">Nomor Tanding</label>
        <select name="cabor_nomor_id" id="nomorSelect" class="form-select select2" required onchange="filterSpesialis()">
            <option value="">-- Pilih Nomor --</option>
        </select>
    </div>

    <div class="mb-4">
        <label class="form-label small fw-bold text-muted text-uppercase d-block">Spesialisasi</label>
        <div class="form-text text-muted mb-2" style="font-size: 11px;">* Centang spesialisasi yang dilombakan</div>
        
        <div class="card bg-light border-0">
            <div class="card-body p-2" id="spesialisContainer" style="max-height: 200px; overflow-y: auto;">
                <div class="text-center text-muted py-3 small fst-italic">
                    Silakan pilih Nomor Tanding terlebih dahulu.
                </div>
            </div>
        </div>
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-primary fw-bold shadow-sm">
            <i class="fas fa-save me-2"></i> Simpan Data
        </button>
    </div>
</form>