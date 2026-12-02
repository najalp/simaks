{{-- resources/views/admin/pelatih/partials/form_identitas.blade.php --}}

@php
    $get = fn($k) => old($k, isset($pelatih) ? $pelatih->$k : null);
    $mode = isset($pelatih) ? 'edit' : 'create';
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold"><i class="fa fa-id-card me-2"></i> Data Identitas Pelatih</div>
    <div class="card-body">
        <div class="row">

            <div class="col-md-12 mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input id="nama_lengkap" type="text" name="nama_lengkap" value="{{ $get('nama_lengkap') }}" 
                       class="form-control @error('nama_lengkap') is-invalid @enderror" 
                       placeholder="Masukkan nama lengkap pelatih" required>
                @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="nik" class="form-label">NIK (Nomor Induk Kependudukan)</label>
                <input id="nik" type="text" name="nik" value="{{ $get('nik') }}" 
                       class="form-control @error('nik') is-invalid @enderror" 
                       maxlength="20" placeholder="Masukkan 16 digit NIK" required>
                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="nomor_hp" class="form-label">Nomor HP</label>
                <input id="nomor_hp" type="text" name="nomor_hp" value="{{ $get('nomor_hp') }}" 
                       class="form-control @error('nomor_hp') is-invalid @enderror" 
                       placeholder="Misal: 0812xxxxxx" required>
                @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                <input id="tempat_lahir" type="text" name="tempat_lahir" value="{{ $get('tempat_lahir') }}" 
                       class="form-control @error('tempat_lahir') is-invalid @enderror" required>
                @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                @php
                    $tanggalLahirValue = $get('tanggal_lahir');
                    if ($mode === 'edit' && $tanggalLahirValue instanceof \DateTime) {
                        $tanggalLahirValue = $tanggalLahirValue->format('Y-m-d');
                    }
                @endphp
                <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ $tanggalLahirValue }}" 
                       class="form-control @error('tanggal_lahir') is-invalid @enderror" required>
                @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="agama" class="form-label">Agama</label>
                <input id="agama" type="text" name="agama" value="{{ $get('agama') }}" 
                       class="form-control @error('agama') is-invalid @enderror" required>
                @error('agama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="gender" class="form-label">Jenis Kelamin</label>
                <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                    <option value="">-- Pilih Gender --</option>
                    <option value="putra" {{ $get('gender') == 'putra' ? 'selected' : '' }}>Putra</option>
                    <option value="putri" {{ $get('gender') == 'putri' ? 'selected' : '' }}>Putri</option>
                </select>
                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir</label>
                <input id="pendidikan_terakhir" type="text" name="pendidikan_terakhir" value="{{ $get('pendidikan_terakhir') }}" 
                       class="form-control @error('pendidikan_terakhir') is-invalid @enderror" 
                       placeholder="Contoh: S1 Teknik" required>
                @error('pendidikan_terakhir') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>
</div>