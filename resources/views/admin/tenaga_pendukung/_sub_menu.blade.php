{{-- resources/views/admin/tenaga_pendukung/_sub_menu.blade.php --}}
<div class="card mb-4 border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-body p-3">
        <ul class="nav nav-pills nav-secondary" id="pendukung-tab-menu">
            <li class="nav-item">
                <a class="nav-link active fw-bold cursor-pointer" id="menu-identity" onclick="switchSection('identity')" href="javascript:void(0)">
                    <i class="fas fa-user-edit me-2"></i> Profil & Identitas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold cursor-pointer" id="menu-documents" onclick="switchSection('documents')" href="javascript:void(0)">
                    <i class="fas fa-file-alt me-2"></i> Dokumen Pendukung
                </a>
            </li>
        </ul>
    </div>
</div>