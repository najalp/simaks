{{-- resources/views/admin/pengurus-pb/_edit_leadership.blade.php --}}

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-body">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-secondary-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-users text-white fa-lg"></i>
            </div>
            <h5 class="card-title fw-bold text-dark mb-0">Struktur Pimpinan</h5>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <label class="fw-bold mb-1">Ketua Umum</label>
                <input type="text" name="ketua_umum" class="form-control border-secondary" 
                       value="{{ old('ketua_umum', $pengurusPb->ketua_umum) }}" 
                       style="border-radius: 6px;" placeholder="Nama Lengkap & Gelar">
            </div>
            <div class="col-md-4">
                <label class="fw-bold mb-1">Sekretaris Umum</label>
                <input type="text" name="sekretaris_umum" class="form-control border-secondary" 
                       value="{{ old('sekretaris_umum', $pengurusPb->sekretaris_umum) }}" 
                       style="border-radius: 6px;" placeholder="Nama Lengkap">
            </div>
            <div class="col-md-4">
                <label class="fw-bold mb-1">Bendahara Umum</label>
                <input type="text" name="bendahara_umum" class="form-control border-secondary" 
                       value="{{ old('bendahara_umum', $pengurusPb->bendahara_umum) }}" 
                       style="border-radius: 6px;" placeholder="Nama Lengkap">
            </div>
        </div>
    </div>
</div>