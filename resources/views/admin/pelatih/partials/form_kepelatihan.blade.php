{{-- resources/views/admin/pelatih/partials/form_kepelatihan.blade.php --}}

@php
    $get = fn($k) => old($k, isset($pelatih) ? $pelatih->$k : null);
    $getRole = fn() => old('role_id', isset($pelatih) ? $pelatih->role_id : null);
    $isEdit = isset($pelatih);
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold"><i class="fa fa-futbol me-2"></i> Data Kepelatihan & Hak Akses</div>
    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">
                <label for="cabor_id" class="form-label">Cabang Olahraga</label>
                <select id="cabor_id" name="cabor_id" 
                        class="form-select @error('cabor_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Cabang Olahraga --</option>
                    @foreach ($cabors as $cabor)
                        <option value="{{ $cabor->id }}" {{ $get('cabor_id') == $cabor->id ? 'selected' : '' }}>
                            {{ $cabor->nama_cabor }}
                        </option>
                    @endforeach
                </select>
                @error('cabor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="role_id" class="form-label">Peran Akun (Role)</label>
                <select id="role_id" name="role_id" 
                        class="form-select @error('role_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Role --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" {{ $getRole() == $role->id ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
                @error('role_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>

    </div>
</div>
