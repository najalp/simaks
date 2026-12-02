{{-- resources/views/admin/atlet/dashboard/partials/edit-modal.blade.php --}}
<style>
    .modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1050;
        display: none;
    }

    .modal-backdrop.show {
        display: block;
    }

    .modal {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        border-radius: 12px;
        max-width: 600px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
        z-index: 1051;
        display: none;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }

    .modal.show {
        display: block;
    }

    .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 1.4rem;
        color: var(--text-secondary);
        cursor: pointer;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .modal-close:hover {
        background: var(--light-bg);
        color: var(--text-primary);
    }

    .modal-body {
        padding: 24px;
    }
</style>

<div class="modal-backdrop" id="modalBackdrop" onclick="closeEditModal()"></div>
<div class="modal" id="editModal">
    <div class="modal-header">
        <h3 class="modal-title">Edit Biodata</h3>
        <button class="modal-close" onclick="closeEditModal()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <div class="modal-body">
        <form action="{{ route('admin.atlet.biodata.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">Nama Lengkap *</label>
                <input type="text" name="nama_lengkap" class="form-control" value="{{ $atlet->nama_lengkap }}" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" value="{{ $atlet->tempat_lahir }}">
            </div>
            
            <div class="form-group">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" value="{{ $atlet->tanggal_lahir }}">
            </div>
            
            <div class="form-group">
                <label class="form-label">Agama</label>
                <select name="agama" class="form-control">
                    <option value="">-- Pilih Agama --</option>
                    <option value="Islam" {{ $atlet->agama === 'Islam' ? 'selected' : '' }}>Islam</option>
                    <option value="Kristen" {{ $atlet->agama === 'Kristen' ? 'selected' : '' }}>Kristen</option>
                    <option value="Katolik" {{ $atlet->agama === 'Katolik' ? 'selected' : '' }}>Katolik</option>
                    <option value="Hindu" {{ $atlet->agama === 'Hindu' ? 'selected' : '' }}>Hindu</option>
                    <option value="Buddha" {{ $atlet->agama === 'Buddha' ? 'selected' : '' }}>Buddha</option>
                    <option value="Konghucu" {{ $atlet->agama === 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">No. HP</label>
                <input type="text" name="no_hp" class="form-control" value="{{ $atlet->no_hp }}">
            </div>

            <div class="form-group">
                <label class="form-label">Tinggi Badan (cm)</label>
                <input type="number" step="0.01" name="tinggi_badan" class="form-control" value="{{ $atlet->tinggi_badan }}">
            </div>

            <div class="form-group">
                <label class="form-label">Berat Badan (kg)</label>
                <input type="number" step="0.01" name="berat_badan" class="form-control" value="{{ $atlet->berat_badan }}">
            </div>
            
            <button type="submit" class="btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEditModal() {
    document.getElementById('modalBackdrop').classList.add('show');
    document.getElementById('editModal').classList.add('show');
}

function closeEditModal() {
    document.getElementById('modalBackdrop').classList.remove('show');
    document.getElementById('editModal').classList.remove('show');
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeEditModal();
    }
});
</script>
@endpush