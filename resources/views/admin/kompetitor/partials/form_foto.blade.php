{{-- resources/views/admin/kompetitor/partials/form_foto.blade.php --}}
@php
    $fotoUrl = null;

    if(old('foto_preview')) {
        $fotoUrl = old('foto_preview');
    } elseif(isset($kompetitor) && $kompetitor->foto) {
        $fotoUrl = asset('storage/' . $kompetitor->foto);
    } else {
        $fotoUrl = asset('admin/assets/img/iconuser.png');
    }
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center">

            <div class="col-md-3 text-center mb-3">
                <img id="previewFoto"
                     src="{{ $fotoUrl }}"
                     class="border rounded mb-2"
                     style="width:150px;height:150px;object-fit:cover;">

                <input type="file"
                       name="foto"
                       class="form-control"
                       accept="image/*"
                       onchange="previewImage(event)">

                @if(isset($kompetitor) && $kompetitor->foto)
                    <div class="form-text mt-1">
                        File sekarang: <small>{{ $kompetitor->foto }}</small>
                    </div>
                @endif
            </div>

            <div class="col-md-9">
                <h5 class="mb-1 fw-bold">
                    {{ isset($mode) && $mode === 'edit' ? 'Edit Foto & Biodata Singkat' : 'Upload Foto & Biodata Singkat' }}
                </h5>
                <p class="text-muted mb-0">
                    Unggah foto berwarna ukuran terbaru. Maks 2MB (jpg, png, webp).
                </p>
            </div>

        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const input = event.target;
    if (!input.files || !input.files[0]) return;

    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('previewFoto').src = reader.result;
    };
    reader.readAsDataURL(input.files[0]);
}
</script>
