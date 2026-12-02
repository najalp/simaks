{{-- resources/views/admin/kompetitor/partials/form_administrasi.blade.php --}}
@php 
    $get = fn($k) => old($k, isset($kompetitor) ? $kompetitor->$k : null); 
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">Administrasi Tambahan Kompetitor</div>

    <div class="card-body">
        <div class="row">

            <div class="col-md-4 mb-3">
                <label class="form-label">User (opsional)</label>
                <input type="text" 
                       name="user_id" 
                       value="{{ $get('user_id') }}" 
                       class="form-control" 
                       placeholder="user_id (jika terhubung)">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Catatan Internal</label>
                <input type="text" 
                       name="catatan_internal" 
                       value="{{ $get('catatan_internal') }}" 
                       class="form-control" 
                       placeholder="opsional">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Tanggal Input</label>
                <input type="text" 
                       class="form-control"
                       value="{{ isset($kompetitor) ? $kompetitor->created_at?->format('Y-m-d H:i') : now()->format('Y-m-d H:i') }}" 
                       disabled>
            </div>

        </div>
    </div>
</div>
