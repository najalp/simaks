{{-- resources/views/admin/tenaga_pendukung/partials/form_akun.blade.php --}}

@php
    $get = fn($k) => old($k, isset($tenaga) ? $tenaga->$k : null);
    $isEditMode = isset($tenaga);

    // HANYA AMBIL DARI MODEL JIKA EDIT, create tetap kosong
    $kodePendukung = isset($tenaga) ? $tenaga->kode_pendukung : '';

    $passwordRequired = $isEditMode ? '' : 'required';
    $passwordLabel = $isEditMode ? 'Password Baru (Opsional)' : 'Password';
    $konfirmasiLabel = $isEditMode ? 'Konfirmasi Password Baru' : 'Konfirmasi Password';
    $passwordPlaceholder = $isEditMode ? 'Isi jika ingin mengganti password' : 'Masukkan password akun tenaga pendukung';
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">
        <i class="fa fa-lock me-2"></i> Data Akun & Keamanan
    </div>

    <div class="card-body">

        <div class="row">

            {{-- EMAIL LOGIN --}}
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email Akun (Login)</label>
                <input id="email" type="email" name="email"
                    value="{{ $get('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="Masukkan email tenaga pendukung"
                    required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- KODE PENDUKUNG --}}
            <div class="col-md-6 mb-3">
                <label for="kode_pendukung" class="form-label">Kode Pendukung</label>
                <input type="text" id="kode_pendukung" name="kode_pendukung"
                       class="form-control bg-light fw-bold"
                       value="{{ $kodePendukung }}"
                       readonly>
            </div>

        </div>

        {{-- PASSWORD SECTION --}}
        <div class="row">

            <div class="col-md-6 mb-3">
                <label for="password" class="form-label">{{ $passwordLabel }}</label>
                <div class="input-group">
                    <input id="password" type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="{{ $passwordPlaceholder }}" {{ $passwordRequired }}>
                    <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="password_confirmation" class="form-label">{{ $konfirmasiLabel }}</label>
                <div class="input-group">
                    <input id="password_confirmation" type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password" {{ $passwordRequired }}>
                    <button type="button" class="btn btn-outline-secondary" id="toggleConfirmPassword">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
            </div>

        </div>

    </div>
</div>
