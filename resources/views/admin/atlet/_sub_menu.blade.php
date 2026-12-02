{{-- resources/views/admin/atlet/_sub_menu.blade.php --}}

<style>
    .menu-dinamis-wrapper {
        width: 100%;
        display: flex;
        flex-wrap: nowrap !important; 
        justify-content: space-between;
        gap: 5px; 
    }
    .menu-dinamis-item {
        flex: 1 1 0; 
        min-width: 0;
    }
    .menu-dinamis-link {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px 4px !important;
        font-size: clamp(9px, 0.9vw, 14px) !important; 
        text-align: center;
        white-space: nowrap;
        transition: all 0.2s ease-in-out;
    }
    .menu-dinamis-link i {
        font-size: clamp(12px, 1.2vw, 16px) !important; 
        margin-right: 6px;
    }

    @media (max-width: 768px) {
        .menu-dinamis-link {
            flex-direction: column;
            white-space: normal;
            line-height: 1.2;
            padding: 8px 2px !important;
            font-size: clamp(8px, 2.5vw, 11px) !important;
        }
        .menu-dinamis-link i {
            margin-right: 0 !important;
            margin-bottom: 4px;
            font-size: clamp(14px, 4vw, 18px) !important;
        }
    }
</style>

<div class="card mb-4 border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-body p-3">
        
        <div class="d-flex justify-content-end mb-3">
            <div class="d-flex align-items-center text-muted bg-light px-3 py-2 rounded small shadow-sm w-100 w-md-auto justify-content-center">
                <i class="fas fa-info-circle me-2 text-primary"></i>
                <span class="fw-bold mb-0 text-truncate">Edit Data: {{ $atlet->nama_lengkap }}</span>
            </div>
        </div>

        <ul class="nav nav-pills nav-secondary menu-dinamis-wrapper" id="atlet-tab-menu">
            <li class="nav-item menu-dinamis-item">
                <a class="nav-link active fw-bold cursor-pointer menu-dinamis-link" id="menu-grafik" onclick="switchSection('grafik')" href="javascript:void(0)">
                    <i class="fas fa-chart-line"></i> <span>Grafik</span>
                </a>
            </li>

            <li class="nav-item menu-dinamis-item">
                <a class="nav-link fw-bold cursor-pointer menu-dinamis-link" id="menu-identity" onclick="switchSection('identity')" href="javascript:void(0)">
                    <i class="fas fa-user-edit"></i> <span>Profil</span>
                </a>
            </li>

            <li class="nav-item menu-dinamis-item">
                <a class="nav-link fw-bold cursor-pointer menu-dinamis-link" id="menu-documents" onclick="switchSection('documents')" href="javascript:void(0)">
                    <i class="fas fa-file-alt"></i> <span>Dokumen</span>
                </a>
            </li>

            <li class="nav-item menu-dinamis-item">
                <a class="nav-link fw-bold cursor-pointer menu-dinamis-link" id="menu-prestasi" onclick="switchSection('prestasi')" href="javascript:void(0)">
                    <i class="fas fa-trophy"></i> <span>Prestasi</span>
                </a>
            </li>

            <li class="nav-item menu-dinamis-item">
                <a class="nav-link fw-bold cursor-pointer menu-dinamis-link" id="menu-fisik" onclick="switchSection('fisik')" href="javascript:void(0)">
                    <i class="fas fa-heartbeat"></i> <span>Fisik Umum</span>
                </a>
            </li>

            <li class="nav-item menu-dinamis-item">
                <a class="nav-link fw-bold cursor-pointer menu-dinamis-link" id="menu-kecabangan" onclick="switchSection('kecabangan')" href="javascript:void(0)">
                    <i class="fa fa-flag-checkered"></i> <span>Fisik Cabor</span>
                </a>
            </li>

            <li class="nav-item menu-dinamis-item">
                <a class="nav-link fw-bold cursor-pointer menu-dinamis-link" id="menu-keterampilan" onclick="switchSection('keterampilan')" href="javascript:void(0)">
                    <i class="fas fa-bullseye"></i> <span>Keterampilan</span>
                </a>
            </li>

            <li class="nav-item menu-dinamis-item">
                <a class="nav-link fw-bold cursor-pointer text-danger menu-dinamis-link" id="menu-kesehatan" onclick="switchSection('kesehatan')" href="javascript:void(0)">
                    <i class="fas fa-stethoscope"></i> <span>Kesehatan</span>
                </a>
            </li>

            <li class="nav-item menu-dinamis-item">
                <a class="nav-link fw-bold cursor-pointer text-info menu-dinamis-link" id="menu-psikologi" onclick="switchSection('psikologi')" href="javascript:void(0)">
                    <i class="fas fa-brain"></i> <span>Psikologi</span>
                </a>
            </li>

            {{-- MENU HEAD TO HEAD DIPINDAHKAN KE SINI (PALING KANAN) --}}
            @if(isset($readonly) && $readonly)
            <li class="nav-item menu-dinamis-item">
                <a class="nav-link fw-bold cursor-pointer menu-dinamis-link text-success" id="menu-headtohead" onclick="switchSection('headtohead')" href="javascript:void(0)">
                    <i class="fas fa-people-arrows"></i> <span>Head to Head</span>
                </a>
            </li>
            @endif
        </ul>

    </div>
</div>