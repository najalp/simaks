{{-- resources/views/admin/pelatih/partials/form_akun.blade.php --}}

@php
    $get = fn($k) => old($k, isset($pelatih) ? $pelatih->$k : null);
    $isEditMode = isset($pelatih);

    $kodePelatih = old('kode_pelatih', isset($pelatih) ? $pelatih->kode_pelatih : null);

    $passwordRequired = $isEditMode ? '' : 'required';
    $passwordLabel = $isEditMode ? 'Password Baru (Opsional)' : 'Password';
    $konfirmasiLabel = $isEditMode ? 'Konfirmasi Password Baru' : 'Konfirmasi Password';
    $passwordPlaceholder = $isEditMode ? 'Isi jika ingin mengganti password' : 'Masukkan password akun pelatih';
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold"><i class="fa fa-lock me-2"></i> Data Akun & Keamanan</div>
    <div class="card-body">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email Akun (Login)</label>
                <input id="email" type="email" name="email" value="{{ $get('email') }}" 
                        class="form-control @error('email') is-invalid @enderror" 
                        placeholder="Masukkan email pelatih" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="kode_pelatih" class="form-label">Kode Pelatih</label>
                <input type="text" id="kode_pelatih" name="kode_pelatih"
                       class="form-control bg-light fw-bold" 
                       value="{{ $kodePelatih }}"
                       readonly>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="password" class="form-label">{{ $passwordLabel }}</label>
                <div class="input-group">
                    <input id="password" type="password" name="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           placeholder="{{ $passwordPlaceholder }}" 
                           {{ $passwordRequired }}>
                </div>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="password_confirmation" class="form-label">{{ $konfirmasiLabel }}</label>
                <div class="input-group">
                    <input id="password_confirmation" type="password" name="password_confirmation" 
                           class="form-control"
                           placeholder="Ulangi password" 
                           {{ $passwordRequired }}>
                </div>
            </div>
        </div>

    </div>
</div>
