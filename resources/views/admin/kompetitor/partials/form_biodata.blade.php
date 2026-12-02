{{-- resources/views/admin/kompetitor/partials/form_biodata.blade.php --}}
@php
    $get = fn($k) => old($k, isset($kompetitor) ? $kompetitor->$k : null);
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">Biodata Kompetitor</div>
    <div class="card-body">
        <div class="row">

            <div class="col-md-12 mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text"
                       name="nama_lengkap"
                       value="{{ $get('nama_lengkap') }}"
                       class="form-control"
                       required>
            </div>

            <div class="col-md-9 mb-3">
                <label class="form-label">NIK</label>
                <input type="text"
                       name="nik"
                       value="{{ $get('nik') }}"
                       class="form-control"
                       maxlength="30"
                       placeholder="NIK jika ada">
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="gender" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="putra" {{ $get('gender') == 'putra' ? 'selected' : '' }}>Putra</option>
                    <option value="putri" {{ $get('gender') == 'putri' ? 'selected' : '' }}>Putri</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Tempat Lahir</label>
                <input type="text"
                       name="tempat_lahir"
                       value="{{ $get('tempat_lahir') }}"
                       class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date"
                       name="tanggal_lahir"
                       value="{{ $get('tanggal_lahir') }}"
                       class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Agama</label>
                <input type="text"
                       name="agama"
                       value="{{ $get('agama') }}"
                       class="form-control">
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Tinggi Badan (Cm)</label>
                <input type="number"
                       name="tinggi_badan"
                       value="{{ $get('tinggi_badan') }}"
                       class="form-control"
                       min="0"
                       step="1"
                       placeholder="mis. 170">
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Berat Badan (Kg)</label>
                <input type="number"
                       name="berat_badan"
                       value="{{ $get('berat_badan') }}"
                       class="form-control"
                       min="0"
                       step="1"
                       placeholder="mis. 60">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">No. HP</label>
                <input type="text"
                       name="no_hp"
                       value="{{ $get('no_hp') }}"
                       class="form-control"
                       placeholder="08xxxxxxxxxx">
            </div>

        </div>
    </div>
</div>
