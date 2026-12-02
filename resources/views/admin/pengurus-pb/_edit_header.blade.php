{{-- resources/views/admin/pengurus-pb/_edit_header.blade.php --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-profile card-secondary border-0 shadow-sm" style="border-radius: 8px;">
            <div class="card-header position-relative" style="background-image: url('{{ asset('admin/assets/img/blogpost.jpg') }}'); background-size: cover; background-position: center; height: 200px; border-radius: 8px 8px 0 0;">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.3); border-radius: 8px 8px 0 0;"></div>
                
                <div class="position-absolute" style="bottom: -50px; left: 40px; z-index: 10;">
                    <div style="width: 140px; height: 140px;">
                        @if($pengurusPb->logo)
                            <img id="preview-logo" 
                                 src="{{ asset('storage/'.$pengurusPb->logo) }}" 
                                 alt="Logo Organisasi" 
                                 class="rounded-circle border-4 border-white shadow bg-white" 
                                 style="width: 100%; height: 100%; object-fit: contain; aspect-ratio: 1/1; background-color: #fff;">
                        @else
                            <img id="preview-logo" 
                                 src="https://placehold.co/400x400/EFEFEF/AAAAAA?text=No+Logo" 
                                 alt="Logo Organisasi" 
                                 class="rounded-circle border-4 border-white shadow bg-white" 
                                 style="width: 100%; height: 100%; object-fit: cover; aspect-ratio: 1/1;">
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-body bg-white pt-0 px-4 pb-3" style="border-radius: 0 0 8px 8px;">
                <div class="d-flex align-items-center justify-content-end" style="margin-top: 15px;">
                    <div>
                        <label class="btn btn-primary btn-sm mb-0 cursor-pointer shadow-sm" style="border-radius: 4px;">
                            <i class="fas fa-camera me-1"></i> Ganti Logo
                            <input type="file" name="logo" form="form-edit" class="d-none" onchange="previewImage(this)" accept="image/*">
                        </label>
                        <div class="text-muted mt-1" style="font-size: 11px; text-align: right;">Biarkan kosong jika tidak ingin mengganti</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>