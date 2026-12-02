{{-- resources/views/admin/pelatih/partials/header.blade.php --}}

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-auto">
                <img src="{{ $pelatih->foto_url }}" alt="Foto Pelatih" 
                     class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
            </div>
            <div class="col">
                <h4 class="fw-bold mb-1">{{ $pelatih->nama_lengkap }}</h4>
                <p class="text-muted mb-1">
                    <i class="fas fa-id-card me-2"></i>{{ $pelatih->kode_pelatih }}
                </p>
                <p class="text-muted mb-0">
                    <i class="fas fa-running me-2"></i>{{ $pelatih->cabor_label }}
                </p>
            </div>
            <div class="col-auto">
                <a href="{{ route('pelatih.profile') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-user-edit me-1"></i>Edit Profile
                </a>
            </div>
        </div>
    </div>
</div>