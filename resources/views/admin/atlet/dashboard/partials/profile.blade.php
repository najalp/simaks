{{-- resources/views/admin/atlet/dashboard/partials/profile.blade.php --}}
<style>
    .form-group {
        margin-bottom: 18px;
    }

    .form-label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--accent-color);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .btn-primary {
        background: var(--accent-color);
        color: white;
        border: none;
        padding: 11px 22px;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-primary:hover {
        background: var(--primary-color);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
</style>

<div class="content-section">
    <h3 class="section-title">
        <i class="fas fa-user-edit"></i>
        Edit Profil Lengkap
    </h3>
    
    <form action="{{ route('admin.atlet.profile.update') }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $atlet->nama_lengkap) }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $atlet->user->email) }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $atlet->tempat_lahir) }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $atlet->tanggal_lahir) }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin *</label>
                    <select name="gender" class="form-control" required>
                        <option value="putra" {{ $atlet->gender === 'putra' ? 'selected' : '' }}>Putra</option>
                        <option value="putri" {{ $atlet->gender === 'putri' ? 'selected' : '' }}>Putri</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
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
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $atlet->no_hp) }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Tinggi Badan (cm)</label>
                    <input type="number" step="0.01" name="tinggi_badan" class="form-control" value="{{ old('tinggi_badan', $atlet->tinggi_badan) }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Berat Badan (kg)</label>
                    <input type="number" step="0.01" name="berat_badan" class="form-control" value="{{ old('berat_badan', $atlet->berat_badan) }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Nama Ayah</label>
                    <input type="text" name="nama_ayah" class="form-control" value="{{ old('nama_ayah', $atlet->nama_ayah) }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Nama Ibu</label>
                    <input type="text" name="nama_ibu" class="form-control" value="{{ old('nama_ibu', $atlet->nama_ibu) }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Asal Sekolah</label>
                    <input type="text" name="asal_sekolah" class="form-control" value="{{ old('asal_sekolah', $atlet->asal_sekolah) }}">
                </div>
            </div>
            <div class="col-md-12">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>