{{-- resources/views/admin/pelatih/partials/form_dokumen_wajib.blade.php --}}

@php
    $fotoUrl = asset('admin/assets/img/iconuser.png');
    
    if(isset($pelatih) && $pelatih->foto) {
        // Asumsi properti 'foto' menyimpan path storage
        $fotoUrl = asset('storage/' . $pelatih->foto);
    } 
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        
        <h5 class="mb-3 fw-bold"><i class="fa fa-file-alt me-2"></i> Dokumen & Foto Profil</h5>
        <hr class="mb-4">

        <div class="row">
            <div class="col-md-4 text-center">
                <label for="foto" class="form-label d-block">Foto Pelatih (Maks 2MB)</label>
                
                <img id="previewFoto"
                     src="{{ $fotoUrl }}"
                     class="border rounded mb-3"
                     style="width:150px;height:150px;object-fit:cover;">
                
                <input type="file"
                       id="foto"
                       name="foto"
                       class="form-control @error('foto') is-invalid @enderror"
                       accept="image/*"
                       onchange="previewImage(event)">
                
                @if(isset($pelatih) && $pelatih->foto)
                    <div class="form-text mt-1">File sekarang: <small>{{ $pelatih->foto }}</small></div>
                @endif
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-8">
                <div class="row">
                    {{-- File KTP --}}
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="file_ktp" class="form-label">File KTP (Wajib - Maks 2MB)</label>
                            <input id="file_ktp" type="file" name="file_ktp" class="form-control @error('file_ktp') is-invalid @enderror" 
                                @if(!isset($pelatih)) required @endif> 
                            <div class="form-text text-muted">Format: JPG, PNG, atau PDF. 
                                @if(isset($pelatih) && $pelatih->file_ktp) 
                                    (File saat ini: **Ada**)
                                @endif
                            </div>
                            @error('file_ktp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="file_ijazah" class="form-label">File Ijazah (Wajib - Maks 2MB)</label>
                            <input id="file_ijazah" type="file" name="file_ijazah" class="form-control @error('file_ijazah') is-invalid @enderror" 
                                @if(!isset($pelatih)) required @endif>
                            <div class="form-text text-muted">Format: JPG, PNG, atau PDF.
                                @if(isset($pelatih) && $pelatih->file_ijazah) 
                                    (File saat ini: **Ada**)
                                @endif
                            </div>
                            @error('file_ijazah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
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
        reader.onload = function(){
            preview.src = reader.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
</script>
<hr>