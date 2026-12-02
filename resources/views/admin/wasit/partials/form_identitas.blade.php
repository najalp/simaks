{{-- resources/views/admin/wasit/partials/form_identitas.blade.php --}}

@php
    $get = fn($k) => old($k, isset($wasit) ? $wasit->$k : null);
    $mode = isset($wasit) ? 'edit' : 'create';
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">
        <i class="fa fa-id-card me-2"></i> Data Identitas Wasit
    </div>

    <div class="card-body">
        <div class="row">

            <div class="col-md-12 mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input id="nama_lengkap" type="text" name="nama_lengkap"
                       value="{{ $get('nama_lengkap') }}"
                       class="form-control @error('nama_lengkap') is-invalid @enderror"
                       placeholder="Masukkan nama lengkap wasit"
                       required>
                @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- NIK --}}
            <div class="col-md-6 mb-3">
                <label for="nik" class="form-label">NIK (Nomor Induk Kependudukan)</label>
                <input id="nik" type="text" name="nik"
                       value="{{ $get('nik') }}"
                       class="form-control @error('nik') is-invalid @enderror"
                       maxlength="20"
                       placeholder="Masukkan NIK wasit">
                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="no_hp" class="form-label">Nomor HP</label>
                <input id="no_hp" type="text" name="no_hp"
                       value="{{ $get('no_hp') }}"
                       class="form-control @error('no_hp') is-invalid @enderror"
                       placeholder="Contoh: 0812xxxxxxx">
                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                <input id="tempat_lahir" type="text" name="tempat_lahir"
                       value="{{ $get('tempat_lahir') }}"
                       class="form-control @error('tempat_lahir') is-invalid @enderror"
                       required>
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

                <input id="tanggal_lahir" type="date" name="tanggal_lahir"
                       value="{{ $tanggalLahirValue }}"
                       class="form-control @error('tanggal_lahir') is-invalid @enderror"
                       required>
                @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="agama" class="form-label">Agama</label>
                <input id="agama" type="text" name="agama"
                       value="{{ $get('agama') }}"
                       class="form-control @error('agama') is-invalid @enderror"
                       placeholder="Contoh: Islam, Kristen, Hindu"
                       required>
                @error('agama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="gender" class="form-label">Jenis Kelamin</label>
                <select id="gender" name="gender"
                        class="form-select @error('gender') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Gender --</option>
                    <option value="putra" {{ $get('gender') == 'putra' ? 'selected' : '' }}>Putra</option>
                    <option value="putri" {{ $get('gender') == 'putri' ? 'selected' : '' }}>Putri</option>
                </select>
                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email Kontak</label>
                <input id="email" type="email" name="email"
                       value="{{ $get('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Masukkan email kontak wasit">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>
</div>
