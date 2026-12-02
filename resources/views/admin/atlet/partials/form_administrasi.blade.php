{{-- resources/views/admin/atlet/partials/form_administrasi.blade.php --}}
@php $get = fn($k) => old($k, isset($atlet) ? $atlet->$k : null); @endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">Administrasi Tambahan</div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Catatan Internal</label>
                <input type="text" name="catatan_internal" value="{{ $get('catatan_internal') }}" class="form-control" placeholder="opsional">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Input</label>
                <input type="text" class="form-control" value="{{ isset($atlet) ? $atlet->created_at?->format('Y-m-d H:i') : now()->format('Y-m-d H:i') }}" disabled>
            </div>
        </div>
    </div>
</div>
