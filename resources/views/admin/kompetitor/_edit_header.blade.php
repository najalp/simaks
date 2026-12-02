{{-- resources/views/admin/kompetitor/_edit_header.blade.php --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-profile card-secondary border-0 shadow-sm" style="border-radius: 8px;">
            <div class="card-header position-relative" style="background-image: url('{{ asset('admin/assets/img/blogpost.jpg') }}'); background-size: cover; background-position: center; height: 180px; border-radius: 8px 8px 0 0;">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.3); border-radius: 8px 8px 0 0;"></div>
                
                @if(isset($kompetitor) && $kompetitor->status_verifikasi == 'verified')
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge bg-success shadow-sm px-3 py-2 border border-white">
                            <i class="fas fa-check-circle me-1"></i> Terverifikasi
                        </span>
                    </div>
                @endif

                <div class="position-absolute" style="bottom: -50px; left: 40px; z-index: 10;">
                    <div style="width: 130px; height: 130px;">
                        @if(isset($kompetitor) && $kompetitor->foto)
                            <img id="preview-foto" 
                                 src="{{ asset('storage/'.$kompetitor->foto) }}" 
                                 alt="Foto Kompetitor" 
                                 class="rounded-circle border-4 border-white shadow bg-white" 
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div class="rounded-circle border-4 border-white shadow bg-secondary d-flex align-items-center justify-content-center text-white" 
                                 style="width: 100%; height: 100%; font-size: 50px; font-weight: bold;">
                                {{ substr($kompetitor->nama_lengkap ?? 'K', 0, 1) }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-body bg-white pt-0 px-4 pb-3" style="border-radius: 0 0 8px 8px;">
                <div class="d-flex align-items-center justify-content-between" style="margin-top: 15px; margin-left: 140px;">
                    <div>
                        <h4 class="fw-bold mb-0 text-dark">
                            {{ isset($kompetitor->nama_lengkap) ? $kompetitor->nama_lengkap : 'Kompetitor Baru' }}
                        </h4>
                        <div class="d-flex flex-wrap gap-2 mt-1">
                            @if(isset($kompetitor) && $kompetitor->cabors && $kompetitor->cabors->count() > 0)
                                @foreach($kompetitor->cabors as $cabor)
                                <span class="badge bg-primary rounded-pill">
                                    <i class="fas fa-running me-1"></i> {{ $cabor->nama_cabor }}
                                </span>
                                @endforeach
                            @else
                                <span class="badge bg-secondary rounded-pill">
                                    <i class="fas fa-running me-1"></i> Tanpa Cabor
                                </span>
                            @endif
                            
                            <span class="badge bg-light text-dark border rounded-pill">
                                <i class="fas fa-map-marker-alt me-1 text-danger"></i> 
                                {{ \Illuminate\Support\Str::title($kompetitor->kabupaten->nama ?? $kompetitor->provinsi->nama ?? '-') }}
                            </span>
                        </div>
                    </div>
                    
                    @if(!isset($readonly) || !$readonly)
                    <div class="text-end">
                        <label class="btn btn-warning btn-sm mb-0 cursor-pointer shadow-sm text-dark fw-bold">
                            <i class="fas fa-camera me-1"></i> Ganti Foto
                            <input type="file" name="foto" form="form-edit" class="d-none" onchange="previewImage(this, 'preview-foto')" accept="image/*">
                        </label>
                        <div class="text-muted mt-1 fst-italic" style="font-size: 10px;">Max: 2MB (JPG/PNG)</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input, targetId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var img = document.getElementById(targetId);
                if(img && img.tagName === 'DIV') {
                    var newImg = document.createElement('img');
                    newImg.id = targetId;
                    newImg.className = img.className;
                    newImg.style.cssText = img.style.cssText;
                    newImg.style.objectFit = 'cover';
                    img.parentNode.replaceChild(newImg, img);
                    img = newImg;
                }
                if(img) { img.src = e.target.result; }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>