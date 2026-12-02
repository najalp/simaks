{{-- resources/views/admin/tenaga_pendukung/partials/form_peran.blade.php --}}

@php
    $get = fn($k) => old($k, isset($tenaga) ? $tenaga->$k : null);
    $selectedCabors = old('cabor_id', isset($tenaga) ? $tenaga->cabors->pluck('id')->toArray() : []);
    $getRole = fn() => old('role_id', isset($tenaga) ? $tenaga->role_id : null);
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">
        <i class="fa fa-briefcase me-2"></i> Data Peran / Jabatan Tenaga Pendukung
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">
                <label for="cabor_id" class="form-label">Cabang Olahraga</label>
                <select id="cabor_id" name="cabor_id"
                        class="form-select @error('cabor_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Cabang Olahraga --</option>
                    @foreach ($cabors as $cabor)
                        <option value="{{ $cabor->id }}" {{ in_array($cabor->id, $selectedCabors) ? 'selected' : '' }}>
                            {{ $cabor->nama_cabor }}
                        </option>
                    @endforeach
                </select>
                @error('cabor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="role_id" class="form-label">Peran Akun (Role)</label>
                <select id="role_id" name="role_id"
                        class="form-select @error('role_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Role --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" {{ $getRole() == $role->id ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
                @error('role_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Peran / Jabatan</label>
                <input type="text" name="peran" value="{{ $get('peran') }}"
                    class="form-control @error('peran') is-invalid @enderror"
                    placeholder="Contoh: Dokter, Fisioterapis" required>
                @error('peran') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="aktif" {{ $get('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $get('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label fw-semibold">Cabor yang Diikuti</label>

                <div class="row g-2">
                    @foreach ($cabors as $c)
                        <div class="col-md-4 col-sm-6">
                            <div class="form-check border rounded p-2 shadow-sm bg-light">
                                <input class="form-check-input"
                                    type="checkbox"
                                    name="cabor_id[]"
                                    value="{{ $c->id }}"
                                    id="cabor_{{ $c->id }}"
                                    {{ in_array($c->id, $selectedCabors) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="cabor_{{ $c->id }}">
                                    {{ $c->nama_cabor }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                @error('cabor_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

                <small class="text-muted d-block mt-1">
                    Anda dapat memilih lebih dari satu cabor.
                </small>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Sertifikasi (Opsional)</label>
                <textarea name="sertifikasi" rows="3"
                    class="form-control @error('sertifikasi') is-invalid @enderror"
                    placeholder="Contoh: Sertifikasi Medis Level A">{{ $get('sertifikasi') }}</textarea>
                @error('sertifikasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>
</div>
