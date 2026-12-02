{{-- resources/views/admin/laporan/atlet/_menu.blade.php --}}

@php
    $activeTab = request('tab', 'profil');
@endphp

<style>
    .menu-dinamis-wrapper { width: 100%; display: flex; flex-wrap: nowrap !important; justify-content: space-between; gap: 5px; }
    .menu-dinamis-item { flex: 1 1 0; min-width: 0; }
    .menu-dinamis-link {
        width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
        padding: 10px 4px !important; font-size: clamp(9px, 0.9vw, 14px) !important; 
        text-align: center; white-space: nowrap; transition: all 0.2s ease-in-out;
    }
    .menu-dinamis-link i { font-size: clamp(12px, 1.2vw, 16px) !important; margin-right: 6px; }

    @media (max-width: 768px) {
        .menu-dinamis-link { flex-direction: column; white-space: normal; line-height: 1.2; padding: 8px 2px !important; font-size: clamp(8px, 2.5vw, 11px) !important; }
        .menu-dinamis-link i { margin-right: 0 !important; margin-bottom: 4px; font-size: clamp(14px, 4vw, 18px) !important; }
    }
</style>

<div class="card mb-4 border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-body p-3">
        <ul class="nav nav-pills nav-secondary menu-dinamis-wrapper" id="atlet-tab-menu">
            
            <li class="nav-item menu-dinamis-item">
                <a href="{{ route('admin.laporan.atlet', array_merge(request()->query(), ['tab' => 'profil'])) }}" 
                   class="nav-link fw-bold menu-dinamis-link {{ $activeTab == 'profil' ? 'active' : '' }}">
                    <i class="fas fa-user-edit"></i> <span>Profil</span>
                </a>
            </li>
            
            <li class="nav-item menu-dinamis-item">
                <a href="{{ route('admin.laporan.atlet', array_merge(request()->query(), ['tab' => 'documents'])) }}" 
                   class="nav-link fw-bold menu-dinamis-link {{ $activeTab == 'documents' ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i> <span>Dokumen</span>
                </a>
            </li>
            
            <li class="nav-item menu-dinamis-item">
                <a href="{{ route('admin.laporan.atlet', array_merge(request()->query(), ['tab' => 'prestasi'])) }}" 
                   class="nav-link fw-bold menu-dinamis-link {{ $activeTab == 'prestasi' ? 'active' : '' }}">
                    <i class="fas fa-trophy"></i> <span>Prestasi</span>
                </a>
            </li>
            
            <li class="nav-item menu-dinamis-item">
                <a href="{{ route('admin.laporan.atlet', array_merge(request()->query(), ['tab' => 'fisik'])) }}" 
                   class="nav-link fw-bold menu-dinamis-link {{ $activeTab == 'fisik' ? 'active' : '' }}">
                    <i class="fas fa-heartbeat"></i> <span>Fisik Umum</span>
                </a>
            </li>
            
            <li class="nav-item menu-dinamis-item">
                <a href="{{ route('admin.laporan.atlet', array_merge(request()->query(), ['tab' => 'fisik_cabor'])) }}" 
                   class="nav-link fw-bold menu-dinamis-link {{ $activeTab == 'fisik_cabor' ? 'active' : '' }}">
                    <i class="fa fa-flag-checkered"></i> <span>Fisik Cabor</span>
                </a>
            </li>

            <li class="nav-item menu-dinamis-item">
                <a href="{{ route('admin.laporan.atlet', array_merge(request()->query(), ['tab' => 'keterampilan'])) }}" 
                   class="nav-link fw-bold menu-dinamis-link {{ $activeTab == 'keterampilan' ? 'active' : '' }}">
                    <i class="fas fa-bullseye"></i> <span>Keterampilan</span>
                </a>
            </li>
            
            <li class="nav-item menu-dinamis-item">
                <a href="{{ route('admin.laporan.atlet', array_merge(request()->query(), ['tab' => 'kesehatan'])) }}" 
                   class="nav-link fw-bold text-danger menu-dinamis-link {{ $activeTab == 'kesehatan' ? 'active' : '' }}">
                    <i class="fas fa-stethoscope"></i> <span>Kesehatan</span>
                </a>
            </li>
            
            <li class="nav-item menu-dinamis-item">
                <a href="{{ route('admin.laporan.atlet', array_merge(request()->query(), ['tab' => 'psikologi'])) }}" 
                   class="nav-link fw-bold text-info menu-dinamis-link {{ $activeTab == 'psikologi' ? 'active' : '' }}">
                    <i class="fas fa-brain"></i> <span>Psikologi</span>
                </a>
            </li>

        </ul>
    </div>
</div>