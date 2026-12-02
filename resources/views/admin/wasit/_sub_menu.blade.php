{{-- resources/views/admin/wasit/_sub_menu.blade.php --}}
<div class="card mb-4 border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-body p-3">
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
            
            <ul class="nav nav-pills nav-secondary" id="wasit-tab-menu">
                <li class="nav-item">
                    <a class="nav-link active fw-bold cursor-pointer" id="menu-identity" onclick="switchSection('identity')" href="javascript:void(0)">
                        <i class="fas fa-user-edit me-2"></i> Identitas & Profesi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-bold cursor-pointer" id="menu-documents" onclick="switchSection('documents')" href="javascript:void(0)">
                        <i class="fas fa-file-contract me-2"></i> Dokumen Pendukung
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center mt-3 mt-md-0 text-muted ms-md-auto">
                <i class="fas fa-info-circle me-2 text-primary"></i>
                <small class="mb-0 fw-bold">Edit Data: {{ $wasit->nama_lengkap }}</small>
            </div>
        </div>
    </div>
</div>