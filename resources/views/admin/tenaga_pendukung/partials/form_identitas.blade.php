{{-- resources/views/admin/tenaga_pendukung/partials/form_identitas.blade.php --}}
@php
    $get = fn($k) => old($k, isset($tenaga) ? $tenaga->$k : null);
    $mode = isset($tenaga) ? 'edit' : 'create';
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">
        <i class="fa fa-id-card me-2"></i> Data Identitas Tenaga Pendukung
    </div>
    <div class="card-body">
        
        <div class="row">

            <div class="col-md-12 mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ $get('nama_lengkap') }}"
                    class="form-control @error('nama_lengkap') is-invalid @enderror"
                    placeholder="Masukkan nama lengkap" required>
                @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">NIK</label>
                <input type="text" name="nik" value="{{ $get('nik') }}"
                    class="form-control @error('nik') is-invalid @enderror"
                    maxlength="20" placeholder="Masukkan NIK" required>
                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Nomor HP</label>
                <input type="text" name="nomor_hp" value="{{ $get('nomor_hp') }}"
                    class="form-control @error('nomor_hp') is-invalid @enderror"
                    placeholder="Contoh: 0812xxxxxxx" required>
                @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ $get('tempat_lahir') }}"
                    class="form-control @error('tempat_lahir') is-invalid @enderror" required>
                @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                @php
                    $tgl = $get('tanggal_lahir');
                    if ($tgl instanceof \DateTime) {
                        $tgl = $tgl->format('Y-m-d');
                    }
                @endphp
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ $tgl }}"
                    class="form-control @error('tanggal_lahir') is-invalid @enderror" required>
                @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Agama</label>
                <input type="text" name="agama" value="{{ $get('agama') }}"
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
                <label class="form-label">Pendidikan Terakhir</label>
                <input type="text" name="pendidikan_terakhir"
                    value="{{ $get('pendidikan_terakhir') }}"
                    class="form-control @error('pendidikan_terakhir') is-invalid @enderror"
                    placeholder="Contoh: S1 Manajemen" required>
                @error('pendidikan_terakhir') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>
</div>
