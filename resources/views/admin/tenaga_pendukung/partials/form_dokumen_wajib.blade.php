{{-- resources/views/admin/tenaga_pendukung/partials/form_dokumen_wajib.blade.php --}}
@php
    $fotoUrl = asset('admin/assets/img/iconuser.png');

    if(isset($tenaga) && $tenaga->foto) {
        $fotoUrl = asset('storage/' . $tenaga->foto);
    }
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        
        <h5 class="mb-3 fw-bold">
            <i class="fa fa-file-alt me-2"></i> Dokumen & Foto Profil
        </h5>
        <hr class="mb-4">

        <div class="row">

            <div class="col-md-4 text-center">
                <label class="form-label d-block">Foto (Maks 2MB)</label>

                <img id="previewFoto"
                     src="{{ $fotoUrl }}"
                     class="border rounded mb-3"
                     style="width:150px;height:150px;object-fit:cover;">

                <input type="file" id="foto" name="foto"
                       class="form-control @error('foto') is-invalid @enderror"
                       accept="image/*" onchange="previewImage(event)">

                @if(isset($tenaga) && $tenaga->foto)
                    <div class="form-text mt-1">File saat ini: <small>{{ $tenaga->foto }}</small></div>
                @endif

                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-8">

                <div class="row">

                    <div class="col-md-12 mb-3">
                        <label class="form-label">File KTP (JPG/PNG/PDF)</label>
                        <input type="file" name="file_ktp"
                               class="form-control @error('file_ktp') is-invalid @enderror"
                               @if(!isset($tenaga)) required @endif>
                        @if(isset($tenaga) && $tenaga->file_ktp)
                            <div class="form-text">File ada</div>
                        @endif
                        @error('file_ktp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">File Ijazah (JPG/PNG/PDF)</label>
                        <input type="file" name="file_ijazah"
                               class="form-control @error('file_ijazah') is-invalid @enderror"
                               @if(!isset($tenaga)) required @endif>
                        @if(isset($tenaga) && $tenaga->file_ijazah)
                            <div class="form-text">File ada</div>
                        @endif
                        @error('file_ijazah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('previewFoto');
    if (!input.files || !input.files[0]) return;

    const reader = new FileReader();
    reader.onload = function() {
        preview.src = reader.result;
    };
    reader.readAsDataURL(input.files[0]);
}
</script>
