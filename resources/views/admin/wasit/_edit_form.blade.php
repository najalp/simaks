{{-- resources/views/admin/wasit/_edit_form.blade.php --}}
@php 
    $isReadonly = isset($readonly) && $readonly; 
@endphp

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-body">
        
        <div class="d-flex align-items-center mb-4">
            <div class="bg-warning-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user-edit text-white fa-lg"></i>
            </div>
            <h5 class="card-title fw-bold text-warning mb-0">Ubah Identitas Diri Wasit & Juri</h5>
        </div>

        <div class="row g-4">
            @include('admin.wasit._edit_identity_personal')
            @include('admin.wasit._edit_identity_alamat')
            @include('admin.wasit._edit_identity_profesi')
            @include('admin.wasit._edit_identity_pendidikan')
            @include('admin.wasit._edit_identity_akun')
        </div>
        
    </div>
</div>