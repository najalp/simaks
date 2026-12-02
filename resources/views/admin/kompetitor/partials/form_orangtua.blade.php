{{-- resources/views/admin/kompetitor/partials/form_orangtua.blade.php --}}
@php 
    $get = fn($k) => old($k, isset($kompetitor) ? $kompetitor->$k : null); 
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">Orang Tua & Pendidikan</div>

    <div class="card-body">
        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Ayah</label>
                <input type="text" name="nama_ayah" value="{{ $get('nama_ayah') }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Ibu</label>
                <input type="text" name="nama_ibu" value="{{ $get('nama_ibu') }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Asal Sekolah</label>
                <input type="text" name="asal_sekolah" value="{{ $get('asal_sekolah') }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">NISN</label>
                <input type="text" name="nisn" value="{{ $get('nisn') }}" class="form-control">
            </div>

        </div>
    </div>
</div>
