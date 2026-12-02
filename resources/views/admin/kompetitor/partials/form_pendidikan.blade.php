{{-- resources/views/admin/kompetitor/partials/form_pendidikan.blade.php --}}
@php 
    $get = fn($k) => old($k, isset($kompetitor) ? $kompetitor->$k : null); 
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">Administrasi Pendidikan & BPJS</div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">BPJS Kesehatan</label>
                <input type="text"
                       name="bpjs_kesehatan"
                       value="{{ $get('bpjs_kesehatan') }}"
                       class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">BPJS Ketenagakerjaan</label>
                <input type="text"
                       name="bpjs_ketenagakerjaan"
                       value="{{ $get('bpjs_ketenagakerjaan') }}"
                       class="form-control">
            </div>

        </div>

    </div>
</div>
