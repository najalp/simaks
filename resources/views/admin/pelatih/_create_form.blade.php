{{-- resources/views/admin/pelatih/_create_form.blade.php --}}
@php
    $pelatih = new \App\Models\Pelatih();
    $isReadonly = false;
@endphp

<div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
    <div class="card-body">
        
        <div class="d-flex align-items-center mb-4">
            <div class="bg-primary-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user-plus text-white fa-lg"></i>
            </div>
            <h5 class="card-title fw-bold text-primary mb-0">Tambah Identitas Diri Pelatih</h5>
        </div>

        <div class="row g-4">
            @include('admin.pelatih._create_identity_personal')
            @include('admin.pelatih._create_identity_alamat')
            @include('admin.pelatih._create_identity_profesi')
            @include('admin.pelatih._create_identity_pendidikan')
            @include('admin.pelatih._create_identity_akun')
        </div>
        
    </div>
</div>