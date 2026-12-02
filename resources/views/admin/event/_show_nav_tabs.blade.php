{{-- resources/views/admin/event/_show_nav_tabs.blade.php --}}
<div class="card mb-4 border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-body p-3">
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
            
            <ul class="nav nav-pills nav-secondary" id="event-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active fw-bold" id="cabor-tab" data-bs-toggle="pill" href="#cabor" role="tab">
                        <i class="fas fa-medal me-2"></i> Cabang Olahraga & Nomor
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" id="peserta-tab" data-bs-toggle="pill" href="#peserta" role="tab">
                        <i class="fas fa-users me-2"></i> Peserta & Hasil
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center mt-3 mt-md-0 text-muted ms-md-auto">
                <i class="fas fa-info-circle me-2 text-primary"></i>
                <small class="mb-0 fw-bold">Mode Lihat: {{ $event->nama_event }}</small>
            </div>
        </div>
    </div>
</div>