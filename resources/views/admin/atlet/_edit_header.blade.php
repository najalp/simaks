{{-- resources/views/admin/atlet/_edit_header.blade.php --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-profile card-secondary border-0 shadow-sm" style="border-radius: 8px;">
            <div class="card-header position-relative" style="background-image: url('{{ asset('admin/assets/img/blogpost.jpg') }}'); background-size: cover; background-position: center; height: 180px; border-radius: 8px 8px 0 0;">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.3); border-radius: 8px 8px 0 0;"></div>
                
                <div class="position-absolute" style="bottom: -50px; left: 40px; z-index: 10;">
                    <div style="width: 130px; height: 130px;">
                        @if($atlet->foto)
                            <img id="preview-foto" 
                                 src="{{ asset('storage/'.$atlet->foto) }}" 
                                 alt="Foto Atlet" 
                                 class="rounded-circle border-4 border-white shadow bg-white" 
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <img id="preview-foto" 
                                 src="https://placehold.co/400x400/EFEFEF/AAAAAA?text=Foto+Atlet" 
                                 alt="Foto Atlet" 
                                 class="rounded-circle border-4 border-white shadow bg-white" 
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-body bg-white pt-0 px-4 pb-3" style="border-radius: 0 0 8px 8px;">
                <div class="d-flex align-items-center justify-content-between" style="margin-top: 15px; margin-left: 140px;">
                    <div>
                        <h4 class="fw-bold mb-0 text-dark">
                            {{ isset($readonly) && $readonly ? 'Profil Atlet' : 'Edit Profil Atlet' }}
                        </h4>
                        <small class="text-muted">
                            {{ isset($readonly) && $readonly ? 'Detail data lengkap atlet.' : 'Perbarui foto profil atau data lainnya.' }}
                        </small>
                    </div>
                    
                    @if(!isset($readonly) || !$readonly)
                    <div>
                        <label class="btn btn-warning btn-sm mb-0 cursor-pointer shadow-sm text-dark">
                            <i class="fas fa-camera me-1"></i> Ganti Foto
                            <input type="file" name="foto" form="form-edit" class="d-none" onchange="previewImage(this)" accept="image/*">
                        </label>
                        <div class="text-muted mt-1" style="font-size: 11px; text-align: right;">Format: JPG/PNG, Max: 2MB</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>